<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class DocumentLogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'document' => ['required', 'string', 'in:sertifikat,transkrip'],
            'image' => [$this->isMethod('POST') ? 'required' : 'nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'alt' => ['required', 'string', 'max:100'],
            'height_px' => ['required', 'integer', 'min:16', 'max:80'],
            'separator_before' => ['nullable', 'boolean'],
            'visible' => ['nullable', 'boolean'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'document' => 'jenis dokumen',
            'image' => 'gambar logo',
            'alt' => 'keterangan',
            'height_px' => 'tinggi',
            'starts_on' => 'tanggal mulai',
            'ends_on' => 'tanggal berakhir',
        ];
    }
}
