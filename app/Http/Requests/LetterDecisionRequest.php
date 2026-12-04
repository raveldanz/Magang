<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LetterDecisionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'letter_sequence' => ['nullable', 'string', 'regex:/\A[0-9]{1,20}\z/'],
            'letter_date' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'letter_sequence' => 'urutan nomor surat',
            'letter_date' => 'tanggal surat',
        ];
    }
}
