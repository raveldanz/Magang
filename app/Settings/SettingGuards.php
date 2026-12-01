<?php

namespace App\Settings;

use Carbon\CarbonInterface;

class SettingGuards
{
    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, string>
     */
    public function check(array $changes, CarbonInterface $at): array
    {
        return [];
    }
}
