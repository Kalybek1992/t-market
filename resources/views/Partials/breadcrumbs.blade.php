@php
    $items = $items ?? [];
    $showProductMeta = $showProductMeta ?? false;
    $product = $product ?? null;
@endphp

<div class="product-top breadcrumbs-top {{ ($showProductMeta && $product) ? 'breadcrumbs-top--with-meta' : '' }}">
    <div class="product-top-left">
        <nav class="breadcrumbs" aria-label="Хлебные крошки">
            <span class="crumb-item">
                <a href="{{ url('/') }}">
                    <span class="crumb {{ empty($items) ? 'active' : '' }}">Главная</span>
                </a>
            </span>
            @foreach($items as $item)
                <span class="crumb-item">
                    <img class="crumb-icon" src="/icon/arrow-to-the-right.svg" alt="" width="9" height="17">
                    @if(!$loop->last && !empty($item['url']))
                        <a href="{{ $item['url'] }}">
                            <span class="crumb">{{ $item['name'] }}</span>
                        </a>
                    @else
                        <span class="crumb active">{{ $item['name'] }}</span>
                    @endif
                </span>
            @endforeach
        </nav>
    </div>

    @if($showProductMeta && $product)
        <div class="product-top-right">
            <div class="product-sku">Артикул: {{ $product->id }}</div>
            <img class="top-icon" src="/icon/midpoint.svg" alt="" width="18" height="18">
            <button type="button" class="product-share" id="shareProductBtn" data-url="{{ product_url($product) }}">
                <img class="share-icon" src="/icon/share.svg" alt="" width="24" height="24">
                Поделиться
            </button>
        </div>
    @endif
</div>

@if($showProductMeta && $product)
    <style>
        @media (max-width: 1024px) {
            .product-top.breadcrumbs-top--with-meta {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: start;
                column-gap: 12px;
                row-gap: 0;
                width: 100%;
                margin: 2px 0 12px;
                font-size: 13px;
                line-height: 1.4;
            }

            .breadcrumbs-top--with-meta .product-top-left {
                min-width: 0;
                overflow: hidden;
            }

            .breadcrumbs-top--with-meta .breadcrumbs {
                flex-wrap: nowrap;
                align-items: center;
                gap: 5px;
                min-width: 0;
                overflow: hidden;
                white-space: nowrap;
            }

            .breadcrumbs-top--with-meta .breadcrumbs .crumb-item {
                flex: 0 0 auto;
                gap: 4px;
                min-width: 0;
            }

            .breadcrumbs-top--with-meta .crumb {
                font-size: 13px;
                line-height: 1.4;
                white-space: nowrap;
            }

            .breadcrumbs-top--with-meta .crumb-icon {
                width: 10px;
                height: 10px;
                flex-shrink: 0;
                transform: none;
            }

            .breadcrumbs-top--with-meta .breadcrumbs .crumb-more {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 14px;
                color: #6C6A6A;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.4;
                letter-spacing: 0.02em;
            }

            .breadcrumbs-top--with-meta .breadcrumbs .crumb-item.is-last-truncated {
                flex: 0 1 auto;
                overflow: hidden;
            }

            .breadcrumbs-top--with-meta .breadcrumbs .crumb-item.is-last-truncated > a {
                display: inline-flex;
                min-width: 0;
                overflow: hidden;
            }

            .breadcrumbs-top--with-meta .breadcrumbs .crumb-item.is-last-truncated .crumb {
                display: block;
                min-width: 0;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .breadcrumbs-top--with-meta .product-top-right {
                justify-self: end;
                align-self: start;
                min-width: max-content;
                justify-content: flex-end;
                flex-wrap: nowrap;
                gap: 4px;
                overflow: visible;
                white-space: nowrap;
            }

            .breadcrumbs-top--with-meta .product-sku,
            .breadcrumbs-top--with-meta .product-share {
                font-size: 13px;
                line-height: 1.4;
                white-space: nowrap;
            }

            .breadcrumbs-top--with-meta .product-share {
                gap: 4px;
            }

            .breadcrumbs-top--with-meta .top-icon {
                width: 12px;
                height: 12px;
                flex-shrink: 0;
            }

            .breadcrumbs-top--with-meta .share-icon {
                width: 16px;
                height: 16px;
                flex-shrink: 0;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const shareBtn = document.getElementById('shareProductBtn');
            if (shareBtn) {
                shareBtn.addEventListener('click', async function () {
                    const url = this.dataset.url || window.location.href;
                    try {
                        if (navigator.share) {
                            await navigator.share({ title: document.title, url: url });
                        } else if (navigator.clipboard) {
                            await navigator.clipboard.writeText(url);
                            const original = this.innerHTML;
                            this.innerHTML = '<i class="bi bi-check2"></i> Ссылка скопирована';
                            setTimeout(() => { this.innerHTML = original; }, 1800);
                        }
                    } catch (e) {}
                });
            }

            const breadcrumbsTop = document.querySelector('.breadcrumbs-top--with-meta');
            const breadcrumbsNav = breadcrumbsTop ? breadcrumbsTop.querySelector('.breadcrumbs') : null;
            if (!breadcrumbsNav) return;

            const crumbItems = Array.from(breadcrumbsNav.querySelectorAll('.crumb-item:not(.crumb-more)'));
            const mobileMedia = window.matchMedia('(max-width: 1024px)');

            function layoutProductBreadcrumbs() {
                breadcrumbsNav.querySelectorAll('.crumb-more').forEach(function (el) {
                    el.remove();
                });
                crumbItems.forEach(function (item) {
                    item.style.display = '';
                    item.classList.remove('is-last-truncated');
                });

                if (!mobileMedia.matches) return;
                if (breadcrumbsNav.scrollWidth <= breadcrumbsNav.clientWidth + 1) return;

                const more = document.createElement('span');
                more.className = 'crumb-item crumb-more';
                more.textContent = '…';
                more.setAttribute('aria-hidden', 'true');
                breadcrumbsNav.insertBefore(more, breadcrumbsNav.firstChild);

                // Скрываем пункты слева направо, пока не останется последний (текущий раздел)
                for (let i = 0; i < crumbItems.length - 1; i++) {
                    crumbItems[i].style.display = 'none';
                    if (breadcrumbsNav.scrollWidth <= breadcrumbsNav.clientWidth + 1) break;
                }

                if (breadcrumbsNav.scrollWidth > breadcrumbsNav.clientWidth + 1) {
                    const lastItem = crumbItems[crumbItems.length - 1];
                    if (lastItem) lastItem.classList.add('is-last-truncated');
                }
            }

            layoutProductBreadcrumbs();
            window.addEventListener('load', layoutProductBreadcrumbs);
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(layoutProductBreadcrumbs).catch(function () {});
            }
            let breadcrumbResizeTimer = null;
            window.addEventListener('resize', function () {
                window.clearTimeout(breadcrumbResizeTimer);
                breadcrumbResizeTimer = window.setTimeout(layoutProductBreadcrumbs, 80);
            });
        });
    </script>
@endif
