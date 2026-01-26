@if($product->attributes)
    @php
        $decoded_attributes = json_decode($product->attributes, true); // true = массив
    @endphp

    @if(is_array($decoded_attributes) && count($decoded_attributes) > 0)
        <div class="row">
            <div class="col-12">
                <div class="properties bg-light">
                    @foreach($decoded_attributes as $key => $attributes)
                        <div class="d-flex justify-content-between mt-2 mb-2 order">
                            <div class="property-name">{{$key}}</div>
                            @if(is_array($attributes))
                                <div class="flex-container">
                                    @foreach($attributes as $attribute)
                                        <div class="button-value" data-name_properties="{{$key}}"
                                             data-attribute="{{$attribute}}">{{$attribute}}</div>
                                    @endforeach
                                </div>
                            @else
                                <div class="property-value">{{$attributes}}</div>
                            @endif
                        </div>
                        <hr class="divider">
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endif



<!-- Модальное окно с предложением выбрать аттрибут -->
<div id="alertModal" class="modal fade" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="alertModalLabel">Выберите аттрибут</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="properties bg-light" id="propertiesContainer">
                            <!-- Здесь данные будут добавляться через JavaScript -->
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Готова</button>
            </div>
        </div>
    </div>
</div>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".button-value").forEach(button => {
                button.addEventListener("click", function () {
                    let group = this.getAttribute("data-name_properties"); // Получаем имя группы
                    // Убираем "active" только у кнопок из той же группы
                    document.querySelectorAll(`.button-value[data-name_properties="${group}"]`)
                        .forEach(btn => btn.classList.remove("active"));

                    this.classList.add("active");
                });
            });
        });
    </script>


    <!-- Дополнительные стили -->
    <style>
        #alertModal .modal-dialog {
            margin-top: 100px; /* Установи нужный отступ сверху */
        }

        .btn-secondary {
            background-color: #212529; /* Изменение цвета фона */
            color: white; /* Цвет текста */
        }


        .flex-container {
            display: flex; /* Элементы будут располагаться по горизонтали */
            justify-content: flex-start; /* Элементы выравниваются по левому краю контейнера */
            margin: 0; /* Убираем большие отступы, чтобы элементы не сдвигались */
            padding: 0;
            width: 50%; /* Контейнер растягивается по ширине доступного пространства */
            flex-wrap: wrap; /* Элементы переносятся на следующую строку, если не хватает места */
        }


        .flex-container div {
            margin: 1px; /* Отступы между элементами */
            flex-grow: 0; /* Элементы не растягиваются */
            flex-shrink: 0; /* Элементы не сжимаются */
            flex-basis: auto; /* Элементы занимают только необходимое пространство */
            text-align: right;
            font-size: 0.85rem;
            color: #303030;
            font-weight: bold;
        }

        .button-value {
            display: inline-flex; /* Чтобы элемент вел себя как кнопка */
            align-items: center; /* Вертикальное выравнивание содержимого */
            justify-content: center; /* Горизонтальное выравнивание содержимого */
            padding: 3px 10px; /* Отступы для создания эффекта кнопки */
            border: 1px solid black; /* Черная рамка толщиной 3 пикселя */
            border-radius: 4px; /* Закругленные углы */
            cursor: pointer; /* Курсор указывает на интерактивный элемент */
            transition: background-color 0.3s ease; /* Плавное изменение цвета фона при наведении */
        }



        .button-value.active {
            background-color: black;
            color: white;
        }

        /* Стили для имени свойства */
        .property-name {
            flex-basis: 50%;
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: bold;
        }

        /* Стили для значения свойства */
        .property-value {
            flex-basis: 50%;
            text-align: right;
            font-size: 0.85rem;
            color: #303030;
            font-weight: bold;
        }

        /* Разделительная линия */
        .divider {
            border-color: #ddd;
            margin: 5px 0;
        }

        .properties {
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .properties div {
            display: flex;
            justify-content: flex-start; /* Выравнивание контента по левому краю */
            align-items: center;
        }

        @media (max-width: 1000px) {
            .properties div > div {
                margin-bottom: 10px;
                text-align: left;
            }
        }

    </style>
