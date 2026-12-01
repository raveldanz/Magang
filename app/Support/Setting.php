<?php

namespace App\Support;

use App\Services\Settings\SystemSettings;
use App\Settings\SettingRegistry;

class Setting
{
    public static function get(string $key): mixed
    {
        try {
            return app(SystemSettings::class)->get($key);
        } catch (\Throwable) {
            return app(SettingRegistry::class)->get($key)->default;
        }
    }
}
