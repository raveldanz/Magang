@extends('admin.system-settings.layout')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-lg font-black text-slate-900">Pengumuman</h3>
        @if ($announcements !== null)
            <a href="{{ route('admin.system_settings.announcements.create') }}" class="inline-flex min-h-[44px] items-center rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">
                Buat pengumuman
            </a>
        @endif
    </div>

    @if ($announcements === null)
        <p class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">Pengumuman tersedia setelah migrasi basis data selesai.</p>
    @else
        <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
            @forelse ($announcements as $announcement)
                <article class="flex flex-wrap items-start justify-between gap-3 p-4 sm:p-5" aria-labelledby="pengumuman-{{ $announcement->id }}">
                    <div class="min-w-0 break-words">
                        <h4 id="pengumuman-{{ $announcement->id }}" class="font-semibold text-slate-900">{{ $announcement->title }}</h4>
                        <p class="mt-1 text-sm text-slate-700">{{ $announcement->audience->label() }} · {{ $announcement->is_published ? 'Tayangan diaktifkan' : 'Tayangan dimatikan' }}</p>
                        @if ($announcement->starts_on || $announcement->ends_on)
                            <p class="mt-1 text-sm text-slate-600">
                                @if ($announcement->starts_on)
                                    Mulai {{ $announcement->starts_on->translatedFormat('d F Y') }}
                                @endif
                                @if ($announcement->ends_on)
                                    sampai {{ $announcement->ends_on->translatedFormat('d F Y') }}
                                @endif
                                WIB
                            </p>
                        @endif
                    </div>
                    <a href="{{ route('admin.system_settings.announcements.edit', $announcement->id) }}" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                        Ubah
                    </a>
                </article>
            @empty
                <p class="p-5 text-sm text-slate-600">Belum ada pengumuman.</p>
            @endforelse
        </div>

        {{ $announcements->links() }}
    @endif
@endsection
