<?php

namespace App\Http\Controllers;

use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PushController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(Setting::get('komunikasi.push.aktif'), 403, 'Notifikasi browser sedang dinonaktifkan.');
        $request->validate([
            'endpoint' => 'required|string',
            'keys.auth' => 'required|string',
            'keys.p256dh' => 'required|string',
        ]);

        $request->user()->updatePushSubscription(
            $request->endpoint,
            $request->keys['p256dh'],
            $request->keys['auth']
        );

        return response()->json(['success' => true]);
    }
}
