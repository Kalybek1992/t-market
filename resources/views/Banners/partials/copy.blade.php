@php
    $titleHtml = e($slide['title']);
    if (!empty($slide['accent'])) {
        $accentHtml = '<span class="tm-highlight">' . e($slide['accent']) . '</span>';
        $titleHtml = str_replace(e($slide['accent']), $accentHtml, $titleHtml);
    }
@endphp

<div class="tm-brand" aria-label="TMarket">
    <span class="tm-brand__mark" aria-hidden="true">T</span>
    <span class="tm-brand__name" aria-hidden="true">Market</span>
</div>

@if(!empty($slide['kicker']))
    <div class="tm-kicker">
        <span class="tm-kicker__dot" aria-hidden="true"></span>
        {{ $slide['kicker'] }}
    </div>
@endif

<h2 class="tm-title">{!! $titleHtml !!}</h2>

<p class="tm-subtitle">{{ $slide['subtitle'] }}</p>

<div class="tm-actions">
    <a class="tm-cta" href="{{ url($slide['url']) }}">
        <span class="tm-cta__text">{{ $slide['cta'] }}</span>
        <span class="tm-cta__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/>
                <path d="m13 6 6 6-6 6"/>
            </svg>
        </span>
    </a>
</div>
