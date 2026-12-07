<?php

namespace App\Http\Controllers;

use App\Models\InternshipProject;
use App\Support\GalleryPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectDetailController extends Controller
{
    /**
     * Tampilkan halaman detail lengkap proyek inovasi magang
     */
    public function show(Request $request, $id)
    {
        if (! Auth::check() && ! GalleryPolicy::publicEnabled()) {
            return redirect()->guest(route('login'))->with('error', GalleryPolicy::OFF_MESSAGE);
        }

        $project = InternshipProject::with([
            'placement.application.user.studentProfile',
            'placement.application.unit.agencyProfile',
            'placement.application.group',
            'placement.mentor',
            'placement.academicAdvisor',
            'members.placement.application.user.studentProfile',
            'comments' => fn ($q) => $q->orderBy('created_at', 'desc')->with('user'),
        ])->findOrFail($id);

        $user = Auth::user();
        $placement = $project->placement;
        $application = $placement?->application;
        $student = $application?->user;

        // Cek Otorisasi Akses Jika Proyek Berstatus Privat
        $isPrivileged = $project->isModeratableBy($user);
        $isOwner = $user && $student && $user->id === $student->id;
        $isMember = $user && $project->members->contains(fn ($m) => $m->placement?->application?->user_id === $user->id);
        $isAssignedMentorOrAdvisor = $user && $placement && ($user->id === $placement->mentor_id || $user->id === $placement->academic_advisor_id);

        if (! $project->is_public && ! ($isPrivileged || $isOwner || $isMember || $isAssignedMentorOrAdvisor)) {
            abort(403, 'Proyek inovasi ini berstatus privat atau memuat data sensitif kedinasan.');
        }

        // Tentukan status Suka (Like) oleh pengguna aktif atau tamu
        $guestId = $user ? null : $request->session()->get('guest_project_token');
        $isLikedByMe = $project->isLikedBy($user, $guestId);

        // Hak moderasi komentar (Hapus komentar buruk / spam)
        $canModerate = $isPrivileged;

        // Tentukan tautan kembali (Back Link) yang kontekstual dan aman
        $backUrl = url()->previous();
        if (! $backUrl || $backUrl === url()->current()) {
            if ($user?->role === 'supervisor') {
                $backUrl = $placement ? route('supervisor.reports.show', $placement->id) : route('supervisor.dashboard');
            } elseif (in_array($user?->role, ['mentor', 'pembimbing'])) {
                $backUrl = $placement ? route('mentor.students.show', $placement->id) : route('mentor.dashboard');
            } elseif (in_array($user?->role, ['dosen', 'academic_advisor', 'lecturer'])) {
                $backUrl = $placement ? route('lecturer.students.show', $placement->id) : route('lecturer.dashboard');
            } elseif (in_array($user?->role, ['mahasiswa', 'student'])) {
                $backUrl = route('student.final_report.index');
            } elseif ($user?->isSuperAdmin()) {
                $backUrl = route('admin.dashboard');
            } elseif ($user?->role === 'admin') {
                $backUrl = route('admin.applications.index');
            } elseif (in_array($user?->role, ['university', 'admin_univ', 'universitas'])) {
                $backUrl = route('university.dashboard');
            } else {
                $backUrl = route('public.projects.index');
            }
        }

        return view('projects.show', compact('project', 'placement', 'application', 'student', 'backUrl', 'isLikedByMe', 'canModerate', 'guestId', 'user', 'isOwner', 'isMember'));
    }
}
