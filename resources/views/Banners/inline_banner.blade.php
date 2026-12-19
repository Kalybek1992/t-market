@php
    $inlineSpan = (int) ($span ?? 2);
    $inlineTheme = $banner['theme'] ?? 'light';
    $inlineTitle = e($banner['title'] ?? '');
    if (!empty($banner['accent'])) {
        $accentEscaped = e($banner['accent']);
        $inlineTitle = str_replace(
            $accentEscaped,
            '<em class="tm-inline-banner__accent">' . $accentEscaped . '</em>',
            $inlineTitle
        );
    }
    $inlineIcon = $banner['icon'] ?? 'package';
    $inlineUrl = $banner['url'] ?? '/catalog';
@endphp

<a class="tm-inline-banner tm-inline-banner--{{ $inlineTheme }} tm-inline-banner--{{ $inlineSpan >= 3 ? 'wide' : 'compact' }}"
   href="{{ url($inlineUrl) }}"
   data-inline-banner="{{ $banner['id'] ?? '' }}"
   data-banner-ordinal="{{ (int) ($ordinal ?? 0) }}"
   data-banner-span="{{ $inlineSpan }}"
   aria-label="{{ $banner['title'] ?? 'Предложение T-MARKET' }}">
    <span class="tm-inline-banner__glow" aria-hidden="true"></span>
    <span class="tm-inline-banner__watermark" aria-hidden="true">
        @include('Partials.icon', ['name' => $inlineIcon, 'size' => 132])
    </span>

    <span class="tm-inline-banner__body">
        @if(!empty($banner['kicker']))
            <span class="tm-inline-banner__kicker">
                <i aria-hidden="true"></i>
                {{ $banner['kicker'] }}
            </span>
        @endif
        <span class="tm-inline-banner__title">{!! $inlineTitle !!}</span>
        @if(!empty($banner['subtitle']))
            <span class="tm-inline-banner__subtitle">{{ $banner['subtitle'] }}</span>
        @endif
    </span>

    <span class="tm-inline-banner__footer">
        <span class="tm-inline-banner__cta">
            <span>{{ $banner['cta'] ?? 'Подробнее' }}</span>
            <span class="tm-inline-banner__arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
                </svg>
            </span>
        </span>
        <span class="tm-inline-banner__icon" aria-hidden="true">
            @include('Partials.icon', ['name' => $inlineIcon, 'size' => 20])
        </span>
    </span>
</a>
