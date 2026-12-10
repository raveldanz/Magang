@extends('admin.system-settings.layout')

@section('content')
    <div>
        <a href="{{ route('admin.system_settings.sample_data.index') }}" class="inline-flex items-center min-h-[44px] text-sm font-bold text-blue-600">Kembali ke daftar</a>
        <h3 class="text-lg font-black text-slate-900">Periksa sebelum menghapus</h3>
        <p class="text-xs text-slate-500">Data di bawah akan dihapus. Cadangan database dibuat otomatis lebih dulu.</p>
    </div>

    <section class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5" aria-label="Ringkasan dampak">
        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach ([
                'Akun' => $impact['accounts'],
                'Pengajuan' => $impact['applications'],
                'Logbook' => $impact['logbooks'],
                'Sertifikat' => $impact['certificates'],
            ] as $label => $value)
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                    <dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt>
                    <dd class="text-xl font-black text-slate-900">{{ number_format($value, 0, ',', '.') }}</dd>
                </div>
            @endforeach
        </dl>
        <p class="mt-3 text-xs text-slate-600">
            @foreach ($impact['by_role'] as $group => $count)
                @if ($count > 0)
                    <span class="inline-block mr-3">{{ $roleLabels[$group] }}: <strong>{{ $count }}</strong></span>
                @endif
            @endforeach
        </p>
    </section>

    @if ($impact['other_placements_losing_advisor'] > 0 || $impact['groups_with_other_members'] > 0)
        <section role="alert" class="bg-amber-50 border border-amber-300 rounded-2xl p-4 text-sm text-amber-900 space-y-1">
            <p class="font-bold">Perhatikan dampak ke peserta lain</p>
            @if ($impact['other_placements_losing_advisor'] > 0)
                <p>{{ $impact['other_placements_losing_advisor'] }} peserta yang <strong>tidak</strong> ikut dihapus akan kehilangan nama pembimbing kampus/sekolahnya karena pembimbingnya ada di daftar ini.</p>
            @endif
            @if ($impact['groups_with_other_members'] > 0)
                <p>{{ $impact['groups_with_other_members'] }} kelompok diketuai akun di daftar ini tetapi beranggotakan peserta lain. Kelompoknya hilang, pengajuan anggota lain tetap ada.</p>
            @endif
            <p>Bila ini tidak diinginkan, kembali ke daftar dan hapus centang akun tersebut.</p>
        </section>
    @endif

    <details class="bg-white border border-slate-200 rounded-2xl">
        <summary class="p-4 cursor-pointer text-sm font-bold text-slate-900 min-h-[44px]">Lihat {{ $users->count() }} akun yang akan dihapus</summary>
        <ul class="divide-y divide-slate-100 border-t border-slate-100 max-h-96 overflow-y-auto">
            @foreach ($users as $u)
                <li class="px-4 py-2 text-sm">
                    <span class="font-semibold text-slate-900 [overflow-wrap:anywhere]">{{ $u->name }}</span>
                    <span class="block text-xs text-slate-500 font-mono [overflow-wrap:anywhere]">{{ $u->email }}</span>
                </li>
            @endforeach
        </ul>
    </details>

    <form method="POST" action="{{ route('admin.system_settings.sample_data.destroy') }}"
          class="bg-white border border-rose-200 rounded-2xl p-4 sm:p-5 space-y-3" aria-label="Konfirmasi penghapusan">
        @csrf
        @method('DELETE')
        @foreach ($users as $u)
            <input type="hidden" name="ids[]" value="{{ $u->id }}">
        @endforeach

        <label for="konfirmasi" class="block text-sm text-slate-800">
            Ketik <strong class="font-mono text-rose-700">{{ $phrase }}</strong> untuk menghapus {{ $users->count() }} akun ini.
        </label>
        <input id="konfirmasi" name="konfirmasi" type="text" required autocomplete="off"
               class="w-full sm:max-w-sm min-h-[44px] rounded-xl border-slate-300 text-sm font-mono" placeholder="{{ $phrase }}">
        @if (! empty($phraseError))
            <p role="alert" class="text-xs font-semibold text-rose-700">{{ $phraseError }}</p>
        @endif
        <div class="flex flex-col sm:flex-row gap-2">
            <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">
                Buat cadangan lalu hapus
            </button>
            <a href="{{ route('admin.system_settings.sample_data.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Batal</a>
        </div>
    </form>
@endsection
