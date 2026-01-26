<div class="container" id="containerLink">
    <nav class="breadcrumb">
        <a href="/">Главная</a> /
        @foreach($categories_breadcrumbs as $key => $cate)
            @if(!$loop->last)
                <a href="/products/catalog?{{$cate["link"]}}">  {{$cate['name']}} {{$loop->last}}</a> /
            @endif
            @if ($loop->last)
                @php $span = $cate['name'] @endphp <!-- Последний элемент -->
            @endif
        @endforeach
        <span>{{$span}}</span>
    </nav>
</div>

<style>
    .breadcrumb a {
        margin-left: 5px;
        margin-right: 5px; /* Отступ справа от ссылок */
    }

    #containerLink {
        padding-top: 20px;
        padding-bottom: 0px;
    }

    .breadcrumb span {
        margin-right: 5px;
        margin-left: 5px; /* Отступ слева от слэша */
    }

    .breadcrumb {
        font-size: 16px;
        margin: 20px 0; /* Отступ сверху и снизу */
    }

    .breadcrumb a {
        text-decoration: none;
        color: #616161;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb span {
        color: #616161;
    }

    /* Адаптивность */
    @media (max-width: 800px) {
        .breadcrumb {
            font-size: 15px; /* Уменьшаем шрифт */
        }
    }

    @media (max-width: 480px) {
        .breadcrumb {
            font-size: 13px; /* Еще меньше для очень узких экранов */
        }
    }
</style>
