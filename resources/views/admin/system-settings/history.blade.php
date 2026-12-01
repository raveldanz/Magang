@extends('admin.system-settings.layout')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <h3 class="text-lg font-black text-slate-900">Riwayat</h3>
        <form method="GET" action="{{ route('admin.system_settings.history') }}" class="flex gap-2">
            <label for="kategori" class="sr-only">Kategori</label>
            <select id="kategori" name="kategori" class="min-h-[44px] rounded-xl border-slate-300 text-sm flex-1">
                <option value="">Semua kategori</option>
                @foreach ($history['categories'] as $cat)
                    <option value="{{ $cat['slug'] }}" @selected($kategori === $cat['slug'])>{{ $cat['label'] }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Terapkan</button>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl px-4 sm:px-6">
        @forelse ($history['rows'] as $row)
            <div class="py-4 border-b border-slate-100 last:border-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-slate-900">{{ $row['label'] }}
                        <span class="ml-1 text-[11px] font-bold rounded-full px-2 py-0.5 {{ $row['status'] === 'Berlaku' ? 'bg-emerald-50 text-emerald-700' : ($row['status'] === 'Terjadwal' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $row['status'] }}</span>
                    </p>
                    <p class="text-xs text-slate-500 break-words">{{ $row['old_text'] }} menjadi {{ $row['new_text'] }}</p>
                    <p class="text-[11px] text-slate-400">{{ $row['user'] }}, {{ $row['created_at'] }}, berlaku {{ $row['effective_at'] }}</p>
                </div>
                @if ($row['can_revert'])
                    <form method="POST" action="{{ route('admin.system_settings.revert', $row['id']) }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Kembalikan</button>
                    </form>
                @elseif ($row['can_cancel'])
                    <form method="POST" action="{{ route('admin.system_settings.cancel', $row['id']) }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Batalkan</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="py-6 text-sm text-slate-500">Belum ada riwayat perubahan.</p>
        @endforelse
    </div>

    {{ $history['paginator']->links() }}
@endsection
