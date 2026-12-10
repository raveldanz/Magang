<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.applications.index') }}" 
                   class="inline-flex items-center justify-center w-11 h-11 sm:w-auto sm:h-auto min-h-[44px] sm:min-h-0 p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs"
                   title="Kembali ke Daftar Pengajuan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h2 class="font-black text-xl sm:text-2xl text-gray-900 tracking-tight flex items-center gap-2">
                        <span>Verifikasi Pengajuan: {{ $application->user->name }}</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Tinjau profil pemohon, verifikasi kelengkapan berkas, dan tetapkan status seleksi
                    </p>
                </div>
            </div>

            <!-- Current Status Badge in Header -->
            <div class="flex items-center gap-2">
                <x-chat-button :user="$application->user" label="Chat Pelamar" class="min-h-[44px] sm:min-h-0" />
                <x-status-badge :status="$application->status" />
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Notifications -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl shadow-xs flex items-center justify-between text-emerald-900 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-xs flex items-center justify-between text-rose-900 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-xs text-rose-900 text-sm font-medium space-y-1">
                    <div class="font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>Terdapat kesalahan validasi pada formulir:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-700 pl-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($application->group_id && $application->group)
                <!-- Panel Terintegrasi Kelompok Magang -->
                <div class="bg-gradient-to-r from-indigo-50/90 via-blue-50/50 to-white rounded-2xl border border-indigo-200 p-5 sm:p-6 shadow-2xs space-y-3.5"
                     x-data="{ showGroupModal: @js(old('_letter_form') === 'group' && ($errors->has('letter_sequence') || $errors->has('letter_date'))), groupAction: 'accepted', groupMentorId: '', groupRejectNote: '' }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-indigo-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full bg-indigo-600 text-white font-black text-[10px] uppercase tracking-wider">Pengajuan Kelompok</span>
                                    <span class="text-xs font-mono font-bold text-indigo-700 bg-indigo-100/70 px-2 py-0.5 rounded-md">Kode: {{ $application->group->code }}</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 mt-0.5">{{ $application->group->name }}</h3>
                            </div>
                        </div>
                        @php
                            $groupPendingOrWaitingCount = $application->group->applications->filter(fn ($m) => in_array($m->statusValue(), ['pending', 'waiting_approval'], true))->count();
                            $groupRejectedCount = $application->group->applications->filter(fn ($m) => $m->statusValue() === 'rejected')->count();
                            $canApproveGroup = \App\Support\ApplicationApprovalPolicy::canApproveSelection(auth()->user(), $application->group->applications);
                        @endphp
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($groupPendingOrWaitingCount > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold">
                                    {{ $groupPendingOrWaitingCount }} Anggota Menunggu Keputusan
                                </span>
                            @endif
                            @if($groupRejectedCount > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 border border-rose-200 text-[11px] font-bold">
                                    {{ $groupRejectedCount }} Anggota Perlu Perbaikan Berkas
                                </span>
                            @endif
                            @if(in_array($application->group->status, ['pending', 'waiting_approval']) || $groupPendingOrWaitingCount > 0)
                                <button type="button" 
                                        @click="showGroupModal = true"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-xs hover:shadow transition active:scale-95 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                    <span>Proses Pengajuan Tim</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Modal Proses Pengajuan Tim -->
                    @if(in_array(auth()->user()->role, ['admin', 'super_admin', 'supervisor'], true))
                        <!-- Berkas seluruh anggota digabung jadi satu PDF (dibuat di peramban, resources/js/group-documents.js) -->
                        <div class="px-4 py-3 space-y-2">
                            <p class="text-sm font-semibold text-slate-700">Periksa berkas seluruh anggota sekaligus (satu PDF):</p>
                            <div class="flex flex-col sm:flex-row flex-wrap gap-2">
                                <div>
                                    <a href="{{ route('admin.groups.documents', [$application->group_id, 'cv']) }}" data-group-bundle
                                       class="w-full sm:w-auto min-h-[48px] sm:min-h-[40px] inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-base sm:text-sm font-bold rounded-xl transition shadow-xs">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh CV seluruh anggota (PDF)</span>
                                    </a>
                                </div>
                                <div>
                                    <a href="{{ route('admin.groups.documents', [$application->group_id, 'identitas']) }}" data-group-bundle
                                       class="w-full sm:w-auto min-h-[48px] sm:min-h-[40px] inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-indigo-50 border-2 border-indigo-600 text-indigo-800 text-base sm:text-sm font-bold rounded-xl transition">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh kartu identitas seluruh anggota (PDF)</span>
                                    </a>
                                </div>
                                @php
                                    $transcriptEnabled = $application->group?->applications
                                        ->contains(fn ($member) => (new \App\Support\ParticipantDocumentPolicy($member->user?->studentProfile?->isSchoolStudent() ?? false))->enabled('transkrip'));
                                @endphp
                                @if($transcriptEnabled)
                                    <div>
                                        <a href="{{ route('admin.groups.documents', [$application->group_id, 'transkrip']) }}" data-group-bundle
                                           class="w-full sm:w-auto min-h-[48px] sm:min-h-[40px] inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-indigo-50 border-2 border-indigo-600 text-indigo-800 text-base sm:text-sm font-bold rounded-xl transition">
                                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span>Unduh transkrip seluruh anggota (PDF)</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div x-show="showGroupModal" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @keydown.escape.window="showGroupModal = false"
                         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4" 
                         x-cloak style="display: none;">
                        <div x-show="showGroupModal"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                             @click.outside="showGroupModal = false" 
                             class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg p-6 sm:p-7 space-y-4 text-left">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-black text-slate-900">Proses Pengajuan Tim</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Tindakan ini berlaku untuk seluruh {{ $application->group->applications->count() }} anggota tim <strong>{{ $application->group->name }}</strong>.
                                    </p>
                                </div>
                                <button type="button" @click="showGroupModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <form method="POST" action="{{ route('admin.groups.update_status', $application->group->id) }}" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="_letter_form" value="group">

                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" 
                                            @click="groupAction = 'accepted'"
                                            class="p-3 rounded-xl border text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                                            :class="groupAction === 'accepted' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 ring-2 ring-emerald-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $canApproveGroup ? 'Terima Kelompok' : 'Setujui dan Ajukan ke Atasan' }}</span>
                                    </button>
                                    <button type="button" 
                                            @click="groupAction = 'rejected'"
                                            class="p-3 rounded-xl border text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                                            :class="groupAction === 'rejected' ? 'bg-rose-50 border-rose-500 text-rose-700 ring-2 ring-rose-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Tolak Kelompok</span>
                                    </button>
                                </div>
                                @if(!$canApproveGroup)
                                    <p class="text-[11px] text-slate-500">Persetujuan tim ini akan diteruskan ke Atasan (Tim Kerja Umum dan Kepegawaian) untuk pengesahan akhir.</p>
                                @endif

                                <input type="hidden" name="status" :value="groupAction">

                                @php $letterAllocator = app(\App\Services\Documents\LetterNumberAllocator::class); @endphp
                                @if ($letterAllocator->usesDispusipFormat($application->group->unit?->agency_profile_id))
                                    <div x-show="groupAction === 'accepted'">
                                        <x-dispusip-letter-fields id="group-letter"
                                            :issued="$letterAllocator->preparedDispusipLetter($application->group)" />
                                    </div>
                                @endif

                                <div x-show="groupAction === 'accepted'" class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700">
                                        Tetapkan Pembimbing atau Mentor Bersama:
                                    </label>
                                    <select name="mentor_id" class="w-full h-10 text-xs border-slate-300 rounded-xl focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Tetapkan Nanti atau Tetap Saat Ini --</option>
                                        @if(isset($pembimbings))
                                            @foreach($pembimbings as $pmb)
                                                <option value="{{ $pmb->id }}">{{ $pmb->name }} ({{ $pmb->email }}) - {{ $pmb->unit->name ?? 'Bidang Kerja' }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="text-[11px] text-slate-500">Mentor yang dipilih akan otomatis ditetapkan ke seluruh anggota tim ini.</p>
                                </div>

                                <div x-show="groupAction === 'rejected'" class="space-y-2">
                                    <label class="block text-xs font-bold text-rose-800">
                                        Alasan Penolakan Kelompok:
                                    </label>
                                    <textarea name="rejection_note" x-model="groupRejectNote" rows="3" class="w-full text-xs rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500" placeholder="Tuliskan alasan penolakan kelompok..."></textarea>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                                    <button type="button" @click="showGroupModal = false" class="px-4 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                                    <button type="submit" 
                                            class="px-5 py-2 text-white text-xs font-bold rounded-xl transition cursor-pointer"
                                            :class="groupAction === 'accepted' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700'"
                                            :disabled="groupAction === 'rejected' && !groupRejectNote.trim()">
                                        Simpan Keputusan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Daftar Anggota Tim -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-700 font-bold">
                            <span>Anggota Tim Terdaftar ({{ $application->group->applications->count() }} Peserta Magang):</span>
                            @if($application->group->proposal_letter_path)
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('documents.group.proposal', $application->group->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-2xs transition active:scale-95 shrink-0 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <span>Lihat Surat Pengantar</span>
                                    </a>
                                    <a href="{{ route('documents.group.proposal.download', $application->group->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-indigo-200 hover:bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold shadow-2xs transition active:scale-95 shrink-0 cursor-pointer" title="Unduh Surat Pengantar Kelompok">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                            @foreach($application->group->applications as $grpMember)
                                <a href="{{ route('admin.applications.show', $grpMember->id) }}"
                                   class="p-3 rounded-xl border transition flex items-center justify-between {{ $grpMember->id === $application->id ? 'bg-indigo-100/80 border-indigo-300 font-bold text-indigo-950 ring-2 ring-indigo-400/30' : 'bg-white border-slate-200 hover:border-indigo-300 text-slate-800' }}">
                                    <div class="min-w-0 pr-2">
                                        <div class="text-xs [overflow-wrap:anywhere] font-bold text-slate-900">{{ $grpMember->user?->name }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">NIM/NIS: {{ $grpMember->user?->studentProfile?->nim ?? '-' }}</div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $grpMember->role_in_group === 'leader' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $grpMember->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }}
                                        </span>
                                        <div class="mt-0.5">
                                            <span class="text-[10px] font-bold {{ $grpMember->statusValue() === 'active' ? 'text-blue-600' : ($grpMember->statusValue() === 'accepted' ? 'text-emerald-600' : ($grpMember->statusValue() === 'rejected' ? 'text-rose-600' : ($grpMember->statusValue() === 'completed' ? 'text-indigo-600' : 'text-amber-600'))) }}">
                                                {{ ucfirst($grpMember->statusValue()) }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- 1. Data Profil dan Pengajuan Mahasiswa --}}
            <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Informasi Pemohon Magang</h3>
                        <p class="text-xs text-slate-500">Data identitas peserta magang, kampus asal, dan posisi unit magang yang diajukan</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100 space-y-1">
                        <span class="text-slate-600 font-semibold uppercase text-xs tracking-wider block">Peserta Magang</span>
                        <div class="font-bold text-slate-900 text-sm">{{ $application->user->name }}</div>
                        <div class="text-slate-600 font-mono">NIM/NIS: {{ $application->user->studentProfile->nim ?? '-' }}</div>
                        <div class="text-slate-600">Telp: {{ $application->user->studentProfile->phone ?? '-' }}</div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100 space-y-1">
                        <span class="text-slate-600 font-semibold uppercase text-xs tracking-wider block">Asal Kampus/Sekolah</span>
                        <div class="font-bold text-slate-900 text-sm">{{ $application->user->studentProfile->universitas ?? $application->user->university ?? '-' }}</div>
                        <div class="text-slate-600">{{ $application->user->studentProfile->faculty ?? $application->user->studentProfile->fakultas ?? '-' }}</div>
                        <div class="font-medium text-blue-700">{{ $application->user->studentProfile->major ?? $application->user->studentProfile->jurusan ?? '-' }}</div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50/50 border border-blue-100 space-y-1 md:col-span-2 lg:col-span-1">
                        <span class="text-blue-700 font-semibold uppercase text-xs tracking-wider block">Tujuan Magang</span>
                        <div class="font-bold text-slate-900 text-sm">{{ $application->unit->name ?? '-' }}</div>
                        <div class="text-slate-600 mt-1 font-mono text-xs">
                            {{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Dokumen Persyaratan Berkas -->
            <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Dokumen Persyaratan</h3>
                        <p class="text-xs text-slate-600">Berkas administrasi yang diunggah peserta magang untuk diverifikasi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @forelse ($application->documents as $doc)
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50/80 border border-slate-100 hover:border-blue-200 transition">
                            <div class="flex items-center gap-3 min-w-0 lg:mr-3">
                                <div class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 flex items-center justify-center shrink-0 font-bold text-xs">
                                    PDF
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-xs text-slate-800 [overflow-wrap:anywhere]">{{ $doc->document_type }}</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Format dokumen terverifikasi</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 lg:shrink-0 [&>a]:flex-1 [&>a]:justify-center lg:[&>a]:flex-none">
                                <a href="{{ route('documents.application', $doc->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 min-h-[44px] px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-2xs transition active:scale-95 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Lihat PDF</span>
                                </a>
                                <a href="{{ route('documents.application.download', $doc->id) }}"
                                   class="inline-flex items-center gap-1.5 min-h-[44px] px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold shadow-2xs transition active:scale-95 cursor-pointer"
                                   title="Unduh berkas">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Unduh</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 p-6 text-center text-xs text-slate-400">
                            Tidak ada dokumen yang diunggah untuk pengajuan ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- 3. Laporan Akhir Mahasiswa (Jika Ada) --}}
            @if ($application->placement && $application->placement->finalreport)
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/80 shadow-xs">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Laporan Akhir Peserta Magang</h3>
                                <p class="text-xs text-slate-500">Naskah laporan akhir sebagai syarat kelulusan magang</p>
                            </div>
                        </div>

                        <a href="{{ route('final_reports.show', $application->placement->finalreport->id) }}" target="_blank"
                            class="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Naskah Laporan</span>
                        </a>
                    </div>
                    <div class="text-xs text-slate-600 flex items-center gap-2">
                        <span class="text-slate-400">Status Validasi Laporan:</span>
                        <x-status-badge type="review" :status="$application->placement->finalreport->status" />
                    </div>
                </div>
            @endif

            {{-- 3b. Kartu alur tanpa Pembimbing Kampus/Sekolah --}}
            @php
                $advisorWaiver = app(\App\Services\AdvisorWaiver::class);
                $showWaiverCard = $application->placement
                    && $advisorWaiver->canAct(auth()->user(), $application->placement)
                    && $advisorWaiver->eligible($application->placement, now());
            @endphp
            @if ($showWaiverCard)
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-amber-200 shadow-xs space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 block">Alur tanpa Pembimbing Kampus/Sekolah</span>
                        <h3 class="text-base font-black text-gray-900 mt-0.5">Nilai Pembimbing Kampus/Sekolah belum masuk</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">Tenggat penilaian Pembimbing Kampus/Sekolah sudah lewat. Peserta dapat dinilai dari nilai Mentor Lapangan saja. Tindakan ini tercatat di audit dan tidak dapat dibatalkan.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.placements.advisor_waiver', $application->placement->id) }}" class="space-y-3"
                        onsubmit="return confirm('Nilai peserta ini tanpa Pembimbing Kampus/Sekolah?');">
                        @csrf
                        <label for="advisor-waiver-reason" class="block text-xs font-semibold text-slate-700">Alasan (10 sampai 500 huruf)</label>
                        <textarea id="advisor-waiver-reason" name="reason" rows="3" required minlength="10" maxlength="500"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">{{ old('reason') }}</textarea>
                        <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] w-full sm:w-auto px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-sm font-bold shadow-xs transition">
                            Nilai tanpa Pembimbing Kampus/Sekolah
                        </button>
                    </form>
                </div>
            @endif

            <!-- 4. Evaluasi Akhir dan Transkrip Nilai -->
            @if ($application->placement && $application->placement->evaluation)
                @php $eval = $application->placement->evaluation; @endphp
                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-indigo-200 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-indigo-100 pb-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 block">Evaluasi dan Transkrip Kelulusan Magang</span>
                            <h3 class="text-base font-black text-gray-900 mt-0.5">Rekapitulasi Penilaian Akhir Peserta Magang</h3>
                        </div>
                        <a href="{{ route('admin.certificates.show', $application->placement->id) }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Pratinjau E-Sertifikat{{ filter_var(\App\Support\Setting::get('dokumen.sertifikat.tampil_transkrip'), FILTER_VALIDATE_BOOLEAN) ? ' dan Transkrip' : '' }}</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Nilai Disiplin</div>
                            <div class="text-lg font-black text-slate-800 mt-1">{{ number_format($eval->nilai_disiplin ?? 0, 1) }}</div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Nilai Kinerja</div>
                            <div class="text-lg font-black text-slate-800 mt-1">{{ number_format($eval->nilai_kinerja ?? 0, 1) }}</div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Nilai Laporan</div>
                            <div class="text-lg font-black text-slate-800 mt-1">{{ number_format($eval->nilai_laporan ?? 0, 1) }}</div>
                        </div>
                        <div class="p-3.5 bg-indigo-50 rounded-xl border border-indigo-100 text-center">
                            <div class="text-[11px] font-bold text-indigo-700 uppercase">Nilai Akhir (Predikat)</div>
                            <div class="text-lg font-black text-indigo-900 mt-1">
                                {{ number_format((float) $eval->nilai_akhir, 1) }}
                                <span class="text-xs font-bold text-indigo-600 font-mono">({{ $eval->grade_calculated }})</span>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($application->placement && in_array($application->statusValue(), ['accepted', 'active'], true) && ($logbookBlocker = $application->completionLogbookBlocker()))
                <div class="bg-rose-50/80 p-5 sm:p-6 rounded-2xl border border-rose-200/90 flex items-start gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-rose-900">Syarat Logbook Belum Terpenuhi</h4>
                        <p class="text-xs text-rose-800/90 mt-1 leading-relaxed">
                            {{ $logbookBlocker }}
                        </p>
                    </div>
                </div>
            @elseif($application->placement && in_array($application->statusValue(), ['accepted', 'active'], true) && (!$application->completionReportRequired() || $application->has_approved_report))
                <div class="bg-amber-50/80 p-5 sm:p-6 rounded-2xl border border-amber-200/90 flex items-start gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-amber-900">Menunggu Input Nilai Evaluasi Magang</h4>
                        <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                            Penilaian dari Mentor Lapangan atau Pembimbing belum lengkap. Pilihan untuk menyelesaikan magang tersedia setelah semua syarat terpenuhi.
                        </p>
                    </div>
                </div>
            @endif

            <!-- 5. Form Aksi Verifikasi dan Seleksi (Modern Alpine.js Segmented Selector) -->
            @php
                $currentStatus = $application->status instanceof \BackedEnum ? $application->status->value : (string)$application->status;
                $currentStatusVal = $currentStatus;
            @endphp
            <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/80 shadow-xs"
                 x-data="{ 
                     status: @js(old('status', $currentStatusVal)),
                     syncGroup: {{ old('sync_group', in_array($currentStatusVal, ['rejected', 'resigned'], true) ? '0' : '1') == '1' ? 'true' : 'false' }}
                 }"
                 x-init="$watch('status', val => {
                     if (val === 'rejected' || val === 'resigned') {
                         syncGroup = false;
                     } else {
                         syncGroup = true;
                     }
                     const sel = document.getElementById('status-select');
                     if (sel) {
                         sel.value = val;
                         sel.dispatchEvent(new Event('change'));
                     }
                 })">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 mb-6 gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Aksi Verifikasi dan Seleksi</h3>
                            <p class="text-xs text-slate-500">Tentukan status seleksi berkas peserta magang dan plotting mentor lapangan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-slate-500 self-start sm:self-auto">
                        <span>Status saat ini</span>
                        <x-status-badge :status="$application->status" />
                    </div>
                </div>

                <form action="{{ route('admin.applications.updateStatus', $application->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @php
                        $userAuth = auth()->user();
                        $isSupervisorOrSuperAdmin = ($userAuth && \App\Support\ApplicationApprovalPolicy::canApprove($userAuth, $application)
                            && (!$application->group || $canApproveGroup));
                        $canComplete = $application->can_complete;
                        $isAlreadyRejected = ($currentStatusVal === 'rejected');
                        
                        // Menentukan fase siklus: Tahap seleksi awal (belum diterima) vs Tahap magang aktif
                        $isInitialStage = in_array($currentStatusVal, ['pending', 'waiting_approval', 'rejected'], true);
                        
                        // Kunci status ACCEPTED bagi staf biasa pada tahap seleksi awal (pending maupun waiting_approval)
                        $isWaitingApproval = ($currentStatusVal === 'waiting_approval');
                        $isAcceptLockedForStaff = ($isInitialStage && ! $isSupervisorOrSuperAdmin);
                    @endphp

                    <!-- Form Status Pipeline (Synchronized with visual cards) -->
                    <select id="status-select" name="status" x-model="status" class="hidden" aria-hidden="true">
                        <option value="pending" {{ $currentStatus == 'pending' ? 'selected' : '' }}>{{ \App\Enums\ApplicationStatus::PENDING->label() }}</option>
                        <option value="waiting_approval" {{ $currentStatus == 'waiting_approval' ? 'selected' : '' }}>{{ \App\Enums\ApplicationStatus::WAITING_APPROVAL->label() }}</option>
                        <option value="accepted" {{ $currentStatus == 'accepted' ? 'selected' : '' }} {{ $isAcceptLockedForStaff ? 'disabled' : '' }}>{{ \App\Enums\ApplicationStatus::ACCEPTED->label() }}</option>
                        <option value="active" {{ $currentStatus == 'active' ? 'selected' : '' }}>{{ \App\Enums\ApplicationStatus::ACTIVE->label() }}</option>
                        <option value="completed" {{ $currentStatus == 'completed' ? 'selected' : '' }} {{ !$canComplete && $currentStatus != 'completed' ? 'disabled' : '' }}>{{ \App\Enums\ApplicationStatus::COMPLETED->label() }}</option>
                        <option value="rejected" {{ $currentStatus == 'rejected' ? 'selected' : '' }}>{{ \App\Enums\ApplicationStatus::REJECTED->label() }}</option>
                        <option value="resigned" {{ $currentStatus == 'resigned' ? 'selected' : '' }}>{{ \App\Enums\ApplicationStatus::RESIGNED->label() }}</option>
                    </select>

                    @if($isAlreadyRejected)
                        <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <h4 class="text-xs font-bold text-rose-900 uppercase tracking-wider">Status Pengajuan Final (Ditolak)</h4>
                                <p class="text-xs text-rose-800 mt-0.5 leading-relaxed">
                                    Pengajuan magang ini telah ditolak dengan catatan: <em>"{{ $application->rejection_note }}"</em>. Status seleksi tidak dapat diubah kembali.
                                </p>
                            </div>
                        </div>
                    @endif

                    @if($application->group_id && $application->group)
                        <div class="mb-5 p-4 rounded-2xl border shadow-2xs transition-colors"
                             :class="status === 'rejected' ? (syncGroup ? 'bg-rose-50/90 border-rose-300' : 'bg-amber-50/80 border-amber-200') : 'bg-indigo-50/80 border-indigo-200'">
                            <div class="flex items-start gap-3">
                                <input type="hidden" name="sync_group" value="0">
                                <input type="checkbox" id="sync_group" name="sync_group" value="1" x-model="syncGroup"
                                       class="w-4 h-4 mt-0.5 rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                <div class="flex-1 space-y-1">
                                    <label for="sync_group" class="text-xs font-bold text-slate-900 cursor-pointer select-none block">
                                        Terapkan keputusan ini ke seluruh anggota kelompok
                                    </label>
                                    <p class="text-[11px] text-slate-600" x-show="status !== 'rejected'">
                                        Centang untuk memproses seluruh anggota kelompok secara bersamaan.
                                    </p>
                                    <p class="text-[11px]" x-show="status === 'rejected'" :class="syncGroup ? 'text-rose-800 font-semibold' : 'text-amber-900'"
                                       x-text="syncGroup ? 'Perhatian: Seluruh anggota dalam kelompok ini akan ditolak.' : 'Hanya berkas peserta magang ini yang ditolak; anggota tim lain tetap berjalan.'">
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Interactive Status Selection Cards (Context-Aware Pipeline) -->
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                            Pilih Status Keputusan Pengajuan
                        </label>

                        @if($isInitialStage)
                            {{-- FASE 1: SELEKSI AWAL (Hanya Tampilkan PENDING, WAITING_APPROVAL, ACCEPTED, REJECTED) --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                
                                <!-- 1. PENDING -->
                                <button type="button" 
                                        @if(!$isAlreadyRejected) @click="status = 'pending'" @endif
                                        {{ $isAlreadyRejected ? 'disabled title="Pengajuan telah ditolak"' : '' }}
                                        :class="status === 'pending' ? 'border-amber-400 bg-amber-50/70 ring-2 ring-amber-400/20 shadow-xs' : '{{ $isAlreadyRejected ? 'opacity-50 bg-slate-50 border-slate-200 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-amber-200 hover:bg-amber-50/20 cursor-pointer' }}'"
                                        class="p-3.5 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                        <span :class="status === 'pending' ? 'opacity-100 text-amber-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::PENDING->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::PENDING->description() }}</div>
                                    </div>
                                </button>

                                <!-- 2. WAITING_APPROVAL (Ajukan ACC ke Atasan) -->
                                <button type="button" 
                                        @if(!$isAlreadyRejected) @click="status = 'waiting_approval'" @endif
                                        {{ $isAlreadyRejected ? 'disabled title="Pengajuan telah ditolak"' : '' }}
                                        :class="status === 'waiting_approval' ? 'border-purple-500 bg-purple-50/70 ring-2 ring-purple-500/20 shadow-xs' : '{{ $isAlreadyRejected ? 'opacity-50 bg-slate-50 border-slate-200 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-purple-200 hover:bg-purple-50/20 cursor-pointer' }}'"
                                        class="p-3.5 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500 inline-block shrink-0" style="background-color: #a855f7;"></span>
                                        <span :class="status === 'waiting_approval' ? 'opacity-100 text-purple-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::WAITING_APPROVAL->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::WAITING_APPROVAL->description() }}</div>
                                    </div>
                                </button>

                                <!-- 3. ACCEPTED (Hanya bisa aktif setelah di-ACC oleh Atasan) -->
                                @php
                                    $acceptButtonDisabled = $isAlreadyRejected || $isAcceptLockedForStaff;
                                    $acceptButtonTooltip = $isAlreadyRejected 
                                        ? 'Pengajuan telah ditolak' 
                                        : ($isAcceptLockedForStaff 
                                            ? 'Persetujuan akhir (ACC) hanya dapat disahkan oleh Atasan atau Super Admin.' 
                                            : '');
                                @endphp
                                <button type="button" 
                                        @if(!$acceptButtonDisabled) @click="status = 'accepted'" @endif
                                        @if($acceptButtonDisabled) disabled title="{{ $acceptButtonTooltip }}" @endif
                                        :class="status === 'accepted' ? 'border-indigo-500 bg-indigo-50/70 ring-2 ring-indigo-500/20 shadow-xs' : '{{ $acceptButtonDisabled ? 'opacity-50 bg-slate-50 border-slate-200 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-indigo-200 hover:bg-indigo-50/20 cursor-pointer' }}'"
                                        class="p-3.5 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                        <span :class="status === 'accepted' ? 'opacity-100 text-indigo-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight flex items-center gap-1.5">
                                            <span>{{ \App\Enums\ApplicationStatus::ACCEPTED->label() }}</span>
                                            @if($isAcceptLockedForStaff)
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200">Kunci ACC</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                            @if($isAcceptLockedForStaff)
                                                {{ $currentStatusVal === 'waiting_approval' ? 'Menunggu ACC Atasan Tim Kerja Umum' : 'Persetujuan akhir disahkan oleh Atasan' }}
                                            @else
                                                {{ \App\Enums\ApplicationStatus::ACCEPTED->description() }}
                                            @endif
                                        </div>
                                    </div>
                                </button>

                                <!-- 4. REJECTED -->
                                <button type="button" 
                                        @if(!$isAlreadyRejected) @click="status = 'rejected'" @endif
                                        {{ $isAlreadyRejected ? 'disabled title="Pengajuan telah ditolak"' : '' }}
                                        :class="status === 'rejected' ? 'border-rose-500 bg-rose-50/70 ring-2 ring-rose-500/20 shadow-xs' : '{{ $isAlreadyRejected ? 'opacity-50 bg-slate-50 border-slate-200 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-rose-200 hover:bg-rose-50/20 cursor-pointer' }}'"
                                        class="p-3.5 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                        <span :class="status === 'rejected' ? 'opacity-100 text-rose-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::REJECTED->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::REJECTED->description() }}</div>
                                    </div>
                                </button>

                            </div>
                        @else
                            {{-- FASE 2: MASA MAGANG BERJALAN (Tampilkan ACCEPTED, ACTIVE, COMPLETED, RESIGNED, REJECTED) --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2.5">
                                
                                <!-- 1. ACCEPTED -->
                                <button type="button" 
                                        @click="status = 'accepted'"
                                        :class="status === 'accepted' ? 'border-indigo-500 bg-indigo-50/70 ring-2 ring-indigo-500/20 shadow-xs' : 'border-slate-200 bg-white hover:border-indigo-200 hover:bg-indigo-50/20 cursor-pointer'"
                                        class="p-3 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                        <span :class="status === 'accepted' ? 'opacity-100 text-indigo-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::ACCEPTED->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::ACCEPTED->description() }}</div>
                                    </div>
                                </button>

                                <!-- 2. ACTIVE -->
                                <button type="button" 
                                        @click="status = 'active'"
                                        :class="status === 'active' ? 'border-emerald-500 bg-emerald-50/70 ring-2 ring-emerald-500/20 shadow-xs' : 'border-slate-200 bg-white hover:border-emerald-200 hover:bg-emerald-50/20 cursor-pointer'"
                                        class="p-3 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                        <span :class="status === 'active' ? 'opacity-100 text-emerald-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::ACTIVE->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::ACTIVE->description() }}</div>
                                    </div>
                                </button>

                                <!-- 3. COMPLETED -->
                                @php
                                    $isCompleteDisabled = (!$canComplete && $currentStatusVal !== 'completed');
                                    $completedSubtitle = \App\Enums\ApplicationStatus::COMPLETED->description();
                                    if ($isCompleteDisabled) {
                                        $missingItems = [];
                                        if ($application->completionLogbookBlocker() !== null) {
                                            $missingItems[] = 'Logbook';
                                        }
                                        if ($application->completionReportRequired() && !$application->has_approved_report) {
                                            $missingItems[] = 'Laporan';
                                        }
                                        if (!$application->has_complete_evaluation) {
                                            $missingItems[] = 'Nilai';
                                        }

                                        if (!empty($missingItems)) {
                                            $completedSubtitle = implode(' dan ', $missingItems) . ' Belum Lengkap';
                                        } else {
                                            $completedSubtitle = 'Syarat Belum Terpenuhi';
                                        }
                                    }
                                @endphp
                                <button type="button" 
                                        @if(!$isCompleteDisabled) @click="status = 'completed'" @endif
                                        @if($isCompleteDisabled) disabled title="{{ $completedSubtitle }}" @endif
                                        :class="status === 'completed' ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-600/20 shadow-xs' : '{{ $isCompleteDisabled ? 'opacity-50 bg-slate-50 border-slate-200 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-blue-200 hover:bg-blue-50/20 cursor-pointer' }}'"
                                        class="p-3 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                        <span :class="status === 'completed' ? 'opacity-100 text-blue-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight flex items-center gap-1">
                                            <span>{{ \App\Enums\ApplicationStatus::COMPLETED->label() }}</span>
                                            @if($isCompleteDisabled)
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            @endif
                                        </div>
                                        <div class="text-[11px] {{ $isCompleteDisabled ? 'text-amber-600 font-semibold' : 'text-slate-500' }} mt-0.5 leading-snug">
                                            {{ $completedSubtitle }}
                                        </div>
                                    </div>
                                </button>

                                <!-- 4. RESIGNED -->
                                <button type="button" 
                                        @click="status = 'resigned'"
                                        :class="status === 'resigned' ? 'border-slate-600 bg-slate-100 ring-2 ring-slate-600/20 shadow-xs' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50 cursor-pointer'"
                                        class="p-3 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                                        <span :class="status === 'resigned' ? 'opacity-100 text-slate-700' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::RESIGNED->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::RESIGNED->description() }}</div>
                                    </div>
                                </button>

                                <!-- 5. REJECTED -->
                                <button type="button" 
                                        @click="status = 'rejected'"
                                        :class="status === 'rejected' ? 'border-rose-500 bg-rose-50/70 ring-2 ring-rose-500/20 shadow-xs' : 'border-slate-200 bg-white hover:border-rose-200 hover:bg-rose-50/20 cursor-pointer'"
                                        class="p-3 rounded-2xl border text-left transition-all duration-150 flex flex-col justify-between relative group">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                        <span :class="status === 'rejected' ? 'opacity-100 text-rose-600' : 'opacity-0'" class="transition-opacity">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 tracking-tight">{{ \App\Enums\ApplicationStatus::REJECTED->label() }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ \App\Enums\ApplicationStatus::REJECTED->description() }}</div>
                                    </div>
                                </button>

                            </div>
                        @endif
                    </div>

                    <!-- Container Khusus Jika Status = WAITING_APPROVAL / ACCEPTED / ACTIVE / COMPLETED -->
                    <div id="acceptance-box"
                         x-show="status === 'waiting_approval' || status === 'accepted' || status === 'active' || status === 'completed'" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="space-y-4 mb-5 p-5 rounded-2xl bg-emerald-50/50 border border-emerald-200/80 shadow-2xs">
                        <div id="penugasan-pembimbing" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-emerald-200/60 pb-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-emerald-950 text-xs sm:text-sm">Data Penempatan, Surat dan Penugasan Pembimbing</h4>
                                    <p class="text-[11px] text-emerald-700 mt-0.5">Penugasan Pembimbing (Susulan / Ganti), penetapan mentor dinas, pembimbing, dan surat balasan resmi.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Surat Pengantar dari Kampus untuk Pengecekan Cepat Admin -->
                        @php
                            $suratPengantar = $application->documents->first(function($doc) {
                                return stripos($doc->document_type, 'pengantar') !== false;
                            });
                        @endphp
                        @if ($suratPengantar)
                            <div class="p-3.5 bg-white rounded-xl border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-emerald-950 [overflow-wrap:anywhere]">Surat Pengantar Kampus/Sekolah: {{ $suratPengantar->document_type }}</div>
                                        <div class="text-[11px] text-slate-500">Tinjau permohonan resmi dari kampus/sekolah sebelum menetapkan balasan</div>
                                    </div>
                                </div>
                                <a href="{{ route('documents.application', $suratPengantar->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-2xs transition active:scale-95 shrink-0 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>Lihat Surat Pengantar</span>
                                </a>
                            </div>
                        @endif

                        @php
                            $selectedMentorId = old('mentor_id', optional($application->placement)->mentor_id ?? optional($application->placement)->pembimbing_id ?? '');
                            $selectedDosenId = old('academic_advisor_id', optional($application->placement)->academic_advisor_id ?? '');

                            // Filter mentor otomatis sesuai dengan bidang (unit_id) pengajuan mahasiswa
                            $filteredPembimbings = $pembimbings;
                            if ($application->unit_id) {
                                $matchingMentors = $pembimbings->filter(function ($m) use ($application) {
                                    return (int) $m->unit_id === (int) $application->unit_id;
                                });
                                if ($matchingMentors->isNotEmpty()) {
                                    $filteredPembimbings = $matchingMentors;
                                }
                            }

                            // Beberapa mentor bisa bernama sama persis; email ditempelkan agar pilihan tetap bisa dibedakan
                            // baik di daftar maupun setelah dipilih.
                            $duplicateMentorNames = $pembimbings->groupBy(fn ($m) => mb_strtolower(trim((string) $m->name)))
                                ->filter(fn ($group) => $group->count() > 1)->keys()->all();
                            $mentorLabel = fn ($m) => in_array(mb_strtolower(trim((string) $m->name)), $duplicateMentorNames, true)
                                ? $m->name.' ('.$m->email.')'
                                : $m->name;

                            $mentorItems = $filteredPembimbings->map(function ($m) use ($mentorLabel) {
                                $unitName = $m->unit?->name;
                                return [
                                    'id' => $m->id,
                                    'name' => $mentorLabel($m),
                                    'acronym' => 'Mentor',
                                    'meta' => ($unitName ? $unitName . ' • ' : '') . $m->email . ($m->phone ? ' • ' . $m->phone : ''),
                                ];
                            })->values()->all();

                            $dosenItems = $dosens->map(function ($d) {
                                $univName = $d->universityRelation?->name ?? (is_string($d->university) ? $d->university : '');
                                return [
                                    'id' => $d->id,
                                    'name' => $d->name,
                                    'acronym' => 'Pembimbing',
                                    'meta' => $d->email . ($univName ? ' • ' . $univName : ''),
                                ];
                            })->values()->all();
                        @endphp

                        @php
                            $currPlacement = $application->placement;
                            $currMentor = $currPlacement?->mentor ?? $currPlacement?->pembimbing;
                            $currAdvisor = $currPlacement?->academicAdvisor;
                        @endphp

                        @if ($currPlacement && in_array($currentStatusVal, ['accepted', 'active', 'completed'], true))
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs mb-2">
                                <div class="p-3.5 rounded-xl border bg-white/95 {{ $currMentor ? 'border-emerald-200 shadow-2xs' : 'border-amber-200 bg-amber-50/40' }}">
                                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Mentor Dinas Saat Ini</div>
                                    <div class="font-bold text-slate-900 text-xs mt-1 flex items-center justify-between">
                                        <span>{{ $currMentor?->name ?? 'Belum Ditugaskan' }}</span>
                                        @if($currMentor)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 text-emerald-800">Aktif</span> {{-- status-guard:ignore --}}
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-100 text-amber-800">Menunggu</span> {{-- status-guard:ignore --}}
                                        @endif
                                    </div>
                                    @unless ($currMentor)
                                        <div class="text-[11px] text-amber-700 mt-1">Logbook aktivitas sementara divalidasi langsung oleh Admin Bidang.</div>
                                    @endunless
                                </div>
                                <div class="p-3.5 rounded-xl border bg-white/95 {{ $currAdvisor ? 'border-emerald-200 shadow-2xs' : 'border-amber-200 bg-amber-50/40' }}">
                                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pembimbing Kampus/Sekolah Saat Ini</div>
                                    <div class="font-bold text-slate-900 text-xs mt-1 flex items-center justify-between">
                                        <span>{{ $currAdvisor?->name ?? 'Belum Ditugaskan' }}</span>
                                        @if($currAdvisor)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 text-emerald-800">Aktif</span> {{-- status-guard:ignore --}}
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-100 text-amber-800">Menunggu SK</span>
                                        @endif
                                    </div>
                                    @unless ($currAdvisor)
                                        <div class="text-[11px] text-amber-700 mt-1">Menunggu penetapan penugasan pembimbing dari perguruan tinggi.</div>
                                    @endunless
                                </div>
                            </div>
                        @endif

                        <!-- Dropdown Pembimbing Lapangan (Searchable Combobox) -->
                        <div>
                            <x-searchable-select
                                name="mentor_id"
                                :items="$mentorItems"
                                :selected="$selectedMentorId"
                                label="Penugasan Pembimbing Lapangan (Mentor Bidang)"
                                placeholder="-- Cari atau Pilih Mentor Lapangan (Ketik nama / email) --"
                            />
                            <p class="text-[11px] text-slate-500 mt-1 font-medium">Hanya menampilkan akun mentor resmi pada {{ $application->unit->name ?? 'bidang terkait' }}.</p>
                        </div>

                        {{-- Dropdown Dosen Pembimbing (Searchable Combobox) --}}
                        @if (\App\Support\EvaluationPolicy::dplEnabled())
                        <div>
                            <x-searchable-select
                                name="academic_advisor_id"
                                :items="$dosenItems"
                                :selected="$selectedDosenId"
                                label="Plotting Pembimbing Kampus/Sekolah"
                                placeholder="-- Cari atau Pilih Pembimbing (Ketik nama / email / kampus) --"
                            />
                            <p class="text-[11px] text-slate-500 mt-1 font-medium">Pembimbing resmi dari kampus/sekolah peserta magang yang bersangkutan.</p>
                        </div>
                        @endif

                        @php $letterAllocator = app(\App\Services\Documents\LetterNumberAllocator::class); @endphp
                        @if ($letterAllocator->usesDispusipFormat($application->unit?->agency_profile_id))
                            <x-dispusip-letter-fields id="application-letter"
                                :issued="$letterAllocator->preparedDispusipLetter($application)" />
                        @else
                        <!-- Grid Nomor Surat dan Tanggal Surat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Surat Balasan Dinas</label>
                                <input type="text" name="letter_number" value="{{ old('letter_number', $application->letter_number) }}" 
                                    placeholder="Contoh: 500.12.1/045/436.7.14/2026"
                                    class="w-full text-xs border-slate-200 rounded-xl shadow-2xs focus:ring-emerald-500 focus:border-emerald-500 bg-white py-2.5">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Surat Balasan</label>
                                <input type="date" name="letter_date" value="{{ old('letter_date', $application->letter_date ? \Carbon\Carbon::parse($application->letter_date)->format('Y-m-d') : date('Y-m-d')) }}" 
                                    class="w-full text-xs border-slate-200 rounded-xl shadow-2xs focus:ring-emerald-500 focus:border-emerald-500 bg-white py-2.5">
                            </div>
                        </div>

                        @endif

                        <!-- Grid Tanggal Pelaksanaan Magang -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Mulai Magang</label>
                                <input type="date" name="start_date" value="{{ old('start_date', optional($application->placement)->start_date ? \Carbon\Carbon::parse($application->placement->start_date)->format('Y-m-d') : ($application->start_date ? \Carbon\Carbon::parse($application->start_date)->format('Y-m-d') : '')) }}" 
                                    class="w-full text-xs border-slate-200 rounded-xl shadow-2xs focus:ring-emerald-500 focus:border-emerald-500 bg-white py-2.5">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Selesai Magang</label>
                                <input type="date" name="end_date" value="{{ old('end_date', optional($application->placement)->end_date ? \Carbon\Carbon::parse($application->placement->end_date)->format('Y-m-d') : ($application->end_date ? \Carbon\Carbon::parse($application->end_date)->format('Y-m-d') : '')) }}" 
                                    class="w-full text-xs border-slate-200 rounded-xl shadow-2xs focus:ring-emerald-500 focus:border-emerald-500 bg-white py-2.5">
                            </div>
                        </div>
                    </div>

                    <!-- Field Alasan Penolakan (Tampil KHUSUS kalau REJECTED) -->
                    <div id="rejection-box"
                         x-show="status === 'rejected'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mb-5 p-4 rounded-2xl bg-rose-50/70 border border-rose-200 shadow-2xs">
                        <label class="block text-xs font-bold text-rose-800 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span>Alasan Penolakan Pengajuan <span class="text-rose-600 text-xs font-bold">* (Wajib Diisi)</span></span>
                        </label>
                        <textarea name="rejection_note" rows="3" 
                            :required="status === 'rejected'"
                            placeholder="Tuliskan alasan pengajuan ditolak secara jelas (minimal 5 karakter) agar dapat dipahami oleh pihak peserta magang..."
                            class="w-full text-xs border-rose-200 rounded-xl focus:ring-rose-500 focus:border-rose-500 bg-white">{{ old('rejection_note', $application->rejection_note) }}</textarea>
                        @error('rejection_note')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-3">
                        @if(!$isAlreadyRejected)
                            <button type="submit" 
                                    class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Simpan Keputusan dan Penugasan</span>
                            </button>
                        @else
                            <button type="button" disabled
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-200 text-slate-500 text-xs font-bold rounded-xl shadow-none cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>Status Final (Tidak Dapat Diubah)</span>
                            </button>
                        @endif

                        @if (in_array($currentStatus, ['accepted', 'active', 'completed']))
                            <a href="{{ route('admin.applications.letter', $application->id) }}" target="_blank" 
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-95 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>Cetak Surat Balasan</span>
                            </a>
                        @endif

                        @if ($application->placement && ($currentStatus === 'completed' || $application->placement->evaluation))
                            <a href="{{ route('admin.certificates.show', $application->placement->id) }}" target="_blank" 
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-95 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                <span>E-Sertifikat{{ filter_var(\App\Support\Setting::get('dokumen.sertifikat.tampil_transkrip'), FILTER_VALIDATE_BOOLEAN) ? ' dan Transkrip' : '' }}</span>
                            </a>
                        @endif

                        <a href="{{ route('admin.applications.index') }}" 
                           class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('status-select');
            const acceptanceBox = document.getElementById('acceptance-box');
            const rejectionBox = document.getElementById('rejection-box');

            function toggleFields() {
                if (!statusSelect || !acceptanceBox || !rejectionBox) return;
                const val = statusSelect.value;
                if (val === 'rejected') {
                    rejectionBox.style.display = '';
                    acceptanceBox.style.display = 'none';
                } else if (['waiting_approval', 'accepted', 'active', 'completed'].includes(val)) {
                    acceptanceBox.style.display = '';
                    rejectionBox.style.display = 'none';
                } else {
                    rejectionBox.style.display = 'none';
                    acceptanceBox.style.display = 'none';
                }
            }

            window.toggleFields = toggleFields;

            if (statusSelect) {
                statusSelect.addEventListener('change', toggleFields);
            }
        });
    </script>
</x-app-layout>
