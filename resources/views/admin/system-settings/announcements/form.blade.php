@extends('admin.system-settings.layout')

@section('content')
    <h3 class="text-lg font-black text-slate-900">{{ $announcement->exists ? 'Ubah pengumuman' : 'Buat pengumuman' }}</h3>

    <form method="POST" action="{{ $announcement->exists ? route('admin.system_settings.announcements.update', $announcement->id) : route('admin.system_settings.announcements.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        <div>
            <label for="announcement-title" class="block text-sm font-semibold text-slate-800">Judul</label>
            <input id="announcement-title" name="title" value="{{ old('title', $announcement->title) }}" required maxlength="120"
                   class="mt-1 min-h-[44px] w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label for="announcement-body" class="block text-sm font-semibold text-slate-800">Isi</label>
            <textarea id="announcement-body" name="body" required maxlength="2000" rows="4"
                      class="mt-1 w-full rounded-xl border-slate-300 text-sm">{{ old('body', $announcement->body) }}</textarea>
        </div>
        <div>
            <label for="announcement-audience" class="block text-sm font-semibold text-slate-800">Sasaran</label>
            <select id="announcement-audience" name="audience" required class="mt-1 min-h-[44px] w-full rounded-xl border-slate-300 text-sm">
                @foreach ($audiences as $audience)
                    <option value="{{ $audience->value }}" @selected(old('audience', $announcement->audience?->value) === $audience->value)>{{ $audience->label() }}</option>
                @endforeach
            </select>
        </div>
        <fieldset>
            <legend class="text-sm font-semibold text-slate-800">Jadwal tayang (WIB)</legend>
            <div class="mt-1 grid gap-3 sm:grid-cols-2">
                <div class="min-w-0">
                    <label for="announcement-start" class="block text-sm text-slate-700">Mulai (opsional)</label>
                    <input id="announcement-start" type="date" name="starts_on" value="{{ old('starts_on', $announcement->starts_on?->toDateString()) }}"
                           class="mt-1 min-h-[44px] w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="min-w-0">
                    <label for="announcement-end" class="block text-sm text-slate-700">Berakhir (opsional)</label>
                    <input id="announcement-end" type="date" name="ends_on" value="{{ old('ends_on', $announcement->ends_on?->toDateString()) }}"
                           class="mt-1 min-h-[44px] w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>
        </fieldset>
        <label class="inline-flex min-h-[44px] items-center gap-2 text-sm font-semibold text-slate-800">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published))
                   class="rounded border-slate-300 text-blue-600">
            Tampilkan pengumuman
        </label>
        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="min-h-[44px] rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">Simpan</button>
            <a href="{{ route('admin.system_settings.announcements.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Batal</a>
        </div>
    </form>
@endsection
