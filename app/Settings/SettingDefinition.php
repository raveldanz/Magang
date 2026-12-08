<?php

namespace App\Settings;

final class SettingDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $category,
        public readonly string $section,
        public readonly string $label,
        public readonly string $help,
        public readonly string $type,
        public readonly mixed $default,
        public readonly array $rules,
        public readonly array $options = [],
        public readonly string $usedIn = '',
        public readonly array $keywords = [],
        public readonly bool $risky = false,
        public readonly ?string $impact = null,
    ) {}
}
