<?php

namespace App\Services\Settings;

use App\Models\SystemSetting;
use App\Models\SystemSettingRevision;
use App\Settings\SettingRegistry;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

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
     * @return array{values: array<string, mixed>, next_due: ?string}
     */
    private function load(): array
    {
        $values = [];

        try {
            if (! Schema::hasTable('system_settings')) {
                return ['values' => [], 'next_due' => null];
            }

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
                $next = SystemSettingRevision::pending()
                    ->orderBy('effective_at')
                    ->value('effective_at');
                $nextDue = $next?->toIso8601String();
            }
        } catch (\Throwable) {
            return ['values' => [], 'next_due' => null];
        }

        return ['values' => $values, 'next_due' => $nextDue];
    }
}
