<x-mail::message>
{{-- Greeting --}}
@if (filled($customGreeting = \App\Support\Setting::get('komunikasi.email.salam')))
# {{ $customGreeting }}
@elseif (! empty($greeting))
# {{ $greeting }}
@else
@if ($level === 'error')
# @lang('Whoops!')
@else
# @lang('Hello!')
@endif
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success', 'error' => $level,
        default => 'primary',
    };
?>
<x-mail::button :url="$actionUrl" :color="$color">
{{ $actionText }}
</x-mail::button>
@endisset

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

{{-- Salutation --}}
@php
    $closing = \App\Support\Setting::get('komunikasi.email.penutup');
    $signature = \App\Support\Setting::get('komunikasi.email.tanda_tangan');
@endphp
@if (! empty($salutation) && blank($closing) && blank($signature))
{{ $salutation }}
@else
{{ filled($closing) ? $closing : __('Regards,') }}<br>
{{ filled($signature) ? $signature : \App\Support\SiteIdentity::name((string) config('app.name')) }}
@endif

{{-- Subcopy --}}
@isset($actionText)
<x-slot:subcopy>
@lang(
    "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\n".
    'into your web browser:',
    [
        'actionText' => $actionText,
    ]
) <span class="break-all">[{{ $displayableActionUrl }}]({{ $actionUrl }})</span>
</x-slot:subcopy>
@endisset
</x-mail::message>
