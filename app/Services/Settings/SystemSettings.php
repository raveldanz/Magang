<?php

namespace App\Services\Settings;

use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\SystemSettingRevision;
use App\Models\User;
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
        $cached = Cache::rememberForever(self::CACHE_KEY, fn () => $this->load());

        return $cached['values'];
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

        foreach ($expected as $key => $expectedValue) {
            if (! array_key_exists($key, $changes)) {
                continue;
            }
            $definition = $this->registry->get($key);
            if ($this->get($key) !== $expectedValue) {
                $errors['settings.'.$key] = sprintf(
                    'Pengaturan "%s" sudah diubah orang lain. Muat ulang halaman lalu ulangi.',
                    $definition->label
                );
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

        $revisions = DB::transaction(function () use ($changes, $by, $effectiveAtResolved, $isImmediate, $note) {
            $created = collect();

            foreach ($changes as $key => $value) {
                $oldValue = $this->get($key);

                $revision = SystemSettingRevision::create([
                    'key' => $key,
                    'old_value' => $oldValue,
                    'new_value' => $value,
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

            return $created;
        });

        $this->flush();

        return $revisions;
    }

    public function applyDue(): int
    {
        if (! $this->available()) {
            return 0;
        }

        try {
            $applied = 0;

            DB::transaction(function () use (&$applied) {
                $due = SystemSettingRevision::pending()
                    ->where('effective_at', '<=', now())
                    ->orderBy('effective_at')
                    ->orderBy('id')
                    ->get();

                foreach ($due as $revision) {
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
        $oldValue = $this->get($rev->key);

        $restored = DB::transaction(function () use ($rev, $by, $oldValue) {
            $revision = SystemSettingRevision::create([
                'key' => $rev->key,
                'old_value' => $oldValue,
                'new_value' => $rev->new_value,
                'user_id' => $by->id,
                'note' => null,
                'effective_at' => now(),
                'applied_at' => null,
                'restored_from_id' => $rev->id,
            ]);

            $this->applyRevision($revision);

            return $revision->refresh();
        });

        $this->flush();

        return $restored;
    }

    public function cancel(SystemSettingRevision $rev, User $by): void
    {
        if ($rev->applied_at !== null || $rev->cancelled_at !== null) {
            return;
        }

        $rev->update(['cancelled_at' => now()]);
        $this->flush();
    }

    private function applyRevision(SystemSettingRevision $revision): void
    {
        $key = $revision->key;
        $value = $revision->new_value;

        if ($this->registry->has($key)) {
            $definition = $this->registry->get($key);
            if ($value === $definition->default) {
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

    /**
     * @return array{0: bool, 1: CarbonInterface}
     */
    private function resolveEffectiveAt(?CarbonInterface $effectiveAt): array
    {
        $nowJakarta = Carbon::now('Asia/Jakarta');

        if ($effectiveAt === null) {
            return [true, $nowJakarta];
        }

        $target = Carbon::parse($effectiveAt->format('Y-m-d'), 'Asia/Jakarta')->startOfDay();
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
        $cached = Cache::rememberForever(self::CACHE_KEY, fn () => $this->load());

        if ($cached['next_due'] !== null && Carbon::parse($cached['next_due'])->lte(now())) {
            $this->applyDue();
        }
    }

    /**
     * @return array{values: array<string, mixed>, next_due: ?string}
     */
    private function load(): array
    {
        try {
            if (! Schema::hasTable('system_settings')) {
                return ['values' => [], 'next_due' => null];
            }

            $values = [];
            foreach (SystemSetting::all() as $row) {
                $key = $row->key;

                if (! $this->registry->has($key)) {
                    continue;
                }

                $definition = $this->registry->get($key);
                $validator = Validator::make(['v' => $row->value], ['v' => $definition->rules]);

                $values[$key] = $validator->passes() ? $row->value : $definition->default;
            }

            $nextDue = null;
            if (Schema::hasTable('system_setting_revisions')) {
                $next = SystemSettingRevision::pending()->orderBy('effective_at')->value('effective_at');
                $nextDue = $next?->toIso8601String();
            }

            return ['values' => $values, 'next_due' => $nextDue];
        } catch (\Throwable) {
            return ['values' => [], 'next_due' => null];
        }
    }
}
