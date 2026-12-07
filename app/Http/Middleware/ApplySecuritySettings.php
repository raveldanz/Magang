<?php

namespace App\Http\Middleware;

use App\Support\SecurityPolicy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menerapkan lama sesi dan masa token dari Pengaturan Sistem sebelum sesi dimulai dan sebelum
 * guard Sanctum dibuat. Dipasang di awal grup web dan api.
 */
class ApplySecuritySettings
{
    public function handle(Request $request, Closure $next): Response
    {
        config([
            'session.lifetime' => SecurityPolicy::sessionLifetime(),
            'sanctum.expiration' => SecurityPolicy::tokenExpirationMinutes(),
        ]);

        return $next($request);
    }
}
