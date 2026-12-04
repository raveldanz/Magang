@php
    $link = 'flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl text-sm font-semibold transition';
    $on = 'bg-blue-50 text-blue-700 font-bold';
    $off = 'text-slate-700 hover:bg-slate-50 hover:text-blue-600';
    $current = request()->route('category');
@endphp
<nav class="bg-white border border-slate-200 rounded-2xl p-3 space-y-3" aria-label="Menu pengaturan">
    <a href="{{ route('admin.system_settings.index') }}" class="{{ $link }} {{ request()->routeIs('admin.system_settings.index') ? $on : $off }}">
        <span>Ringkasan</span>
        @if ($nav['warning'])
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500" title="Ada yang perlu dicek"></span>
        @endif
    </a>

    @foreach ($nav['groups'] as $group => $items)
        <div>
            <p class="px-3 text-[11px] font-black uppercase tracking-wider text-slate-400">{{ $group }}</p>
            <div class="mt-1 space-y-0.5">
                @foreach ($items as $item)
                    <a href="{{ $item['url'] }}" class="{{ $link }} {{ $current === $item['slug'] ? $on : $off }}">
                        <span>{{ $item['label'] }}</span>
                        @if ($item['changed'] > 0)
                            <span class="text-[11px] font-bold text-amber-700 bg-amber-50 rounded-full px-2 py-0.5">{{ $item['changed'] }} diubah</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach

    <div>
        <p class="px-3 text-[11px] font-black uppercase tracking-wider text-slate-400">Catatan</p>
        <div class="mt-1">
            <a href="{{ route('admin.system_settings.history') }}" class="{{ $link }} {{ request()->routeIs('admin.system_settings.history') ? $on : $off }}">
                <span>Riwayat</span>
            </a>
        </div>
    </div>
</nav>
