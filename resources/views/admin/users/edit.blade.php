<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="w-11 h-11 sm:w-auto sm:h-auto p-2 rounded-xl bg-white border border-gray-200 text-gray-600 hover:text-gray-900 transition flex items-center justify-center shadow-xs" title="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-black text-xl text-gray-900 tracking-tight">
                    Edit Data Pengguna: {{ $user->name }}
                </h2>
                <p class="text-xs text-gray-500">Perbarui identitas, hak akses role, afiliasi instansi, dan status</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ selectedRole: @js(old('role', $user->role)) }">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 sm:p-8">

                @if ($errors->any())
                    <div role="alert" class="mb-4 p-3.5 rounded-xl border border-red-200 bg-red-50 text-xs text-red-800">
                        <p class="font-bold mb-1">Data belum dapat disimpan:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ $returnTo ?? request('return_to') ?? old('return_to') }}">
                   
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Nama Lengkap dan Gelar <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Email Resmi / Akun Login <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-mono">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Ganti Password (Opsional)
                            </label>
                            <input type="password" name="password" placeholder="Biarkan kosong jika tidak diubah" class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Role Pengguna <span class="text-rose-500">*</span>
                            </label>
                            <select name="role" x-model="selectedRole" required class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-semibold">
                                <option value="mahasiswa">Peserta Magang Pendaftar</option>
                                <option value="admin">Admin Instansi Dinas / Superadmin</option>
                                @if(auth()->user()->isSuperAdmin())
                                    <option value="supervisor">Supervisor</option>
                                @endif
                                <option value="mentor">Mentor Lapangan Dinas</option>
                                @if(auth()->user()->isSuperAdmin())
                                    <option value="dosen">Pembimbing</option>
                                    <option value="universitas">Admin Kampus/Sekolah</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Status Keaktifan Akun
                            </label>
                            <select name="status" class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs font-medium">
                                @foreach(\App\Enums\AccountStatus::cases() as $accountCase)
                                    <option value="{{ $accountCase->value }}" {{ old('status', $user->status ?? 'active') === $accountCase->value ? 'selected' : '' }}>{{ $accountCase->label() }}</option>
                                @endforeach
                            </select>
                            <x-status-legend type="account" />
                        </div>
                    </div>

                    <!-- Input Instansi Dinas jika Role Admin / Mentor / Supervisor -->
                    <div x-show="selectedRole === 'admin' || selectedRole === 'mentor' || selectedRole === 'supervisor'" x-cloak class="p-4 rounded-xl bg-blue-50/60 border border-blue-100 space-y-2">
                        <label class="block text-xs font-bold text-blue-900 uppercase tracking-wider">
                            Pilih Instansi Dinas Terkait
                        </label>
                        <x-searchable-select
                            name="agency_profile_id"
                            placeholder="-- Tanpa Instansi / Global Superadmin --"
                            :items="$agencies->map(fn($ag) => ['id' => $ag->id, 'name' => $ag->agency_name, 'acronym' => $ag->acronym, 'meta' => $ag->city])"
                            :selected="old('agency_profile_id', $user->agency_profile_id)"
                        />
                    </div>

                    {{-- Input Universitas jika Role Universitas / Dosen / Mahasiswa --}}
                    <div x-show="selectedRole === 'universitas' || selectedRole === 'dosen' || selectedRole === 'mahasiswa'" x-cloak class="p-4 rounded-xl bg-sky-50/60 border border-sky-100 space-y-2">
                        <label class="block text-xs font-bold text-sky-900 uppercase tracking-wider">
                            Pilih Kampus/Sekolah Terkait
                        </label>
                        <x-searchable-select
                            name="university_id"
                            placeholder="-- Pilih Kampus/Sekolah --"
                            :items="$universities->map(fn($un) => ['id' => $un->id, 'name' => $un->name, 'acronym' => $un->acronym ?? $un->code, 'meta' => $un->code])"
                            :remote-url="route('institutions.search')"
                            :selected="old('university_id', $user->university_id)"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95 cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                @if (auth()->user()?->isSuperAdmin() && (int) $user->id !== (int) auth()->id())
                    <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-gray-900">
                                Akun penting
                                @if ($user->is_protected)
                                    <span class="ml-1 inline-flex px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Dilindungi</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $user->is_protected
                                    ? 'Akun ini tidak bisa dihapus, diubah perannya, dipindah instansi, atau dinonaktifkan. Nama, email, dan password tetap bisa diubah.'
                                    : 'Tandai akun dinas atau pejabat sebagai Dilindungi supaya tidak terhapus atau berubah peran karena salah klik.' }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.users.toggle_protection', $user->id) }}" class="shrink-0"
                              onsubmit="return confirm(@js($user->is_protected ? 'Lepas tanda Dilindungi pada akun ini?' : 'Tandai akun ini sebagai Dilindungi?'))">
                            @csrf
                            <input type="hidden" name="return_to" value="{{ route('admin.users.edit', $user->id) }}">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap {{ $user->is_protected ? 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                {{ $user->is_protected ? 'Lepas tanda Dilindungi' : 'Tandai Dilindungi' }}
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
