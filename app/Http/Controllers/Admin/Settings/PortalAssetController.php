<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\PortalAssetRequest;
use App\Services\Settings\PortalAssetStore;
use App\Support\PortalAssets;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalAssetController extends Controller
{
    public function store(PortalAssetRequest $request, string $slot, PortalAssetStore $store): RedirectResponse
    {
        $store->replace($request->user(), $slot, $request->file('file'));

        return $this->returnToSection($slot)->with('success', 'Berkas berhasil disimpan.');
    }

    public function destroy(Request $request, string $slot, PortalAssetStore $store): RedirectResponse
    {
        $store->remove($request->user(), $slot);

        return $this->returnToSection($slot)->with('success', 'Berkas dihapus.');
    }

    public function previewGuide(string $slot, PortalAssets $assets): StreamedResponse
    {
        $path = $assets->file($slot);
        abort_unless($path, 404);

        return Storage::disk('local')->download($path, $slot.'.pdf', ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function returnToSection(string $slot): RedirectResponse
    {
        return redirect()->route('admin.system_settings.show', ['category' => 'identitas', 'section' => isset(PortalAssets::IMAGES[$slot]) ? 'media' : 'panduan']);
    }
}
