<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan HTTP untuk seluruh respons aplikasi.
 *
 * - X-Frame-Options: halaman hanya boleh dibingkai oleh situs ini sendiri (anti-clickjacking).
 * - X-Content-Type-Options: peramban tidak menebak jenis berkas (mencegah unggahan dijalankan sebagai skrip).
 * - Referrer-Policy: alamat lengkap (termasuk token di URL) tidak dikirim ke situs lain.
 * - Permissions-Policy: kamera & mikrofon hanya untuk situs ini (rekaman suara chat), lokasi & pembayaran dimatikan.
 * - Strict-Transport-Security: hanya pada koneksi HTTPS, agar demo LAN via HTTP tidak terkunci.
 *
 * Header yang sudah diisi oleh controller tidak ditimpa.
 */
class SetSecurityHeaders
{
    private const HEADERS = [
        'X-Frame-Options' => 'SAMEORIGIN',
        'X-Content-Type-Options' => 'nosniff',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(self), microphone=(self), geolocation=(), payment=()',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach (self::HEADERS as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        if ($request->isSecure() && ! $response->headers->has('Strict-Transport-Security')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
