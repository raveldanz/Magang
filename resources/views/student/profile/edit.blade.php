@php
    // Label awal (sebelum JavaScript jalan) mengikuti jenjang peserta: sekolah atau perguruan tinggi
    $isSchoolProfile = old('education_level', $profile?->education_level) === 'sekolah';
    $initialLevel = $isSchoolProfile ? 'sekolah' : 'perguruan_tinggi';
    $initialDocs = $documentOptions[$initialLevel];
    $missingByLevel = [];
    foreach ($documentOptions as $level => $options) {
        $missing = [];
        if ($options['cv']['required'] && empty($profile->cv_path)) $missing[] = 'Curriculum Vitae (CV)';
        if ($options['id_card']['required'] && empty($profile->id_card_path)) $missing[] = 'KTP / KTM / Kartu Pelajar';
        if ($options['transkrip']['required'] && empty($profile->transcript_path)) $missing[] = 'Transkrip nilai / rapor';
        $missingByLevel[$level] = implode(', ', $missing);
    }
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">
            {{ __('Profil Peserta Magang') }}
        </h2>
    </x-slot>

    <div data-student-fields class="py-5 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6"
             data-photo-url="{{ ($profile?->photo ?? $user?->studentProfile?->photo) ? route('student.photo', $user->id) . '?v=' . substr(md5((string) ($profile?->photo ?? $user?->studentProfile?->photo)), 0, 8) : '' }}"
             x-data="{
                photoPreview: '',
                init() { this.photoPreview = this.$root.dataset.photoUrl; },
                photoName: '',
                educationLevel: @js($initialLevel),
                documentOptions: @js($documentOptions),
                missingByLevel: @js($missingByLevel),
                get documents() { return this.documentOptions[this.educationLevel]; },
                showModal: false,
                cvName: '',
                idCardName: '',
                handlePhotoChange(e) {
                    const file = e.target.files[0];
                    if (!file) {
                        this.photoName = '';
                        this.photoPreview = this.$root.dataset.photoUrl;
                        return;
                    }
                    this.photoName = file.name;
                    this.photoPreview = URL.createObjectURL(file);
                }
             }">

            <!-- Flash Success Message -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl shadow-xs flex items-center justify-between text-emerald-900 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Flash Error Message -->
            @if (session('error'))
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-xs flex items-center justify-between text-rose-900 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Validation Errors Summary Banner -->
            @if ($errors->any())
                <div data-field-summary class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-xs text-rose-900 text-xs sm:text-sm space-y-1">
                    <div class="flex items-center gap-2 font-bold text-rose-950">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>Mohon periksa kembali formulir Anda. Terjadi kesalahan pengisian atau unggah berkas:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-800 pl-6">
                        @foreach ($errors->getMessages() as $field => $messages)
                            <li data-field-message="{{ $field }}">{{ implode(' ', $messages) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Banner Ringkasan Dokumen Prasyarat Magang -->
            @if (array_filter($missingByLevel) && !session('success'))
                <div x-show="missingByLevel[educationLevel]" @if (!$missingByLevel[$initialLevel]) style="display:none" @endif class="p-4 bg-amber-50/90 border-l-4 border-amber-500 rounded-r-xl shadow-xs text-amber-950 text-xs sm:text-sm space-y-1">
                    <div class="flex items-center gap-2 font-bold">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Kelengkapan Berkas Magang Belum Lengkap</span>
                    </div>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Untuk dapat mendaftar magang ke instansi, mohon lengkapi berkas wajib berikut di bagian bawah formulir:
                        <strong x-text="missingByLevel[educationLevel]">{{ $missingByLevel[$initialLevel] }}</strong>.
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- SISI KIRI (4 Col): KHUSUS PREVIEW IDENTITAS dan AKADEMIK -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                        <div class="flex items-start gap-4">

                            <!-- Avatar Kotak dengan Icon Kamera -->
                            <div class="relative shrink-0 group">
                                <div @click="if (photoPreview) showModal = true"
                                     :title="photoPreview ? 'Lihat Foto Profil' : 'Belum Ada Foto'"
                                     class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-slate-100 shadow-md flex items-center justify-center bg-gradient-to-tr from-blue-700 to-indigo-700 text-white font-black text-xl relative select-none"
                                     :class="photoPreview ? 'cursor-pointer' : 'cursor-default'">

                                    <!-- Foto Profil / Inisial -->
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" alt="Foto Profil" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <span>{{ strtoupper(substr($user->name ?? 'M', 0, 2)) }}</span>
                                    </template>

                                    <!-- Overlay Icon Kamera -->
                                    <template x-if="photoPreview">
                                        <div class="absolute inset-0 bg-blue-950/40 opacity-0 group-hover:opacity-100 transition-all duration-200 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white drop-shadow-md transition-transform duration-200 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Identitas Mahasiswa --}}
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-base text-slate-900 [overflow-wrap:anywhere]">{{ $user->name }}</h3>
                                <p class="text-xs text-slate-500 [overflow-wrap:anywhere]">{{ $user->email }}</p>

                                <div class="mt-1.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ empty($profile?->education_level) ? 'Peserta Magang' : ($profile->isSchoolStudent() ? 'Siswa PKL' : 'Mahasiswa Magang') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Akademik -->
                        <div class="pt-4 border-t border-slate-100 space-y-3 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">{{ empty($profile?->education_level) ? 'NIM/NIS' : $profile->identityNumberLabel() }}</span>
                                <strong class="text-slate-800 font-bold text-right [overflow-wrap:anywhere] max-w-[170px]">{{ $profile?->nim ?: 'Belum Diisi' }}</strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">{{ empty($profile?->education_level) ? 'Kampus/Sekolah' : ($profile->isSchoolStudent() ? 'Sekolah' : 'Kampus') }}</span>
                                <strong class="text-slate-800 font-bold text-right [overflow-wrap:anywhere] max-w-[170px]" title="{{ $profile?->universitas ?? $user->university ?? '-' }}">
                                    {{ $profile?->universitas ?? $user->university ?? '-' }}
                                </strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">{{ empty($profile?->education_level) ? 'Prodi/Jurusan' : ($profile->isSchoolStudent() ? 'Jurusan' : 'Program Studi') }}</span>
                                <strong class="text-slate-800 font-bold text-right [overflow-wrap:anywhere] max-w-[170px]" title="{{ $profile?->jurusan ?? $profile?->major ?? '-' }}">
                                    {{ $profile?->jurusan ?? $profile?->major ?? '-' }}
                                </strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">{{ empty($profile?->education_level) ? 'Semester/Kelas' : ($profile->isSchoolStudent() ? 'Kelas' : 'Semester') }}</span>
                                <strong class="text-slate-800 font-bold">{{ $profile?->periodLabel() ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Petunjuk Kelengkapan Profil -->
                    <div class="bg-blue-50/60 rounded-2xl p-5 border border-blue-100 shadow-2xs space-y-2.5">
                        <div class="flex items-center gap-2 text-blue-900 font-bold text-xs">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Ketentuan Data Profil</span>
                        </div>
                        <ul class="text-[11px] text-blue-800/90 space-y-1.5 list-disc list-inside leading-relaxed">
                            <li>Gunakan foto formal dan jelas berformat JPG/PNG (maks. 2MB).</li>
                            <li>Pastikan NIM/NIS, kampus/sekolah, dan nomor WhatsApp aktif terisi benar.</li>
                        </ul>
                    </div>
                </div>

                <!-- SISI KANAN (8 Col): FORM CARD UTAMA -->
                <div class="lg:col-span-8">
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">

                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900">Data Akademik, Pribadi dan Kontak Darurat</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Lengkapi informasi foto, akademik, dan kontak Anda untuk keperluan administrasi magang</p>
                        </div>

                        <form action="{{ route('student.profile.update') }}" @input.capture="const field = $event.target;
                                  if (!$event.isComposing && ['name', 'faculty', 'jurusan', 'alamat', 'emergency_contact_name'].includes(field.name)) {
                                      const upper = field.value.toLocaleUpperCase('id-ID');
                                      if (field.value !== upper) {
                                          const caret = field.value.slice(0, field.selectionStart).toLocaleUpperCase('id-ID').length;
                                          field.value = upper;
                                          field.setSelectionRange(caret, caret);
                                      }
                                  }"
                              data-autosave="profil-{{ auth()->id() }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <!-- Section 1: Identitas Akun, Foto dan NIM -->
                            <div class="space-y-4">
                                <h4 class="text-xs font-black uppercase text-blue-700 tracking-wider flex items-center gap-2">
                                    <span>Identitas Akun dan Peserta Magang</span>
                                </h4>

                                {{-- Input Berkas Foto Profil Mahasiswa (Konsisten dengan Dokumen Lain) --}}
@php
    $hasPhoto = !empty($profile?->photo ?? $user?->studentProfile?->photo);
    $photoRawPath = $profile?->photo ?? $user?->studentProfile?->photo;
    $photoExt = $hasPhoto ? pathinfo($photoRawPath, PATHINFO_EXTENSION) : 'jpg';
    $photoDisplayName = $hasPhoto ? ('Foto_' . ($profile?->nim ?? 'Peserta') . '.' . $photoExt) : '';
@endphp

<div class="space-y-2">
    <x-input-label for="photo" :value="$requiredProfile['foto'] ? 'Foto Profil Peserta (Wajib)' : 'Foto Profil Peserta (Opsional)'" class="text-xs font-bold uppercase tracking-wider" />

    <div class="flex items-center gap-2 w-full">
        <!-- Hidden Native Input -->
        <input id="photo"
               name="photo"
               type="file" data-max-kb="2048"
               accept="image/jpeg,image/png,image/jpg"
               @required($requiredProfile['foto'] && ! $hasPhoto)
               class="sr-only"
               @change="handlePhotoChange($event)" />

        <!-- Tombol Pilih Berkas Mandiri -->
        <button type="button"
                @click="document.getElementById('photo').click()"
                class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition shrink-0 cursor-pointer shadow-2xs">
            Pilih Berkas
        </button>

        <!-- Nama Berkas Foto (Dapat Diklik Langsung untuk Pratinjau) -->
        <div class="min-w-0 flex-1 break-words text-xs sm:truncate">
            <!-- Jika baru saja memilih file dari komputer -->
            <template x-if="photoName">
                <a href="javascript:void(0)"
                   @click="showModal = true"
                   class="text-blue-600 hover:text-blue-800 hover:underline font-semibold truncate block cursor-pointer"
                   :title="photoName"
                   x-text="photoName"></a>
            </template>

            <!-- Jika sudah ada foto tersimpan sebelumnya di akun -->
            @if($hasPhoto)
                <template x-if="!photoName">
                    <a href="javascript:void(0)"
                       @click="showModal = true"
                       class="text-blue-600 hover:text-blue-800 hover:underline font-semibold truncate block cursor-pointer"
                       title="Klik untuk melihat foto profil">
                        {{ $photoDisplayName }}
                    </a>
                </template>
            @else
                <template x-if="!photoName">
                    <span class="text-slate-400">Belum ada berkas dipilih</span>
                </template>
            @endif
        </div>
    </div>

    <p class="text-[10px] text-slate-400">Format: JPG, JPEG, PNG (Maks. 2MB)</p>
    <x-input-error data-inline-for="photo" :messages="$errors->get('photo')" class="mt-1" />
</div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="name" value="Nama Lengkap (Sesuai Akun)" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('name', mb_strtoupper($user->name))" required />
                                        <x-input-error data-inline-for="name" :messages="$errors->get('name')" class="mt-1" />
                                    </div>

                                    <div>
                                        <label for="nim" class="block font-medium text-xs font-bold uppercase tracking-wider text-gray-700"
                                               x-text="educationLevel === 'sekolah' ? 'Nomor Induk Siswa (NIS / NISN)' : 'Nomor Induk Mahasiswa (NIM)'">{{ $isSchoolProfile ? 'Nomor Induk Siswa (NIS / NISN)' : 'Nomor Induk Mahasiswa (NIM)' }}</label>
                                        <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('nim', $profile?->nim ?? '')" x-bind:placeholder="educationLevel === 'sekolah' ? 'Contoh: 0061234567' : 'Contoh: 22081010001'" placeholder="Contoh: 22081010001" required />
                                        <x-input-error data-inline-for="nim" :messages="$errors->get('nim')" class="mt-1" />
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Data Perguruan Tinggi dan Akademik -->
                            <div class="space-y-4 pt-2 border-t border-slate-100">
                                <h4 class="text-xs font-black uppercase text-blue-700 tracking-wider flex items-center gap-2">
                                    <span>Data Kampus / Sekolah dan Akademik</span>
                                </h4>

                                <!-- Pilihan Jenjang: Perguruan Tinggi atau Sekolah (revisi 16 Nov 2026) -->
                                <fieldset>
                                    <legend class="text-xs font-bold uppercase tracking-wider text-gray-700">Saya peserta magang dari</legend>
                                    <div class="mt-1.5 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                                               :class="educationLevel === 'perguruan_tinggi' ? 'border-blue-500 bg-blue-50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                                            <input type="radio" name="education_level" value="perguruan_tinggi" x-model="educationLevel" class="text-blue-600 focus:ring-blue-500">
                                            <span class="text-sm">
                                                <strong class="block text-slate-900">Perguruan Tinggi</strong>
                                                <span class="text-xs text-slate-600">Mahasiswa D3/D4/S1</span>
                                            </span>
                                        </label>
                                        <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                                               :class="educationLevel === 'sekolah' ? 'border-blue-500 bg-blue-50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                                            <input type="radio" name="education_level" value="sekolah" x-model="educationLevel" class="text-blue-600 focus:ring-blue-500">
                                            <span class="text-sm">
                                                <strong class="block text-slate-900">Sekolah</strong>
                                                <span class="text-xs text-slate-600">Siswa PKL SMK/SMA/MA</span>
                                            </span>
                                        </label>
                                    </div>
                                    <x-input-error data-inline-for="education_level" :messages="$errors->get('education_level')" class="mt-1" />
                                </fieldset>

                                <!-- Pilihan Universitas -->
                                @php
                                    $selectedUniversity = old('university_id', $currentUniversityId ?? '');
                                    $currentUniv = $universities->firstWhere('id', (int) $selectedUniversity);
                                @endphp
                                <div>
                                    <x-searchable-select
                                        name="university_id"
                                        :items="$universities"
                                        :remote-url="route('institutions.search')"
                                        :selected="$selectedUniversity"
                                        :allow-custom="true"
                                        custom-name="custom_university_name"
                                        custom-label="[+] Sekolah/kampus tidak ada? Tambahkan manual"
                                        label="Asal Kampus / Sekolah"
                                        placeholder="-- Cari nama kampus/sekolah atau singkatan (misal: UNESA, ITS, SMKN 1 Surabaya) --"
                                        :required="true"
                                    />
                                    <x-input-error data-inline-for="university_id" :messages="$errors->get('university_id')" class="mt-1" />
                                    <x-input-error data-inline-for="custom_university_name" :messages="$errors->get('custom_university_name')" class="mt-1" />

                                    @if (session('university_suggestions'))
                                        <div class="mt-2 p-3 rounded-xl bg-blue-50 border border-blue-200 space-y-2">
                                            <p class="text-[11px] font-bold text-blue-900">Apakah maksud Anda salah satu sekolah/kampus ini? Klik untuk memakai dan menyimpan:</p>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach (session('university_suggestions') as $suggestion)
                                                    <button type="submit" name="university_id" value="{{ $suggestion['id'] }}"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-blue-200 text-[11px] font-semibold text-blue-800 hover:bg-blue-100 transition">
                                                        {{ $suggestion['name'] }}@if (!empty($suggestion['acronym'])) <span class="text-blue-500">({{ $suggestion['acronym'] }})</span>@endif
                                                    </button>
                                                @endforeach
                                            </div>
                                            <label class="flex items-start gap-2 text-[11px] text-slate-700">
                                                <input type="checkbox" name="confirm_new_university" value="1" class="mt-0.5 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                                <span>Bukan, sekolah/kampus saya <strong>berbeda</strong> - tetap daftarkan "{{ old('custom_university_name') }}" sebagai data baru (akan diverifikasi Admin).</span>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($currentUniv && !$currentUniv->is_verified)
                                        <p class="text-[11px] text-amber-700 mt-1.5 flex items-center gap-1 font-medium">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            <span>Kampus/sekolah Anda sedang dalam status <strong>{{ \App\Models\University::LABEL_PENDING_VERIFICATION }}</strong> oleh Admin. Anda tetap dapat melanjutkan pengajuan magang.</span>
                                        </p>
                                    @endif
                                </div>

                                <!-- Grid Fakultas, Jurusan, Semester/Kelas (siswa sekolah tidak punya fakultas) -->
                                <div class="grid grid-cols-1 gap-4" :class="educationLevel === 'sekolah' ? 'sm:grid-cols-2' : 'sm:grid-cols-3'">
                                    <div x-show="educationLevel !== 'sekolah'" @style(['display: none' => $isSchoolProfile])>
                                        <x-input-label for="faculty" value="Fakultas" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="faculty" name="faculty" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('faculty', $profile?->faculty ?? $profile?->fakultas ?? '')" placeholder="Contoh: Ilmu Komputer" x-bind:required="educationLevel !== 'sekolah'" x-bind:disabled="educationLevel === 'sekolah'" />
                                        <x-input-error data-inline-for="faculty" :messages="$errors->get('faculty')" class="mt-1" />
                                    </div>

                                    <div>
                                        <label for="jurusan" class="block font-medium text-xs font-bold uppercase tracking-wider text-gray-700"
                                               x-text="educationLevel === 'sekolah' ? 'Jurusan / Kompetensi Keahlian' : 'Program Studi / Jurusan'">{{ $isSchoolProfile ? 'Jurusan / Kompetensi Keahlian' : 'Program Studi / Jurusan' }}</label>
                                        <x-text-input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('jurusan', $profile?->jurusan ?? $profile?->major ?? '')" x-bind:placeholder="educationLevel === 'sekolah' ? 'Contoh: Otomatisasi Tata Kelola Perkantoran' : 'Contoh: Teknik Informatika'" placeholder="Contoh: Teknik Informatika" :required="$requiredProfile['jurusan']" />
                                        <x-input-error data-inline-for="jurusan" :messages="$errors->get('jurusan')" class="mt-1" />
                                    </div>

                                    <div>
                                        <label for="semester" class="block font-medium text-xs font-bold uppercase tracking-wider text-gray-700"
                                               x-text="educationLevel === 'sekolah' ? 'Kelas Saat Ini (10-13)' : 'Semester Saat Ini'">{{ $isSchoolProfile ? 'Kelas Saat Ini (10-13)' : 'Semester Saat Ini' }}</label>
                                        <x-text-input id="semester" name="semester" type="text" inputmode="numeric" class="mt-1 block w-full text-xs sm:text-sm" :value="old('semester', $profile?->semester ?? '')" x-bind:placeholder="educationLevel === 'sekolah' ? 'Contoh: 11' : 'Contoh: 5 / 6 / 7'" placeholder="Contoh: 5 / 6 / 7" :required="$requiredProfile['semester']" />
                                        <x-input-error data-inline-for="semester" :messages="$errors->get('semester')" class="mt-1" />
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3: Kontak Pribadi dan Domisili -->
                            <div class="space-y-4 pt-2 border-t border-slate-100">
                                <h4 class="text-xs font-black uppercase text-blue-700 tracking-wider flex items-center gap-2">
                                    <span>Kontak Pribadi dan Domisili</span>
                                </h4>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="phone" value="No. WhatsApp / HP Aktif" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('phone', $profile?->phone ?? '')" placeholder="Contoh: 081234567890" :required="$requiredProfile['telepon']" />
                                        <x-input-error data-inline-for="phone" :messages="$errors->get('phone')" class="mt-1" />
                                    </div>

                                    <div>
                                        <x-input-label for="alamat" value="Alamat Domisili / Tempat Tinggal*" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="alamat" name="alamat" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('alamat', $profile?->alamat ?? $profile?->address ?? '')" placeholder="Contoh: Jl. Rungkut Asri Timur No. 12, Surabaya" />
                                        <x-input-error data-inline-for="alamat" :messages="$errors->get('alamat')" class="mt-1" />
                                    </div>
                                </div>
                            </div>

                            <!-- Section 4: Kontak Darurat -->
                            <div class="space-y-4 pt-2 border-t border-slate-100">
                                <h4 class="text-xs font-black uppercase text-blue-700 tracking-wider flex items-center gap-2">
                                    <span>Kontak Darurat (Orang Tua / Wali)</span>
                                </h4>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="emergency_contact_name" value="Nama Kontak Darurat atau Hubungan Keluarga" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="emergency_contact_name" name="emergency_contact_name" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('emergency_contact_name', $profile?->emergency_contact_name ?? '')" placeholder="Contoh: Bpk. Haryanto - Ayah" />
                                        <x-input-error data-inline-for="emergency_contact_name" :messages="$errors->get('emergency_contact_name')" class="mt-1" />
                                    </div>

                                    <div>
                                        <x-input-label for="emergency_contact_phone" value="Nomor HP Kontak Darurat" class="text-xs font-bold uppercase tracking-wider" />
                                        <x-text-input id="emergency_contact_phone" name="emergency_contact_phone" type="text" class="mt-1 block w-full text-xs sm:text-sm" :value="old('emergency_contact_phone', $profile?->emergency_contact_phone ?? '')" placeholder="Contoh: 081298765432" />
                                        <x-input-error data-inline-for="emergency_contact_phone" :messages="$errors->get('emergency_contact_phone')" class="mt-1" />
                                    </div>
                                </div>
                                <p class="text-xs text-slate-400 italic">Kolom kontak darurat bersifat opsional.</p>
                            </div>

                            {{-- Section 5: Dokumen Berkas Personal Mahasiswa --}}
<div class="space-y-4 pt-2 border-t border-slate-100">
    <div class="flex items-center justify-between">
        <h4 class="text-xs font-black uppercase text-blue-700 tracking-wider flex items-center gap-2">
            <span>Dokumen Persyaratan Magang</span>
        </h4>
        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
            Wajib untuk Pendaftaran
        </span>
    </div>
    <p class="text-xs text-slate-500 leading-relaxed">
        Unggah berkas identitas akademik Anda di sini satu kali saja. Berkas ini otomatis terhubung pada setiap pengajuan magang Anda, baik pendaftaran individu maupun tim kelompok.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">

        <!-- 1. Curriculum Vitae -->
        @php
            $hasCv = !empty($profile?->cv_path);
            $cvDisplayName = $hasCv ? ('CV_' . ($profile?->nim ?? 'Peserta') . '.' . pathinfo($profile->cv_path, PATHINFO_EXTENSION)) : '';
        @endphp
        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2.5 flex flex-col justify-between"
             x-data="{ selectedName: '' }">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    1. Curriculum Vitae
                    <span class="font-normal text-slate-600" x-text="documents.cv.required ? '(wajib untuk pengajuan)' : '(opsional)'">{{ $initialDocs['cv']['required'] ? '(wajib untuk pengajuan)' : '(opsional)' }}</span>
                </label>

                <!-- Custom File Input with Integrated Clickable Label -->
                <div class="flex items-center gap-2 w-full">
                    <input type="file" data-max-kb="{{ $initialDocs['cv']['maxKb'] }}" :data-max-kb="documents.cv.maxKb"
                           id="cv"
                           name="cv"
                           accept="{{ $initialDocs['cv']['accept'] }}" :accept="documents.cv.accept"
                           class="hidden"
                           @change="selectedName = $event.target.files[0]?.name || ''" />

                    <!-- Tombol Pilih Berkas Berdiri Sendiri -->
                    <button type="button"
                            @click="document.getElementById('cv').click()"
                            class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition shrink-0 cursor-pointer shadow-2xs">
                        Pilih Berkas
                    </button>

                    <!-- Tempat Teks / Nama File yang Menggantikan 'No file chosen' -->
                    <div class="min-w-0 flex-1 break-words text-xs sm:truncate">
                        <!-- Jika ada file baru yang dipilih dari perangkat -->
                        <template x-if="selectedName">
                            <span class="text-slate-700 font-medium block break-words sm:truncate" x-text="selectedName"></span>
                        </template>

                        <!-- Jika file sudah tersimpan di database: nama bersih dan bisa diklik -->
                        @if($hasCv)
                            <template x-if="!selectedName">
                                <a href="{{ route('student.document', ['userId' => $user->id, 'type' => 'cv']) }}"
                                   target="_blank"
                                   class="text-blue-600 hover:text-blue-800 hover:underline font-semibold truncate block cursor-pointer"
                                   title="Buka dokumen">
                                    {{ $cvDisplayName }}
                                </a>
                            </template>
                        @else
                            <template x-if="!selectedName">
                                <span class="text-slate-400">Belum ada berkas dipilih</span>
                            </template>
                        @endif
                    </div>
                </div>

                <p class="text-[10px] text-slate-500" x-text="documents.cv.hint">{{ $initialDocs['cv']['hint'] }}</p>
                <x-input-error data-inline-for="cv" :messages="$errors->get('cv')" class="mt-1" />
            </div>
        </div>

        {{-- 2. Kartu Tanda Mahasiswa (KTM) --}}
        @php
            $hasIdCard = !empty($profile?->id_card_path);
            $idCardExt = $hasIdCard ? pathinfo($profile->id_card_path, PATHINFO_EXTENSION) : 'pdf';
            $idCardDisplayName = $hasIdCard ? ('Identitas_' . ($profile?->nim ?? 'Peserta') . '.' . $idCardExt) : '';
        @endphp
        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2.5 flex flex-col justify-between"
             x-data="{ selectedName: '' }">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    2. KTP / KTM / Kartu Pelajar
                    <span class="font-normal text-slate-600" x-text="documents.id_card.required ? '(wajib untuk pengajuan)' : '(opsional)'">{{ $initialDocs['id_card']['required'] ? '(wajib untuk pengajuan)' : '(opsional)' }}</span>
                </label>

                <div class="flex items-center gap-2 w-full">
                    <input type="file" data-max-kb="{{ $initialDocs['id_card']['maxKb'] }}" :data-max-kb="documents.id_card.maxKb"
                           id="id_card"
                           name="id_card"
                           accept="{{ $initialDocs['id_card']['accept'] }}" :accept="documents.id_card.accept"
                           class="hidden"
                           @change="selectedName = $event.target.files[0]?.name || ''" />

                    <button type="button"
                            @click="document.getElementById('id_card').click()"
                            class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition shrink-0 cursor-pointer shadow-2xs">
                        Pilih Berkas
                    </button>

                    <div class="min-w-0 flex-1 break-words text-xs sm:truncate">
                        <template x-if="selectedName">
                            <span class="text-slate-700 font-medium block break-words sm:truncate" x-text="selectedName"></span>
                        </template>

                        @if($hasIdCard)
                            <template x-if="!selectedName">
                                <a href="{{ route('student.document', ['userId' => $user->id, 'type' => 'id_card']) }}"
                                   target="_blank"
                                   class="text-blue-600 hover:text-blue-800 hover:underline font-semibold truncate block cursor-pointer"
                                   title="Buka dokumen">
                                    {{ $idCardDisplayName }}
                                </a>
                            </template>
                        @else
                            <template x-if="!selectedName">
                                <span class="text-slate-400">Belum ada berkas dipilih</span>
                            </template>
                        @endif
                    </div>
                </div>

                <p class="text-[10px] text-slate-500" x-text="documents.id_card.hint">{{ $initialDocs['id_card']['hint'] }}</p>
                <x-input-error data-inline-for="id_card" :messages="$errors->get('id_card')" class="mt-1" />
            </div>
        </div>

        {{-- 3. Transkrip nilai / rapor: hanya tampil bila diaktifkan di Pengaturan Sistem untuk jenjang ini --}}
        @if(collect($documentOptions)->contains(fn ($options) => $options['transkrip']['enabled']))
        @php
            $hasTranscript = !empty($profile?->transcript_path);
            $transcriptExt = $hasTranscript ? pathinfo($profile->transcript_path, PATHINFO_EXTENSION) : 'pdf';
            $transcriptDisplayName = $hasTranscript ? ('Transkrip_' . ($profile?->nim ?? 'Peserta') . '.' . $transcriptExt) : '';
        @endphp
        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2.5 flex flex-col justify-between"
             x-data="{ selectedName: '' }"
             x-show="documents.transkrip.enabled"
             @unless($initialDocs['transkrip']['enabled']) style="display: none;" @endunless>
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    3. Transkrip Nilai / Rapor
                    <span class="font-normal text-slate-600" x-text="documents.transkrip.required ? '(wajib untuk pengajuan)' : '(opsional)'">{{ $initialDocs['transkrip']['required'] ? '(wajib untuk pengajuan)' : '(opsional)' }}</span>
                </label>

                <div class="flex items-center gap-2 w-full">
                    <input type="file" data-max-kb="{{ $initialDocs['transkrip']['maxKb'] }}" :data-max-kb="documents.transkrip.maxKb"
                           id="transkrip"
                           name="transkrip"
                           accept="{{ $initialDocs['transkrip']['accept'] }}" :accept="documents.transkrip.accept"
                           :disabled="!documents.transkrip.enabled"
                           class="hidden"
                           @change="selectedName = $event.target.files[0]?.name || ''" />

                    <button type="button"
                            @click="document.getElementById('transkrip').click()"
                            class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition shrink-0 cursor-pointer shadow-2xs">
                        Pilih Berkas
                    </button>

                    <div class="min-w-0 flex-1 break-words text-xs sm:truncate">
                        <template x-if="selectedName">
                            <span class="text-slate-700 font-medium block break-words sm:truncate" x-text="selectedName"></span>
                        </template>

                        @if($hasTranscript)
                            <template x-if="!selectedName">
                                <a href="{{ route('student.document', ['userId' => $user->id, 'type' => 'transkrip']) }}"
                                   target="_blank"
                                   class="text-blue-600 hover:text-blue-800 hover:underline font-semibold truncate block cursor-pointer"
                                   title="Buka dokumen">
                                    {{ $transcriptDisplayName }}
                                </a>
                            </template>
                        @else
                            <template x-if="!selectedName">
                                <span class="text-slate-400">Belum ada berkas dipilih</span>
                            </template>
                        @endif
                    </div>
                </div>

                <p class="text-[10px] text-slate-500" x-text="documents.transkrip.hint">{{ $initialDocs['transkrip']['hint'] }}</p>
                <x-input-error data-inline-for="transkrip" :messages="$errors->get('transkrip')" class="mt-1" />
            </div>
        </div>
        @endif

    </div>
</div>

                            <!-- Tombol Aksi Bawah -->
                            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-2.5 sm:gap-3">
                                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-5 py-3 sm:py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition text-center flex items-center justify-center">
                                    {{ __('Kembali ke Dashboard') }}
                                </a>

                                <button type="submit" class="w-full sm:w-auto px-6 py-3 sm:py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition cursor-pointer flex items-center justify-center">
                                    {{ __('Simpan Perubahan Profil') }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- Modal Popup / Lightbox Peninjauan Foto Penuh -->
            <div x-show="showModal"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4">

                <!-- Backdrop Gelap -->
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="showModal = false"
                     class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs"></div>

                <!-- Kontainer Gambar Pop-up -->
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="relative bg-white rounded-3xl p-4 max-w-sm sm:max-w-md w-full shadow-2xl z-10 border border-slate-100 space-y-3">

                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-800">Pratinjau Foto Profil</span>
                        <button type="button" @click="showModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Gambar Tampilan Penuh -->
                    <div class="w-full aspect-square rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 flex items-center justify-center">
                        <img :src="photoPreview" alt="Foto Profil Lengkap" class="w-full h-full object-cover">
                    </div>

                    <div class="text-center pt-1">
                        <a :href="photoPreview" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 font-bold hover:underline inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Buka Ukuran Asli di Tab Baru</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
