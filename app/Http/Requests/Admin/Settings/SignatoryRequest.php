<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SignatoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * Aturan isian teks pejabat (dipakai juga oleh impor dan simpan hasil tinjau).
     *
     * @return array<string, array<int, mixed>>
     */
    public static function fieldRules(string $prefix = ''): array
    {
        return [
            $prefix.'name' => ['required', 'string', 'max:150'],
            $prefix.'position' => ['required', 'string', 'max:150'],
            $prefix.'rank' => ['nullable', 'string', 'max:100'],
            $prefix.'nip' => ['nullable', 'string', 'max:50'],
            $prefix.'mandate_text' => ['nullable', 'string', 'max:200', 'different:'.$prefix.'name'],
            $prefix.'is_acting' => ['nullable', 'boolean'],
            $prefix.'documents' => ['required', 'array', 'min:1'],
            $prefix.'documents.*' => ['string', 'in:sertifikat,surat'],
            $prefix.'starts_on' => ['required', 'date'],
            $prefix.'ends_on' => ['nullable', 'date', 'after_or_equal:'.$prefix.'starts_on'],
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return self::fieldRules() + [
            'signature' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:1024'],
            'stamp' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:1024'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mandate_text.different' => 'Teks atas nama diisi kalimat seperti "a.n. Kepala Dinas ...", bukan nama pejabat.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'position' => 'jabatan',
            'rank' => 'pangkat',
            'nip' => 'NIP',
            'mandate_text' => 'teks atas nama',
            'documents' => 'dokumen',
            'starts_on' => 'tanggal mulai',
            'ends_on' => 'tanggal berakhir',
            'signature' => 'gambar tanda tangan',
            'stamp' => 'gambar stempel',
        ];
    }
}
