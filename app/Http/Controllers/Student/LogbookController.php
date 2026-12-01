<?php

namespace App\Http\Controllers\Student;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Logbook;
use App\Models\Placement;
use App\Services\LogbookCsv;
use App\Services\PrivateDocumentStorage;
use App\Services\UniversityResolver;
use App\Support\EvaluationPolicy;
use App\Support\UploadRules;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    /**
     * Helper untuk mengambil pengajuan magang yang aktif / berjalan
     * Mencegah pembajakan data oleh pengajuan lama yang sudah resigned/rejected
     */
    protected function getActiveInternship($userId)
    {
        $app = Application::where('user_id', $userId)
            ->whereNotIn('status', ['rejected', 'resigned'])
            ->whereHas('placement')
            ->latest()
            ->first()
            ?? Application::where('user_id', $userId)
                ->whereNotIn('status', ['rejected', 'resigned'])
                ->latest()
                ->first()
            ?? Application::where('user_id', $userId)->latest()->first();

        if ($app) {
            $app->checkAndSyncActiveStatus();
        }

        return $app;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;

        // 1. Ambil data pengajuan magang
        $application = $this->getActiveInternship($userId);

        // 2. Cegat HANYA jika mahasiswa benar-benar BELUM PERNAH daftar magang
        if (! $application) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda belum memiliki pengajuan magang aktif. Silakan daftar magang terlebih dahulu.');
        }

        // Pemicu on-the-fly jika tanggal mulai telah tiba
        $application->autoActivateIfStarted();

        if ($request->query('export') === 'csv') {
            return LogbookCsv::download(Logbook::whereHas('placement', fn ($query) => $query->where('application_id', $application->id)));
        }

        // 3. Tentukan status lifecycle pengajuan
        $lifecycle = $application->status instanceof ApplicationStatus ? strtoupper($application->status->value) : strtoupper((string) $application->status);

        // 4. Inisialisasi variabel penempatan & logbook
        $placement = null;
        $logbooks = collect();
        $requiresDpl = $this->isDplRequiredForStudent($user);

        // 5. Jika pengajuan sudah memiliki placement (Diterima / Aktif)
        if ($application->placement) {
            $placement = Placement::where('application_id', $application->id)
                ->with(['pembimbing', 'mentor', 'academicAdvisor'])
                ->first();

            if ($placement) {
                $logbooks = Logbook::where('placement_id', $placement->id)
                    ->orderBy('date', 'desc')
                    ->get();
            }
        }

        // 6. Hitung statistik logbook
        $stats = [
            'total' => $logbooks->count(),
            'approved' => $logbooks->where('status', 'approved')->count(),
            'pending' => $logbooks->where('status', 'pending')->count(),
            'rejected' => $logbooks->where('status', 'rejected')->count(),
        ];

        // Oper $lifecycle juga ke view
        return view('student.logbook.index', compact(
            'application',
            'placement',
            'logbooks',
            'stats',
            'requiresDpl',
            'lifecycle'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $application = $this->getActiveInternship($user->id);

        if (! $application) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Anda belum memiliki pengajuan magang.');
        }

        $application->autoActivateIfStarted();
        $statusVal = $application->statusValue();

        if (! in_array($statusVal, [ApplicationStatus::ACTIVE->value, ApplicationStatus::ACCEPTED->value], true)) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook hanya dapat diisi jika status magang Anda sudah Diterima atau Aktif.');
        }

        $placement = Placement::where('application_id', $application->id)->first();
        $requiresDpl = $this->isDplRequiredForStudent($user);

        // DPL & mentor boleh menyusul: logbook tetap bisa diisi selama penempatan ACTIVE/ACCEPTED sudah ada.
        if (! $placement) {
            return redirect()->route('student.logbook.index')
                ->with('warning', 'Pengisian logbook hanya dapat dilakukan setelah data penempatan magang Anda tersedia.');
        }

        return view('student.logbook.create', compact('application'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $application = $this->getActiveInternship($user->id);

        if (! $application) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Anda belum memiliki pengajuan magang.');
        }

        $application->autoActivateIfStarted();
        $statusVal = $application->statusValue();

        if (! in_array($statusVal, [ApplicationStatus::ACTIVE->value, ApplicationStatus::ACCEPTED->value], true)) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook hanya dapat diisi jika status magang Anda sudah Diterima atau Aktif.');
        }

        $placement = Placement::where('application_id', $application->id)->first();
        $requiresDpl = $this->isDplRequiredForStudent($user);

        if (! $placement) {
            return redirect()->route('student.logbook.index')
                ->with('warning', 'Pengisian logbook hanya dapat dilakukan setelah data penempatan magang Anda tersedia.');
        }

        $request->validate([
            'date' => $this->logbookDateRules($application),
            'activity' => 'required|string|min:10',
            'attachment' => 'nullable|'.UploadRules::LOGBOOK_ATTACHMENT,
        ], [
            'date.required' => 'Tanggal kegiatan logbook wajib diisi.',
            'date.before_or_equal' => 'Tanggal kegiatan tidak boleh melewati hari ini.',
            'date.after_or_equal' => 'Tanggal kegiatan tidak boleh sebelum periode magang Anda dimulai.',
            'activity.required' => 'Uraian aktivitas harian magang wajib diisi.',
            'activity.min' => 'Uraian aktivitas harian minimal 10 karakter agar informatif.',
            'attachment.mimes' => 'Lampiran logbook harus berformat PDF, JPG, JPEG, atau PNG.',
            'attachment.max' => 'Ukuran file lampiran logbook maksimal 2MB (2048 KB).',
        ]);

        // Tombol Kembali browser menampilkan lagi form yang masih terisi; kirim ulang jangan membuat entri kembar.
        $sudahTersimpan = Logbook::where('placement_id', $placement->id)
            ->whereDate('date', $request->date)
            ->where('activity', $request->activity)
            ->exists();
        if ($sudahTersimpan) {
            return redirect()->route('student.logbook.index')
                ->with('warning', 'Logbook dengan tanggal dan uraian yang sama sudah tersimpan, jadi tidak disimpan dua kali.');
        }

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = app(PrivateDocumentStorage::class)->store($request->file('attachment'), PrivateDocumentStorage::LOGBOOK_DIR);
        }

        Logbook::create([
            'placement_id' => $placement->id,
            'date' => $request->date,
            'activity' => $request->activity,
            'attachment' => $filePath,
            'status' => 'pending',
            'lecturer_status' => $requiresDpl ? 'pending' : 'approved',
            'lecturer_feedback' => $requiresDpl ? null : 'Dilewati (Kebijakan Penilaian 100% Instansi Dinas)',
            'lecturer_verified_at' => $requiresDpl ? null : now(),
        ]);

        // Pemicu Otomatis 2: jika status penempatan masih accepted, otomatis ubah status Application dan Placement menjadi active
        if ($application->statusValue() === ApplicationStatus::ACCEPTED->value) {
            $application->update(['status' => ApplicationStatus::ACTIVE]);
            $application->status = ApplicationStatus::ACTIVE;

            AuditLog::record('AUTO_ACTIVATE_ON_FIRST_LOGBOOK', 'Application', $application->id, [
                'student_name' => $user->name,
                'activity_date' => $request->date,
                'reason' => 'Otomatis diaktifkan ke status ACTIVE saat logbook pertama berhasil disimpan.',
            ]);
        }

        // Evaluasi kelulusan otomatis jika naskah laporan & nilai sudah tuntas sebelumnya
        $placement->syncCompletionStatus();

        return redirect()->route('student.logbook.index')->with('success', 'Logbook kegiatan berhasil disimpan!');
    }

    /**
     * Tanggal logbook harus masuk akal: tidak di masa depan dan tidak sebelum magang dimulai.
     * Batas bawah memakai tanggal yang lebih awal antara tanggal mulai dan tanggal pengajuan dibuat,
     * karena mahasiswa berstatus Diterima boleh mulai mencatat sebelum tanggal mulai resmi.
     *
     * @return array<int, string>
     */
    protected function logbookDateRules(Application $application): array
    {
        $rules = ['required', 'date', 'before_or_equal:today'];

        $candidates = array_filter([
            $application->start_date ? Carbon::parse($application->start_date)->startOfDay() : null,
            $application->created_at?->copy()->startOfDay(),
        ]);
        if ($candidates !== []) {
            $rules[] = 'after_or_equal:'.min($candidates)->toDateString();
        }

        return $rules;
    }

    /**
     * Periksa apakah kampus mahasiswa mewajibkan DPL
     */
    protected function isDplRequiredForStudent($user): bool
    {
        $univ = app(UniversityResolver::class)->forUser($user);

        return EvaluationPolicy::for($univ)->requiresAdvisor;
    }

    public function edit($id)
    {
        $application = $this->getActiveInternship(Auth::id());

        if (! $application || ! in_array($application->statusValue(), [ApplicationStatus::ACTIVE->value, ApplicationStatus::ACCEPTED->value], true)) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook hanya dapat diisi jika status magang Anda sudah Diterima atau Aktif.');
        }

        $logbook = Logbook::findOrFail($id);

        // Pastikan logbook milik penempatan user yang sedang login
        if ($logbook->placement?->application?->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Keamanan: Hanya status PENDING / REJECTED yang bisa diedit
        if (strtolower($logbook->status) === 'approved' && strtolower($logbook->lecturer_status ?? 'approved') !== 'rejected') {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat diubah.');
        }

        return view('student.logbook.edit', compact('logbook', 'application'));
    }

    public function update(Request $request, $id)
    {
        $application = $this->getActiveInternship(Auth::id());

        if (! $application || ! in_array($application->statusValue(), [ApplicationStatus::ACTIVE->value, ApplicationStatus::ACCEPTED->value], true)) {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook hanya dapat diisi jika status magang Anda sudah Diterima atau Aktif.');
        }

        $request->validate([
            'date' => $this->logbookDateRules($application),
            'activity' => 'required|string|min:10',
            'attachment' => 'nullable|'.UploadRules::LOGBOOK_ATTACHMENT,
        ], [
            'date.required' => 'Tanggal kegiatan logbook wajib diisi.',
            'date.before_or_equal' => 'Tanggal kegiatan tidak boleh melewati hari ini.',
            'date.after_or_equal' => 'Tanggal kegiatan tidak boleh sebelum periode magang Anda dimulai.',
            'activity.required' => 'Uraian aktivitas harian magang wajib diisi.',
            'activity.min' => 'Uraian aktivitas harian minimal 10 karakter agar informatif.',
            'attachment.mimes' => 'Lampiran logbook harus berformat PDF, JPG, JPEG, atau PNG.',
            'attachment.max' => 'Ukuran file lampiran logbook maksimal 2MB (2048 KB).',
        ]);

        $logbook = Logbook::findOrFail($id);

        if ($logbook->placement?->application?->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (strtolower($logbook->status) === 'approved' && strtolower($logbook->lecturer_status ?? 'approved') !== 'rejected') {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat diubah.');
        }

        if ($request->hasFile('attachment')) {
            $storage = app(PrivateDocumentStorage::class);
            $storage->delete($logbook->attachment);
            $logbook->attachment = $storage->store($request->file('attachment'), PrivateDocumentStorage::LOGBOOK_DIR);
        }

        $logbook->date = $request->date;
        $logbook->activity = $request->activity;

        if (strtolower($logbook->status) === 'rejected') {
            $logbook->status = 'pending';
        }
        if (strtolower($logbook->lecturer_status ?? '') === 'rejected') {
            $logbook->lecturer_status = 'pending';
        }

        $logbook->save();

        return redirect()->route('student.logbook.index')
            ->with('success', 'Logbook kegiatan berhasil diperbarui!');
    }

    /**
     * Hapus entri logbook kegiatan (hanya untuk logbook yang belum disetujui)
     */
    public function destroy($id)
    {
        $logbook = Logbook::findOrFail($id);

        // Pastikan logbook milik penempatan mahasiswa yang sedang login
        if ($logbook->placement?->application?->user_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Keamanan: Logbook yang sudah approved oleh mentor/dosen tidak boleh dihapus
        if (strtolower($logbook->status) === 'approved') {
            return redirect()->route('student.logbook.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat dihapus.');
        }

        // Hapus file lampiran jika ada
        if ($logbook->attachment) {
            app(PrivateDocumentStorage::class)->delete($logbook->attachment);
        }

        $logbook->delete();

        return redirect()->route('student.logbook.index')
            ->with('success', 'Entri logbook berhasil dihapus.');
    }
}
