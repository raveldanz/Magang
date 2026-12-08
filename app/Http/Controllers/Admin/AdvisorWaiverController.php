<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdvisorWaiverRequest;
use App\Models\Placement;
use App\Services\AdvisorWaiver;

class AdvisorWaiverController extends Controller
{
    public function store(AdvisorWaiverRequest $request, Placement $placement, AdvisorWaiver $waiver)
    {
        $placement->loadMissing('application.unit');
        abort_unless($waiver->canAct($request->user(), $placement), 403);

        if (! $waiver->eligible($placement, now())) {
            return back()->with('error', 'Penempatan ini belum memenuhi syarat dinilai tanpa Pembimbing Kampus/Sekolah.');
        }

        $waiver->apply($placement, $request->user(), $request->validated('reason'));

        return back()->with('success', 'Peserta ditandai dinilai tanpa Pembimbing Kampus/Sekolah.');
    }
}
