@extends('main')

@php
    $editing = is_array($banner);
    $bannerFormErrors = session('errors');
    $currentPlacement = old('placement', $banner['placement'] ?? $placement ?? 'main');
    $pageHeading = $editing ? 'Редактирование баннера' : 'Новый баннер';
@endphp

@section('title', $pageHeading . ' — панель продавца T-MARKET')
@section('meta_description', 'Создание и редактирование баннера сайта T-MARKET.')
@section('canonical', url('/seller/banners' . ($editing ? '/' . $banner['id'] . '/edit' : '/create')))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Панель продавца', 'url' => route('seller.dashboard')],
            ['name' => 'Баннеры', 'url' => route('seller.banners.index')],
            ['name' => $pageHeading],
        ],
    ])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <main class="tm-redesign tm-seller-page">
        <a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a>
        <div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
            <header class="tm-seller-head tm-seller-head--form">
                <div class="tm-seller-head__copy">
                    <a class="tm-seller-back" href="{{ route('seller.banners.index', ['placement' => $currentPlacement]) }}">
                        @include('Partials.icon', ['name' => 'arrow-left', 'size' => 16])
                        К списку баннеров
                    </a>
                    <p class="tm-seller-shop">{{ $shop->shop_name }}</p>
                    <h1 class="tm-display">{{ $pageHeading }}</h1>
                    <p class="tm-lead">Текст, ссылки, изображения, порядок и период показа баннера.</p>
                </div>
            </header>

            @include('Seller.partials.nav', ['sellerNavActive' => 'banners'])

            @if($bannerFormErrors && $bannerFormErrors->any())
                <div class="tm-seller-errors" role="alert">
                    <strong>Проверьте данные баннера</strong>
                    <ul>
                        @foreach($bannerFormErrors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="tm-seller-form tm-banner-form" method="POST"
                  action="{{ $editing ? route('seller.banners.update', $banner['id']) : route('seller.banners.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @if($editing)
                    @method('PUT')
                @endif
                <div class="tm-seller-form__main">
                    <section class="tm-seller-form-section">
                        <div class="tm-seller-form-section__head">
                            <span class="tm-seller-form-section__index">01</span>
                            <div>
                                <h2>Содержимое баннера</h2>
                                <p>Заголовок, подзаголовок и кнопка</p>
                            </div>
                        </div>

                        <div class="tm-seller-field-grid">
                            <label class="tm-seller-field">
                                <span>Место показа <b aria-hidden="true">*</b></span>
                                <select class="tm-input tm-input--select tm-seller-select" name="placement" required data-banner-placement>
                                    <option value="main" @selected($currentPlacement === 'main')>Главная карусель</option>
                                    <option value="inline" @selected($currentPlacement === 'inline')>Внутренний баннер в ленте товаров</option>
                                </select>
                            </label>
                            <label class="tm-seller-field">
                                <span>Цветовая тема</span>
                                <select class="tm-input tm-input--select tm-seller-select" name="theme">
                                    @foreach($themes as $theme)
                                        <option value="{{ $theme }}" @selected(old('theme', $banner['theme'] ?? 'light') === $theme)>{{ $theme }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <div class="tm-seller-field-grid tm-banner-main-only" @if($currentPlacement !== 'main') hidden @endif>
                            <label class="tm-seller-field">
                                <span>Шаблон главного баннера</span>
                                <select class="tm-input tm-input--select tm-seller-select" name="template">
                                    @foreach($templates as $template)
                                        <option value="{{ $template }}" @selected(old('template', $banner['template'] ?? 'generic') === $template)>{{ $template === 'generic' ? 'Универсальный (с изображением)' : $template }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="tm-seller-field">
                                <span>Код баннера (латиница)</span>
                                <input class="tm-input" type="text" name="code" maxlength="100" value="{{ old('code', $banner['code'] ?? '') }}" placeholder="Например, summer-sale">
                            </label>
                        </div>

                        <div class="tm-seller-field-grid tm-banner-inline-only" @if($currentPlacement !== 'inline') hidden @endif>
                            <label class="tm-seller-field">
                                <span>Иконка</span>
                                <select class="tm-input tm-input--select tm-seller-select" name="icon">
                                    @foreach($icons as $icon)
                                        <option value="{{ $icon }}" @selected(old('icon', $banner['icon'] ?? 'package') === $icon)>{{ $icon }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="tm-seller-field">
                                <span>Ширина в сетке</span>
                                <select class="tm-input tm-input--select tm-seller-select" name="span">
                                    <option value="2" @selected((string) old('span', $banner['span'] ?? 2) === '2')>2 колонки — компактный</option>
                                    <option value="3" @selected((string) old('span', $banner['span'] ?? 3) === '3')>3 колонки — широкий</option>
                                </select>
                            </label>
                        </div>

                        <label class="tm-seller-field">
                            <span>Заголовок <b aria-hidden="true">*</b></span>
                            <input class="tm-input" type="text" name="title" maxlength="255" required value="{{ old('title', $banner['title'] ?? '') }}">
                        </label>

                        <div class="tm-seller-field-grid">
                            <label class="tm-seller-field">
                                <span>Надзаголовок / kicker</span>
                                <input class="tm-input" type="text" name="kicker" maxlength="255" value="{{ old('kicker', $banner['kicker'] ?? '') }}">
                            </label>
                            <label class="tm-seller-field">
                                <span>Акцентная часть заголовка</span>
                                <input class="tm-input" type="text" name="accent" maxlength="255" value="{{ old('accent', $banner['accent'] ?? '') }}" placeholder="Подстрока заголовка для подсветки">
                            </label>
                        </div>

                        <label class="tm-seller-field">
                            <span>Подзаголовок / описание</span>
                            <textarea class="tm-input tm-seller-textarea" name="subtitle" rows="4" maxlength="5000">{{ old('subtitle', $banner['subtitle'] ?? '') }}</textarea>
                        </label>

                        <div class="tm-seller-field-grid">
                            <label class="tm-seller-field">
                                <span>Текст кнопки</span>
                                <input class="tm-input" type="text" name="cta_text" maxlength="120" value="{{ old('cta_text', $banner['cta_text'] ?? '') }}" placeholder="Смотреть каталог">
                            </label>
                            <label class="tm-seller-field">
                                <span>Ссылка кнопки</span>
                                <input class="tm-input" type="text" name="cta_url" maxlength="500" value="{{ old('cta_url', $banner['cta_url'] ?? '/catalog') }}" placeholder="/catalog или https://…">
                            </label>
                        </div>

                        <label class="tm-seller-field">
                            <span>ARIA-подпись баннера</span>
                            <input class="tm-input" type="text" name="label" maxlength="255" value="{{ old('label', $banner['label'] ?? '') }}" placeholder="Краткое описание для скринридеров">
                        </label>
                    </section>

                    <aside class="tm-seller-form-aside">
                        <section class="tm-seller-form-section tm-seller-form-section--aside">
                            <div class="tm-seller-form-section__head">
                                <span class="tm-seller-form-section__index">02</span>
                                <div>
                                    <h2>Показ и порядок</h2>
                                    <p>Когда и в каком порядке выводить</p>
                                </div>
                            </div>

                            <label class="tm-seller-field">
                                <span>Порядок сортировки</span>
                                <input class="tm-input" type="number" name="sort_order" min="0" max="1000000" step="1" value="{{ old('sort_order', $banner['sort_order'] ?? '') }}" placeholder="Автоматически">
                            </label>

                            <label class="tm-banner-checkbox">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked((string) old('is_active', (string) ($banner['is_active'] ?? 1)) === '1')>
                                <span>Баннер включён и доступен для показа</span>
                            </label>

                            <label class="tm-seller-field">
                                <span>Начало показа</span>
                                <input class="tm-input" type="datetime-local" name="starts_at" value="{{ old('starts_at', !empty($banner['starts_at']) ? date('Y-m-d\TH:i', (int) $banner['starts_at']) : '') }}">
                                <small>Можно оставить пустым — показ сразу.</small>
                            </label>
                            <label class="tm-seller-field">
                                <span>Окончание показа</span>
                                <input class="tm-input" type="datetime-local" name="ends_at" value="{{ old('ends_at', !empty($banner['ends_at']) ? date('Y-m-d\TH:i', (int) $banner['ends_at']) : '') }}">
                                <small>Пусто — без ограничения по дате.</small>
                            </label>
                        </section>

                        <section class="tm-seller-form-section tm-seller-form-section--aside">
                            <div class="tm-seller-form-section__head">
                                <span class="tm-seller-form-section__index">03</span>
                                <div>
                                    <h2>Изображения</h2>
                                    <p>Пути или загрузка файлов до 5 МБ</p>
                                </div>
                            </div>

                            @foreach(['image_desktop' => 'Изображение для десктопа', 'image_mobile' => 'Изображение для мобильных'] as $field => $labelText)
                                @php
                                    $currentImage = $banner[$field] ?? null;
                                    $removeKey = 'remove_' . $field;
                                @endphp
                                <div class="tm-banner-image-field">
                                    <label class="tm-seller-field">
                                        <span>{{ $labelText }}</span>
                                        <input class="tm-input" type="text" name="{{ $field }}" maxlength="500" value="{{ old($field, $currentImage ?? '') }}" placeholder="/image/banners/… или https://…">
                                    </label>
                                    <label class="tm-seller-field">
                                        <span>Загрузить файл</span>
                                        <input class="tm-input tm-input-file" type="file" name="{{ $field }}_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/*">
                                    </label>
                                    @if($currentImage)
                                        <div class="tm-banner-image-preview">
                                            <img src="{{ preg_match('#^https?://#i', $currentImage) ? $currentImage : url($currentImage) }}" alt="" loading="lazy">
                                            <label class="tm-banner-checkbox">
                                                <input type="checkbox" name="remove_{{ $field }}" value="1" @checked((bool) old('remove_' . $field, false))>
                                                <span>Удалить изображение</span>
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            <label class="tm-seller-field">
                                <span>Alt-текст изображения</span>
                                <input class="tm-input" type="text" name="image_alt" maxlength="255" value="{{ old('image_alt', $banner['image_alt'] ?? '') }}">
                            </label>
                        </section>
                    </aside>
                </div>

                <div class="tm-seller-form-actions">
                    <a class="tm-btn tm-btn--ghost" href="{{ route('seller.banners.index', ['placement' => $currentPlacement]) }}">Отмена</a>
                    <button class="tm-btn tm-btn--primary" type="submit">
                        @include('Partials.icon', ['name' => 'check', 'size' => 16])
                        {{ $editing ? 'Сохранить изменения' : 'Создать баннер' }}
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        (() => {
            const placement = document.querySelector('[data-banner-placement]');
            if (!placement) return;
            const sync = () => {
                const isMain = placement.value === 'main';
                document.querySelectorAll('.tm-banner-main-only').forEach((el) => { el.hidden = !isMain; });
                document.querySelectorAll('.tm-banner-inline-only').forEach((el) => { el.hidden = isMain; });
            };
            placement.addEventListener('change', sync);
            sync();
        })();
    </script>
@endsection
