<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\AuditLog;
use App\Models\University;
use App\Models\User;
use App\Services\UniversityResolver;
use App\Support\RegistrationWindow;
use App\Support\RoleWorkflow;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', ['studentRegistrationOpen' => RegistrationWindow::isOpen('akun')]);
    }

    /**
     * Daftar akun mandiri sebagai Peserta Magang atau Pembimbing (dosen/guru).
     *
     * Pembimbing tidak perlu didaftarkan admin, tetapi akunnya berstatus Menunggu Persetujuan sampai
     * Admin Kampus/Sekolah atau Super Admin menyetujuinya (AdvisorApprovalService), agar tidak ada
     * akun pembimbing palsu yang dipilih mahasiswa untuk menilai dirinya sendiri.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $isAdvisor = $request->registersAdvisor();
        if (! $isAdvisor && ! RegistrationWindow::isOpen('akun')) {
            throw ValidationException::withMessages(['register_as' => 'Pendaftaran akun peserta magang sedang ditutup.']);
        }

        $user = DB::transaction(function () use ($request, $isAdvisor) {
            $data = [
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'password' => Hash::make($request->validated('password')),
                'role' => $isAdvisor ? 'dosen' : 'mahasiswa',
            ];

            if ($isAdvisor) {
                // Nama/akronim yang dikenal (mis. "unesa") dipakai ulang; nama baru masuk daftar verifikasi Super Admin.
                $name = $request->validated('university');
                $id = $request->validated('selected_institution_id');
                $institution = $id ? University::whereKey($id)->where('is_verified', true)->where('status', 'active')->where('name', $name)->first() : null;
                if ($id && ! $institution) {
                    throw ValidationException::withMessages(['university' => 'Pilihan institusi berubah. Silakan pilih kembali.']);
                }
                $institution ??= $this->advisorInstitution($name);
                $data['university_id'] = $institution->id;
                $data['university'] = $institution->name;
                $mayActivate = ! RoleWorkflow::advisorApprovalRequired() && $institution->is_verified && $institution->status === 'active';
                $data['status'] = $mayActivate ? AccountStatus::ACTIVE->value : AccountStatus::PENDING->value;
            }

            $user = User::create($data);
            if ($isAdvisor && $data['status'] === AccountStatus::ACTIVE->value) {
                AuditLog::record('ADVISOR_ACCOUNT_AUTO_ACTIVATE', 'User', $user->id, ['university_id' => $user->university_id]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        if ($isAdvisor) {
            $approvalBy = RoleWorkflow::institutionAdminEnabled() ? 'Admin Kampus/Sekolah' : 'Super Admin';
            $message = $user->isPendingApproval()
                ? "Akun Pembimbing berhasil dibuat. Akun Anda menunggu persetujuan {$approvalBy} sebelum dapat dipilih peserta magang."
                : 'Akun Pembimbing aktif dan dapat dipilih oleh peserta magang dari institusi Anda.';

            return redirect()->route('dashboard')->with('success', $message);
        }

        return redirect()->route('student.profile.edit')->with('success', 'Akun berhasil dibuat! Silakan lengkapi profil Anda.');
    }

    /**
     * Institusi akun Pembimbing. Bila beberapa institusi bernama sama, kota wajib disebut ("Nama · Kota")
     * agar akun tidak menempel ke sekolah yang salah. Kota yang tidak cocok menjadi data baru untuk diverifikasi.
     *
     * @throws ValidationException
     */
    private function advisorInstitution(string $typed): University
    {
        [$name, $city] = array_pad(array_map('trim', explode('·', $typed, 2)), 2, '');
        $same = app(UniversityResolver::class)->sameNamed($name);

        if ($city === '' && $same->count() > 1) {
            $options = $same->map(fn (University $u) => $u->cityLabel())->filter()->unique()
                ->take(15)->map(fn (string $label) => "\"{$name} · {$label}\"")->implode(', ');

            throw ValidationException::withMessages([
                'university' => "Ada beberapa sekolah/kampus bernama \"{$name}\". Tambahkan nama kota setelah tanda ·"
                    .($options !== '' ? ", contoh: {$options}." : '.'),
            ]);
        }

        if ($city !== '') {
            $inCity = $same->filter(fn (University $u) => UniversityResolver::normalize($u->cityLabel()) === UniversityResolver::normalize($city));
            if ($inCity->count() === 1) {
                return University::findOrFail($inCity->first()->id);
            }
        }

        return University::findOrCreateUnverified($typed);
    }
}
