@php($identityColors = \App\Support\SiteIdentity::colors())
@if ($identityColors !== [])
    <style>
        :root {
            @foreach ($identityColors as $shade => $color)
                --color-blue-{{ $shade }}: {{ implode(' ', sscanf($color, '#%2x%2x%2x')) }};
            @endforeach
        }
    </style>
@endif
