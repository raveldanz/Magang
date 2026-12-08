{{-- Alasan sertifikat ditahan dan langkah perbaikan untuk peserta (Application::certificateHoldGuide). --}}
<div class="rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900" data-certificate-hold-guide>
    <p class="font-bold">Sertifikat ditahan. Alasan dan cara mengatasinya:</p>
    <ol class="mt-2 space-y-2.5 list-decimal list-inside">
        @foreach ($guide as $item)
            <li>
                <span class="font-semibold">{{ $item['reason'] }}</span>
                <span class="block pl-4 mt-0.5 text-amber-800 leading-relaxed">{{ $item['action'] }}</span>
                @if ($item['url'])
                    <a href="{{ $item['url'] }}" class="ml-4 mt-1 inline-block font-bold text-blue-700 hover:underline">{{ $item['label'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</div>
