<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Services\Directory\CollegeDirectoryClient;
use App\Services\Directory\SchoolDirectoryClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class InstitutionProbeController extends Controller
{
    public function __invoke(Request $request, string $source, SchoolDirectoryClient $schools, CollegeDirectoryClient $colleges): RedirectResponse|JsonResponse
    {
        $client = $source === 'school' ? $schools : $colleges;
        $result = ['source' => $source, 'status' => match (true) {
            ! $client->enabled() => 'disabled',
            $client->probe() => 'connected',
            default => 'failed',
        }];

        return $request->expectsJson()
            ? response()->json($result)
            : redirect()->route('admin.system_settings.show', ['category' => 'data-institusi'])->with('institution_probe', $result);
    }
}
