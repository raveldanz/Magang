<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.mentors.index') }}" class="p-2 rounded-xl bg-white border border-gray-200 text-gray-600 hover:text-gray-900 transition flex items-center justify-center shadow-xs" title="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-black text-xl text-gray-900 tracking-tight">
                    Edit Data Mentor Lapangan
                </h2>
                <p class="text-xs text-gray-500">Perbarui identitas, instansi, atau status keaktifan mentor</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 sm:p-8">

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="p-4 mb-6 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-xs text-rose-900 text-sm">
                        <div class="font-bold flex items-center gap-1.5 mb-1 text-rose-800">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            Terdapat kesalahan pengisian formulir:
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.mentors.update', $mentor->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Nama Lengkap dan Gelar <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $mentor->name) }}" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Email Kedinasan / Akun Login <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $mentor->email) }}" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-mono">
                    </div>

                    @if(! $isSuperAdmin && auth()->user()->unit_id)
                        <input type="hidden" name="unit_id" value="{{ auth()->user()->unit_id }}">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Bidang Kerja Tempat Bertugas
                            </label>
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 flex items-center justify-between">
                                <span>{{ $mentor->unit->name ?? (auth()->user()->unit->name ?? 'Bidang Kerja Aktif') }}</span>
                                <span class="text-[10px] bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded-md font-semibold">Terkunci Otomatis</span>
                            </div>
                        </div>
                    @else
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Bidang Resmi Dispusip Tempat Bertugas <span class="text-rose-500">*</span>
                            </label>
                            <select name="unit_id" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-medium">
                                <option value="">-- Pilih Salah Satu dari 4 Bidang Resmi --</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}" {{ old('unit_id', $mentor->unit_id) == $u->id ? 'selected' : '' }}>{{ $u->name }} (Kuota: {{ $u->quota }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if($isSuperAdmin && $agencies->count() > 1)
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Instansi Dinas <span class="text-rose-500">*</span>
                            </label>
                            <x-searchable-select
                                name="agency_profile_id"
                                placeholder="-- Pilih Instansi Dispusip --"
                                :items="$agencies->map(fn($ag) => ['id' => $ag->id, 'name' => $ag->agency_name, 'acronym' => $ag->acronym, 'meta' => $ag->city])"
                                :selected="old('agency_profile_id', $mentor->agency_profile_id)"
                                :required="false"
                            />
                        </div>
                    @else
                        <input type="hidden" name="agency_profile_id" value="{{ $mentor->agency_profile_id ?? ($currentAgency?->id ?? 1) }}">
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Status Keaktifan
                        </label>
                        <select name="status" class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-medium">
                            @foreach(\App\Enums\AccountStatus::cases() as $accountCase)
                                <option value="{{ $accountCase->value }}" {{ old('status', $mentor->status ?? 'active') === $accountCase->value ? 'selected' : '' }}>{{ $accountCase->label() }}</option>
                            @endforeach
                        </select>
                        <x-status-legend type="account" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.mentors.index') }}" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95 cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>

            @if ($runningPlacements->isNotEmpty())
                <section class="mt-6 bg-white rounded-2xl border border-amber-200 shadow-xs p-6 sm:p-8" aria-label="Pindahkan peserta">
                    <h3 class="text-sm font-black text-slate-900">Pindahkan peserta ke mentor lain</h3>
                    <p class="text-xs text-slate-600 mt-1">
                        {{ $mentor->name }} masih membimbing <strong>{{ $runningPlacements->count() }} peserta</strong> yang belum selesai. Bila mentor ini pindah tugas, pensiun, atau cuti panjang, pindahkan pesertanya lebih dulu supaya logbook dan penilaian tetap berjalan. Riwayat peserta yang sudah selesai tetap atas nama {{ $mentor->name }}.
                    </p>
                    <ul class="mt-3 text-xs text-slate-700 list-disc pl-5 space-y-0.5 max-h-40 overflow-y-auto">
                        @foreach ($runningPlacements as $placement)
                            <li class="[overflow-wrap:anywhere]">{{ $placement->application?->user?->name ?? 'Peserta' }}</li>
                        @endforeach
                    </ul>

                    @if ($transferCandidates->isEmpty())
                        <p class="mt-4 text-xs font-semibold text-rose-700">Belum ada mentor aktif lain di instansi ini. Tambahkan mentor baru dulu, lalu kembali ke halaman ini.</p>
                    @else
                        <form method="POST" action="{{ route('admin.mentors.transfer_students', $mentor->id) }}" class="mt-4 flex flex-col sm:flex-row sm:items-end gap-3"
                              onsubmit="return confirm('Pindahkan {{ $runningPlacements->count() }} peserta ke mentor yang dipilih?');">
                            @csrf
                            <div class="flex-1">
                                <label for="target_mentor_id" class="block text-xs font-bold text-slate-700 mb-1">Mentor tujuan</label>
                                <select id="target_mentor_id" name="target_mentor_id" required class="w-full min-h-[44px] rounded-xl border-slate-300 text-sm">
                                    <option value="">Pilih mentor</option>
                                    @foreach ($transferCandidates as $candidate)
                                        <option value="{{ $candidate->id }}">{{ $candidate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="h-11 px-5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold whitespace-nowrap">Pindahkan peserta</button>
                        </form>
                    @endif
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
