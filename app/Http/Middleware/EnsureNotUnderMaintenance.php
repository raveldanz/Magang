<?php

namespace App\Http\Middleware;

use App\Support\SecurityPolicy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mode pemeliharaan dari Pengaturan Sistem (Keamanan). Berbeda dengan `artisan down`, Super Admin
 * tetap bisa masuk, memakai seluruh aplikasi, dan mematikan mode ini dari halaman pengaturan.
 */
class EnsureNotUnderMaintenance
{
    /** Rute yang tetap terbuka agar Super Admin bisa masuk dan siapa pun bisa keluar. */
    private const ALLOWED_ROUTES = ['login', 'logout', 'admin.impersonate.leave'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! SecurityPolicy::maintenanceEnabled()) {
            return $next($request);
        }

        $user = $request->user();
        $impersonating = $request->hasSession() && $request->session()->has('impersonator_id');

        if ($user?->isSuperAdmin() || $impersonating || $request->routeIs(...self::ALLOWED_ROUTES)) {
            return $next($request);
        }

        $message = SecurityPolicy::maintenanceMessage();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => $message], 503, ['Retry-After' => '300']);
        }

        return response()->view('errors.maintenance-mode', ['message' => $message, 'guest' => ! $user], 503, ['Retry-After' => '300']);
    }
}
