<?php

namespace App\Services\Settings;

use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Settings\RegistrationPeriodGuard;
use App\Settings\SettingDefinition;
use App\Settings\SettingGuards;
use App\Settings\SettingRegistry;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SystemSettings
{
    private const CACHE_KEY = 'system_settings:v1';

    /**
     * Salinan isi cache untuk satu permintaan, supaya pembacaan berulang (misalnya per baris
     * penempatan) tidak menanyai penyimpanan cache berkali-kali. Layanan ini terdaftar
     * sebagai scoped, jadi salinan ini dibuang di akhir setiap permintaan atau job antrean.
     *
     * @var array{values: array<string, mixed>, next_due: ?string}|null
     */
    private ?array $payload = null;

    /** Sudah mencoba menerapkan perubahan terjadwal pada permintaan ini. */
    private bool $dueAttempted = false;

    public function __construct(private readonly SettingRegistry $registry) {}

    public function get(string $key): mixed
    {
        $definition = $this->registry->get($key);

        return $this->all()[$key] ?? $definition->default;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $this->applyDueIfNeeded();

        $defaults = $this->registry->defaults();
        $stored = $this->stored();

        return array_merge($defaults, $stored);
    }

    /**
     * @return array<string, mixed>
     */
    public function stored(): array
    {
        return $this->payload()['values'];
    }

    public function isDefault(string $key): bool
    {
        $definition = $this->registry->get($key);

        return ! array_key_exists($key, $this->stored())
            || $this->stored()[$key] === $definition->default;
    }

    public function available(): bool
    {
        try {
            return Schema::hasTable('system_settings');
        } catch (\Throwable) {
            return false;
        }
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->payload = null;
        $this->dueAttempted = false;
    }

    /**
     * @param  array<string, mixed>  $changes
     * @param  array<string, mixed>  $expected
     * @return Collection<int, SystemSettingRevision>
     */
    public function save(array $changes, User $by, ?CarbonInterface $effectiveAt = null, ?string $note = null, array $expected = []): Collection
    {
        [$isImmediate, $effectiveAtResolved] = $this->resolveEffectiveAt($effectiveAt);

        $errors = [];
        foreach ($changes as $key => $value) {
            $definition = $this->registry->get($key);
            $validator = Validator::make(['v' => $value], ['v' => $definition->rules]);
            if ($validator->fails()) {
                $errors['settings.'.$key] = $validator->errors()->first('v');
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $guardErrors = (new SettingGuards)->check($changes, $effectiveAtResolved);
        if ($guardErrors) {
            $prefixed = [];
            foreach ($guardErrors as $key => $message) {
                $prefixed['settings.'.$key] = $message;
            }
            throw ValidationException::withMessages($prefixed);
        }

        $revisions = DB::transaction(function () use ($changes, $expected, $by, $effectiveAtResolved, $isImmediate, $note) {
            $scopes = RegistrationPeriodGuard::scopes(array_keys($changes));
            RegistrationPeriodGuard::lock($scopes);
            $lockErrors = [];
            $oldValues = [];

            foreach ($changes as $key => $value) {
                $definition = $this->registry->get($key);
                $row = SystemSetting::where('key', $key)->lockForUpdate()->first();
                $oldValues[$key] = $row ? $this->castValue($definition, $row->value) : $definition->default;

                if (array_key_exists($key, $expected) && $oldValues[$key] !== $expected[$key]) {
                    $lockErrors['settings.'.$key] = sprintf(
                        'Pengaturan "%s" sudah diubah orang lain. Muat ulang halaman lalu ulangi.',
                        $definition->label
                    );
                }
            }

            if ($lockErrors) {
                throw ValidationException::withMessages($lockErrors);
            }

            $created = collect();

            foreach ($changes as $key => $value) {
                $definition = $this->registry->get($key);
                $castValue = $this->castValue($definition, $value);

                $revision = SystemSettingRevision::create([
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $castValue,
                    'user_id' => $by->id,
                    'note' => $note,
                    'effective_at' => $effectiveAtResolved,
                    'applied_at' => null,
                ]);

                if ($isImmediate) {
                    $this->applyRevision($revision);
                }

                $created->push($revision->refresh());
            }

            RegistrationPeriodGuard::validate($scopes);

            return $created;
        });

        $this->flush();

        return $revisions;
    }

    public function applyDue(): int
    {
        if ($this->dueAttempted || ! $this->available()) {
            return 0;
        }

        // Satu percobaan per permintaan: bila gagal, get() tidak mengulang setiap panggilan.
        $this->dueAttempted = true;

        try {
            $applied = 0;

            DB::transaction(function () use (&$applied) {
                $due = SystemSettingRevision::pending()
                    ->where('effective_at', '<=', now())
                    ->orderBy('effective_at')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($due as $revision) {
                    // Proses lain mungkin sudah menerapkannya saat kita menunggu kunci.
                    if ($revision->fresh()?->applied_at !== null) {
                        continue;
                    }

                    $this->applyRevision($revision);
                    $applied++;
                }
            });

            if ($applied > 0) {
                $this->flush();
            }

            return $applied;
        } catch (\Throwable) {
            return 0;
        }
    }

    public function revert(SystemSettingRevision $rev, User $by): SystemSettingRevision
    {
        if (! $this->registry->has($rev->key)) {
            throw ValidationException::withMessages(['revision' => 'Perubahan ini tidak dapat dikembalikan.']);
        }

        $definition = $this->registry->get($rev->key);
        $restoredValue = $rev->old_value;

        if ($restoredValue !== null) {
            $validator = Validator::make(['v' => $restoredValue], ['v' => $definition->rules]);
            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'settings.'.$rev->key => $validator->errors()->first('v'),
                ]);
            }

            $guardErrors = (new SettingGuards)->check([$rev->key => $restoredValue], now());
            if ($guardErrors) {
                $prefixed = [];
                foreach ($guardErrors as $key => $message) {
                    $prefixed['settings.'.$key] = $message;
                }
                throw ValidationException::withMessages($prefixed);
            }
        }

        $oldValue = $this->get($rev->key);

        $restored = DB::transaction(function () use ($rev, $by, $oldValue, $restoredValue) {
            $scopes = RegistrationPeriodGuard::scopes([$rev->key]);
            RegistrationPeriodGuard::lock($scopes);
            $revision = SystemSettingRevision::create([
                'key' => $rev->key,
                'old_value' => $oldValue,
                'new_value' => $restoredValue,
                'user_id' => $by->id,
                'note' => null,
                'effective_at' => now(),
                'applied_at' => null,
                'restored_from_id' => $rev->id,
            ]);

            $this->applyRevision($revision);
            RegistrationPeriodGuard::validate($scopes);

            return $revision->refresh();
        });

        $this->flush();

        return $restored;
    }

    public function cancel(SystemSettingRevision $rev, User $by): bool
    {
        if ($rev->applied_at !== null || $rev->cancelled_at !== null) {
            return false;
        }

        $cancelled = DB::transaction(function () use ($rev) {
            $scopes = RegistrationPeriodGuard::scopes([$rev->key]);
            RegistrationPeriodGuard::lock($scopes);
            $count = SystemSettingRevision::pending()->whereKey($rev->id)->update(['cancelled_at' => now()]);
            RegistrationPeriodGuard::validate($scopes);

            return $count > 0;
        });
        $this->flush();

        return $cancelled;
    }

    private function applyRevision(SystemSettingRevision $revision): void
    {
        $key = $revision->key;
        $value = $revision->new_value;

        if ($this->registry->has($key)) {
            $definition = $this->registry->get($key);
            if ($value === null || $value === $definition->default) {
                SystemSetting::where('key', $key)->delete();
            } else {
                SystemSetting::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => $revision->user_id]);
            }
        }

        $revision->update(['applied_at' => now()]);

        AuditLog::record('SYSTEM_SETTING_UPDATE', 'SystemSetting', null, [
            'key' => $key,
            'old' => $revision->old_value,
            'new' => $value,
            'effective_at' => optional($revision->effective_at)->toIso8601String(),
        ]);
    }

    private function castValue(SettingDefinition $definition, mixed $value): mixed
    {
        return match ($definition->type) {
            'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'int' => (int) $value,
            'textarea' => str_replace(["\r\n", "\r"], "\n", (string) $value),
            default => (string) $value,
        };
    }

    /**
     * @return array{0: bool, 1: CarbonInterface}
     */
    private function resolveEffectiveAt(?CarbonInterface $effectiveAt): array
    {
        $nowJakarta = Carbon::now('Asia/Jakarta');

        if ($effectiveAt === null) {
            return [true, $nowJakarta];
        }

        $target = Carbon::parse($effectiveAt)->setTimezone('Asia/Jakarta')->startOfDay();
        $todayStart = $nowJakarta->copy()->startOfDay();

        if ($target->lt($todayStart)) {
            throw ValidationException::withMessages([
                'settings.effective_at' => 'Tanggal berlaku tidak boleh di masa lalu.',
            ]);
        }

        if ($target->isSameDay($todayStart)) {
            return [true, $nowJakarta];
        }

        return [false, $target];
    }

    private function applyDueIfNeeded(): void
    {
        $cached = $this->payload();

        if ($cached['next_due'] !== null && Carbon::parse($cached['next_due'])->lte(now())) {
            $this->applyDue();
        }
    }

    /**
     * @return array{values: array<string, mixed>, next_due: ?string}
     */
    private function payload(): array
    {
        if ($this->payload !== null) {
            return $this->payload;
        }

        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached) && array_key_exists('values', $cached)) {
            return $this->payload = $cached;
        }

        $loaded = $this->load();

        if ($loaded === null) {
            // Gagal memuat (tabel belum ada atau basis data bermasalah): pakai bawaan untuk
            // permintaan ini saja dan jangan simpan ke cache supaya pulih sendiri nanti.
            return $this->payload = ['values' => [], 'next_due' => null];
        }

        Cache::forever(self::CACHE_KEY, $loaded);

        return $this->payload = $loaded;
    }

    /**
     * @return array{values: array<string, mixed>, next_due: ?string}|null null bila pemuatan gagal
     */
    private function load(): ?array
    {
        try {
            if (! Schema::hasTable('system_settings')) {
                return null;
            }

            $values = [];
            foreach (SystemSetting::all() as $row) {
                $key = $row->key;

                if (! $this->registry->has($key)) {
                    continue;
                }

                $definition = $this->registry->get($key);
                $validator = Validator::make(['v' => $row->value], ['v' => $definition->rules]);

                $values[$key] = $validator->passes() ? $this->castValue($definition, $row->value) : $definition->default;
            }

            $nextDue = null;
            if (Schema::hasTable('system_setting_revisions')) {
                $next = SystemSettingRevision::pending()->orderBy('effective_at')->value('effective_at');
                $nextDue = $next?->toIso8601String();
            }

            return ['values' => $values, 'next_due' => $nextDue];
        } catch (\Throwable) {
            return null;
        }
    }
}
