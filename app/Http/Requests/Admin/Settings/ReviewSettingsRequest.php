<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class ReviewSettingsRequest extends FormRequest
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
        return [
            'kategori' => ['nullable', 'string', 'max:60'],
            'bagian' => ['nullable', 'string', 'max:60'],
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable'],
            'expected' => ['nullable', 'array'],
            'expected.*' => ['nullable'],
        ];
    }
}
