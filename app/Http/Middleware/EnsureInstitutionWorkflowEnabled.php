<?php

namespace App\Http\Middleware;

use App\Support\RoleWorkflow;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstitutionWorkflowEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (RoleWorkflow::institutionAdminEnabled()) {
            return $next($request);
        }

        if ($request->routeIs('university.dashboard')) {
            return response()->view('university.paused');
        }

        abort(403, 'Portal Admin Kampus/Sekolah sedang dinonaktifkan.');
    }
}
