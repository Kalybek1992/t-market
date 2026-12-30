@php
    $gridProducts = is_iterable($products ?? null) ? $products : [];
    $gridOffset = (int) ($offset ?? 0);
    $inlineBannerPool = app(\App\Project\Services\BannerService::class)->activeInlineBanners();
    if (!is_array($inlineBannerPool)) {
        $inlineBannerPool = [];
    }
    $inlineBannerPool = array_values($inlineBannerPool);
    $inlineBannerCount = count($inlineBannerPool);
    $showInlineBanners = !empty($showInlineBanners) && $inlineBannerCount > 0;
    $chunkBannersCount = isset($bannersCount) && $bannersCount !== null ? max(0, (int) $bannersCount) : null;
    $chunkBannerOffset = max(0, (int) ($bannerOffset ?? 0));
@endphp

@if($showInlineBanners && $chunkBannersCount !== null)
    @php
        $chunkBannersAvailable = min($chunkBannersCount, max(0, $inlineBannerCount - $chunkBannerOffset));
    @endphp
    @for($chunkBannerIndex = 0; $chunkBannerIndex < $chunkBannersAvailable; $chunkBannerIndex++)
        @php
            $bannerOrdinal = $chunkBannerOffset + $chunkBannerIndex;
            $banner = $inlineBannerPool[$bannerOrdinal];
            $bannerSpan = (int) ($banner['span'] ?? (($bannerOrdinal % 2 === 0) ? 3 : 2));
        @endphp
        @include('Banners.inline_banner', [
            'banner' => $banner,
            'span' => $bannerSpan,
            'ordinal' => $bannerOrdinal,
        ])
    @endfor

    @foreach($gridProducts as $product)
        @include('Products._card', ['product' => $product])
    @endforeach
@else
    @foreach($gridProducts as $gridIndex => $product)
        @php
            $globalIndex = $gridOffset + (int) $gridIndex;
            // Баннеры не зацикливаются: каждый баннер пула выводится один раз.
            $bannerOrdinal = ($showInlineBanners && $globalIndex > 0 && ($globalIndex % 4) === 3)
                ? intdiv($globalIndex - 3, 4)
                : null;
            // Первичная отрисовка страницы выводит максимум два баннера (дальше их добавляет догрузка).
            $canShowBanner = $bannerOrdinal !== null
                && $bannerOrdinal < $inlineBannerCount
                && ($gridOffset > 0 || $bannerOrdinal < 2);
        @endphp

        @if($canShowBanner)
            @php
                $banner = $inlineBannerPool[$bannerOrdinal];
                $bannerSpan = (int) ($banner['span'] ?? (($bannerOrdinal % 2 === 0) ? 3 : 2));
            @endphp
            @include('Banners.inline_banner', [
                'banner' => $banner,
                'span' => $bannerSpan,
                'ordinal' => $bannerOrdinal,
            ])
        @endif

        @include('Products._card', ['product' => $product])
    @endforeach
@endif
