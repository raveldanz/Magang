<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ auth()->user()->unit_id && !auth()->user()->isSuperAdmin() ? route('admin.units.show', $unit->id) : route('admin.units.index') }}" class="p-2 bg-white hover:bg-gray-100 border border-gray-200 text-gray-700 rounded-xl transition shadow-sm" title="Kembali ke Ruang Kerja">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Edit Pengaturan {{ auth()->user()->unit_id && !auth()->user()->isSuperAdmin() ? 'Bidang' : 'Divisi / Unit Kerja' }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Ubah informasi lingkup tugas, kualifikasi, atau kuota penerimaan {{ auth()->user()->unit_id && !auth()->user()->isSuperAdmin() ? $unit->name : '' }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm">
                
                <form action="{{ route('admin.units.update', $unit->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ $returnTo ?? request('return_to') ?? old('return_to') }}">
                   
                    @method('PUT')

                    <!-- Instansi Induk -->
                    @if (Auth::user()->agency_profile_id === null && count($agencies) > 1)
                        <div>
                            <x-searchable-select
                                id="agency_profile_id"
                                name="agency_profile_id"
                                label="Instansi Induk"
                                placeholder="-- Cari atau Pilih Instansi Induk --"
                                :items="$agencies->map(fn($agency) => ['id' => $agency->id, 'name' => $agency->agency_name, 'acronym' => $agency->acronym, 'meta' => $agency->city])"
                                :selected="old('agency_profile_id', $unit->agency_profile_id)"
                                :required="true"
                            />
                            @error('agency_profile_id')
                                <span class="text-rose-600 text-xs font-medium block mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    @else
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Instansi Induk</span>
                            <p class="text-sm font-semibold text-gray-800 mt-1"> {{ $unit->agencyProfile->agency_name ?? '-' }}</p>
                        </div>
                    @endif

                    <!-- Nama Divisi / Bidang -->
                    <div>
                        <x-input-label for="name" value="Nama Bidang / Divisi / Unit Kerja" />
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', $unit->name) }}" 
                            class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                            required
                        >
                        @error('name')
                            <span class="text-rose-600 text-xs font-medium block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Kuota Penerimaan -->
                    <div>
                        <x-input-label for="quota" value="Kapasitas Kuota Peserta Magang" />
                        <input 
                            type="number" 
                            id="quota" 
                            name="quota" 
                            min="0" 
                            max="500"
                            value="{{ old('quota', $unit->quota) }}" 
                            class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                            required
                        >
                        <p class="text-xs text-gray-500 mt-1">Saat ini: <strong>{{ $unit->occupied_count }}</strong> peserta magang diterima/aktif menempati kuota ini.</p>
                        @error('quota')
                            <span class="text-rose-600 text-xs font-medium block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    @include('admin.units.admission-field', ['accepting' => $unit->accepting_applications])

                    <!-- Kepala / Koordinator Unit (verifikator logbook sementara) -->
                    <div>
                        <x-input-label for="head_user_id" value="Kepala / Koordinator Unit (Opsional)" />
                        <select id="head_user_id" name="head_user_id" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">-- Belum ditentukan --</option>
                            @foreach (($headCandidates ?? collect()) as $candidate)
                                <option value="{{ $candidate->id }}" @selected((int) old('head_user_id', $unit->head_user_id) === (int) $candidate->id)>{{ $candidate->name }} ({{ $candidate->email }})</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Kepala Unit dapat memvalidasi logbook peserta magang di unit ini selama mentor teknis belum ditunjuk.</p>
                        @error('head_user_id')
                            <span class="text-rose-600 text-xs font-medium block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Deskripsi & Kualifikasi Tugas -->
                    <div>
                        <x-input-label for="description" value="Deskripsi Tugas & Kualifikasi Divisi" />
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4" 
                            class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                        >{{ old('description', $unit->description) }}</textarea>
                        @error('description')
                            <span class="text-rose-600 text-xs font-medium block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                        <a href="{{ auth()->user()->unit_id && !auth()->user()->isSuperAdmin() ? route('admin.units.show', $unit->id) : route('admin.units.index') }}" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 w-full sm:w-auto px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 w-full sm:w-auto px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition cursor-pointer">
                            Perbarui Pengaturan Bidang
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
