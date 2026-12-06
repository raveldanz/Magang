<?php

namespace App\Support;

use App\Models\Application;
use Closure;
use Illuminate\Support\Carbon;

final class LogbookSubmissionPolicy
{
    public const BACKDATE_KEY = 'laporan.logbook.maks_mundur_hari';

    public const ATTACHMENT_KEY = 'laporan.logbook.lampiran_wajib';

    public static function earliestAllowedDate(Application $application): ?string
    {
        $minimum = self::backdateMinimum();

        return $minimum === null ? null : max($minimum, self::placementMinimum($application) ?? $minimum);
    }

    private static function backdateMinimum(): ?string
    {
        $days = (int) Setting::get(self::BACKDATE_KEY);

        return $days < 0 ? null : today()->subDays($days)->toDateString();
    }

    private static function placementMinimum(Application $application): ?string
    {
        // Tanggal pengajuan dapat lebih awal daripada tanggal mulai resmi.
        $starts = array_filter([
            $application->start_date ? Carbon::parse($application->start_date)->toDateString() : null,
            $application->created_at?->toDateString(),
        ]);

        return $starts === [] ? null : min($starts);
    }

    public static function requiresAttachment(bool $hasSavedAttachment = false): bool
    {
        return ! $hasSavedAttachment && Setting::get(self::ATTACHMENT_KEY) === true;
    }

    /** @return array<string, array<int, string|Closure>|string> */
    public static function rules(Application $application, ?string $savedDate = null, bool $hasSavedAttachment = false): array
    {
        $dateRules = ['bail', 'required', 'date', 'before_or_equal:today'];
        $placementMinimum = self::placementMinimum($application);
        if ($placementMinimum !== null) {
            $dateRules[] = 'after_or_equal:'.$placementMinimum;
        }

        $minimum = self::backdateMinimum();
        if ($minimum !== null) {
            $dateRules[] = static function (string $attribute, mixed $value, Closure $fail) use ($minimum, $savedDate): void {
                $date = Carbon::parse($value)->toDateString();
                if ($date !== $savedDate && $date < $minimum) {
                    $fail('Tanggal kegiatan paling awal yang dapat dipilih adalah '.Carbon::parse($minimum)->translatedFormat('d M Y').'.');
                }
            };
        }

        return [
            'date' => $dateRules,
            'activity' => 'required|string|min:10',
            'attachment' => (self::requiresAttachment($hasSavedAttachment) ? 'required' : 'nullable').'|'.UploadRules::LOGBOOK_ATTACHMENT,
        ];
    }

    /** @return array<string, string> */
    public static function messages(): array
    {
        return [
            'date.required' => 'Tanggal kegiatan logbook wajib diisi.',
            'date.before_or_equal' => 'Tanggal kegiatan tidak boleh melewati hari ini.',
            'date.after_or_equal' => 'Tanggal kegiatan tidak boleh sebelum periode magang Anda dimulai.',
            'activity.required' => 'Uraian aktivitas harian magang wajib diisi.',
            'activity.min' => 'Uraian aktivitas harian minimal 10 karakter agar informatif.',
            'attachment.required' => 'Lampiran bukti kegiatan wajib diunggah.',
            'attachment.mimes' => 'Lampiran logbook harus berformat PDF, JPG, JPEG, atau PNG.',
            'attachment.max' => 'Ukuran file lampiran logbook maksimal 2MB (2048 KB).',
        ];
    }
}
