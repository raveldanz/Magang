<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\DocumentLogoRequest;
use App\Models\DocumentLogo;
use App\Services\Documents\LogoManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DocumentLogoController extends Controller
{
    public function __construct(private readonly LogoManager $manager) {}

    public function store(DocumentLogoRequest $request): RedirectResponse
    {
        $this->manager->create($request->safe()->except('image'), $request->user(), $request->file('image'));

        return $this->back('Logo ditambahkan.');
    }

    public function update(DocumentLogoRequest $request, DocumentLogo $logo): RedirectResponse
    {
        try {
            $this->manager->update($logo, $request->safe()->except('image'), $request->user(), $request->file('image'));
        } catch (ValidationException $e) {
            return $this->back()->withErrors($e->errors());
        }

        return $this->back('Logo diperbarui.');
    }

    public function destroy(Request $request, DocumentLogo $logo): RedirectResponse
    {
        try {
            $this->manager->delete($logo, $request->user());
        } catch (ValidationException $e) {
            return $this->back()->withErrors($e->errors());
        }

        return $this->back('Logo dihapus.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'document' => ['required', 'string', 'in:sertifikat,transkrip'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $this->manager->reorder($data['document'], $data['ids'], $request->user());

        return $this->back('Urutan logo diperbarui.');
    }

    private function back(?string $message = null): RedirectResponse
    {
        $redirect = redirect()->route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'logo-kop']);

        return $message ? $redirect->with('success', $message) : $redirect;
    }
}
