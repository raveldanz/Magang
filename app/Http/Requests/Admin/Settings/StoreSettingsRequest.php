<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return SignatoryRequest::fieldRules('pejabat.*.') + [
            'kategori' => ['nullable', 'string', 'max:60'],
            'bagian' => ['nullable', 'string', 'max:60'],
            'settings' => ['required_without:pejabat', 'array'],
            'settings.*' => ['nullable'],
            'expected' => ['nullable', 'array'],
            'expected.*' => ['nullable'],
            'pejabat' => ['nullable', 'array', 'max:50'],
            'berlaku' => ['required', 'in:sekarang,tanggal'],
            'tanggal' => ['required_if:berlaku,tanggal', 'nullable', 'date_format:Y-m-d'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required_if' => 'Tanggal berlaku wajib diisi.',
            'tanggal.date_format' => 'Tanggal berlaku tidak valid.',
        ];
    }
}
