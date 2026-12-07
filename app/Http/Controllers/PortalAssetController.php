<?php

namespace App\Http\Controllers;

use App\Support\PortalAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalAssetController extends Controller
{
    public function image(string $slot, string $version, PortalAssets $assets): StreamedResponse
    {
        $path = $assets->file($slot);
        abort_unless($path && basename($path) === $version, 404);
        $mime = match (pathinfo($path, PATHINFO_EXTENSION)) {
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => abort(404),
        };

        return Storage::disk('local')->response($path, null, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=86400, immutable',
        ]);
    }

    public function guide(Request $request, PortalAssets $assets): StreamedResponse
    {
        $slot = PortalAssets::guideSlot($request->user());
        $path = $slot ? $assets->file($slot) : null;
        abort_unless($path, 404);

        return Storage::disk('local')->download($path, $slot.'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
