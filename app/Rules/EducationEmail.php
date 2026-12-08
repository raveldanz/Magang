<?php

namespace App\Rules;

use App\Support\Setting;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class EducationEmail implements ValidationRule
{
    private const PERSONAL_EMAIL_DOMAIN = '/@(gmail|googlemail|yahoo|ymail|rocketmail|hotmail|outlook|live|msn|icloud|me|aol|mail|protonmail|proton|yandex|gmx)\.[a-z]{2,}(\.[a-z]{2})?$/i';

    public function __construct(private readonly string $role) {}

    public static function requiredFor(string $role): bool
    {
        return in_array($role, ['mahasiswa', 'dosen'], true)
            && Setting::get('pendaftaran.email_pendidikan.'.$role) === true;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (self::requiredFor($this->role) && is_string($value) && preg_match(self::PERSONAL_EMAIL_DOMAIN, $value)) {
            $fail('Gunakan email resmi kampus, sekolah, atau instansi untuk akun ini.');
        }
    }
}
