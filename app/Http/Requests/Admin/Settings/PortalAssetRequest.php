<?php

namespace App\Http\Requests\Admin\Settings;

use App\Support\PortalAssets;
use Illuminate\Foundation\Http\FormRequest;

class PortalAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    public function rules(): array
    {
        $slot = $this->route('slot');
        $max = 'max:'.PortalAssets::maxKb($slot);

        return [
            'file' => match (true) {
                $slot === 'favicon' => ['required', 'image', 'mimes:png', $max, 'dimensions:min_width=16,max_width=512,ratio=1/1'],
                isset(PortalAssets::IMAGES[$slot]) => ['required', 'image', 'mimes:png,jpg,jpeg,webp', $max, 'dimensions:max_width=2048,max_height=2048'],
                default => ['required', 'file', 'mimes:pdf', $max],
            },
        ];
    }
}
