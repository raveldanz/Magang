@php
    $impactLines = ($row['impact'] ?? null) === 'dpl' && $row['new'] === false
        ? app(\App\Settings\Impact\DplImpact::class)->summarize(false)
        : [];
@endphp
<div class="mt-2 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs font-semibold text-amber-900">
    @if ($impactLines !== [])
        <ul class="list-disc pl-4 space-y-1">
            @foreach ($impactLines as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
    @else
        Perubahan ini memengaruhi alur penilaian. Periksa dampaknya sebelum menyimpan.
    @endif
</div>
