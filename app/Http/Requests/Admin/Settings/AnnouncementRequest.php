<?php

namespace App\Http\Requests\Admin\Settings;

use App\Enums\AnnouncementAudience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    public function rules(): array
    {
        $endRules = ['nullable', 'date_format:Y-m-d'];
        if ($this->filled('starts_on')) {
            $endRules[] = 'after_or_equal:starts_on';
        }

        return [
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
            'audience' => ['required', Rule::enum(AnnouncementAudience::class)],
            'is_published' => ['required', 'boolean'],
            'starts_on' => ['nullable', 'date_format:Y-m-d'],
            'ends_on' => $endRules,
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'body' => 'isi',
            'audience' => 'sasaran',
            'is_published' => 'tampilkan pengumuman',
            'starts_on' => 'tanggal mulai',
            'ends_on' => 'tanggal berakhir',
        ];
    }
}
