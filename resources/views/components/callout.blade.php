@props(['type' => 'info'])
@php
    $calloutIcons = [
        'success' => 'circle-check',
        'info' => 'circle-info'
    ];
@endphp

<div {{ $attributes->merge(['class' => "callout callout-$type"]) }}>
    <span class="fa-solid fa-{{ $calloutIcons[$type] }} me-1"></span><span class="callout-title">{{ $title ?? 'Aviso' }}</span>
    <p class="callout-parragraph">{{ $slot }}</p>
</div>