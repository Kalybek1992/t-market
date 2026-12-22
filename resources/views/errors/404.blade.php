@extends('main')

@section('title', 'Страница не найдена — T-MARKET')
@section('meta_description', 'Запрошенная страница не найдена. Перейдите в каталог или на главную страницу T-MARKET.')
@section('robots', 'noindex, follow')
@section('canonical', '')

@section('content')
    <div class="container py-5 page-shell">
        <div class="empty-state text-center mx-auto" style="max-width: 620px;">
            <div class="empty-state-icon">404</div>
            <h1 class="h2 fw-bold mb-2">Страница не найдена</h1>
            <p class="text-muted mb-4">Возможно, ссылка устарела или товар был удалён. Попробуйте вернуться на главную или открыть каталог.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-brand">На главную</a>
                <a href="{{ url('/catalog') }}" class="btn btn-brand-outline">В каталог</a>
            </div>
        </div>
    </div>
@endsection
