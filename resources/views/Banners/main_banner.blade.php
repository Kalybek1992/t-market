@php
    $banners = app(\App\Project\Services\BannerService::class)->activeMainSlides();
    $autoplayMs = (int) config('banners.autoplay_ms', 6500);
@endphp

@if(count($banners) > 0)
    @once
        @push('styles')
            <link rel="stylesheet" href="{{ asset('css/tmarket-banners.css') }}?v=6">
        @endpush
    @endonce

    <section class="banners tm-banners"
             data-tm-banner
             data-autoplay-ms="{{ $autoplayMs }}"
             aria-roledescription="carousel"
             aria-label="Предложения и информация T-MARKET"
             tabindex="0">
        <div class="tm-banner-track">
            @foreach($banners as $index => $slide)
                <article class="tm-slide tm-slide--{{ $slide['theme'] }} tm-slide--{{ $slide['id'] }} {{ $index === 0 ? 'is-active' : '' }}"
                         data-tm-slide
                         data-slide-index="{{ $index }}"
                         aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                         aria-label="{{ $index + 1 }} из {{ count($banners) }}: {{ $slide['label'] }}">
                    <div class="tm-slide__inner">
                        <div class="tm-copy">
                            @include('Banners.partials.copy', ['slide' => $slide])
                        </div>

                        @include($slide['view'], ['slide' => $slide])
                    </div>
                </article>
            @endforeach
        </div>

        <button type="button" class="tm-banner-arrow tm-banner-arrow--prev tm-glass-arrow" data-tm-banner-prev aria-label="Предыдущий баннер">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>
        <button type="button" class="tm-banner-arrow tm-banner-arrow--next tm-glass-arrow" data-tm-banner-next aria-label="Следующий баннер">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </button>

        <div class="tm-banner-dots" role="tablist" aria-label="Слайды баннера">
            @foreach($banners as $index => $slide)
                <button type="button"
                        class="tm-banner-dot {{ $index === 0 ? 'is-active' : '' }}"
                        data-tm-banner-dot="{{ $index }}"
                        role="tab"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        aria-label="Баннер {{ $index + 1 }}: {{ $slide['label'] }}"></button>
            @endforeach
        </div>
    </section>

    <script src="{{ asset('js/tmarket-banners.js') }}?v=1" defer></script>
@endif
