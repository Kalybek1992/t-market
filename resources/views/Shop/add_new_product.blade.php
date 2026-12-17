@extends('main')

@section('title', 'Добавить товар — ' . $user_shop->shop_name . ' | T-MARKET')
@section('meta_description', 'Кабинет продавца T-MARKET: добавление нового товара с фотографиями, ценой и характеристиками.')
@section('robots', 'noindex, nofollow')

@section('content')

    <h2 class="pt-5 pb-1">
        <i class="bi bi-shop"></i> {{$user_shop->shop_name}}
    </h2>

    <div class="container mt-4">
        <div class="card p-4">
            <h4 class="mb-3"><i class="bi bi-folder-plus"></i> Добавить товар</h4>

            <form class="row g-3">

                <div class="col-md-12">
                    <h6 class="form-label">Имя товара</h6>
                    <input type="text" class="form-control" id="productName" placeholder="Введите имя товара"
                           maxlength="40">
                </div>

                <div class="col-md-12">
                    <h6 class="form-label">Описание товара</h6>
                    <textarea class="form-control" id="productDescription" rows="3" placeholder="Введите описание"
                              maxlength="400"></textarea>
                </div>


                <div class="col-md-4">
                    <h6 class="form-label">Цена товара</h6>
                    <input type="number" class="form-control" id="productPrice" placeholder="Введите цену" min="1">
                </div>

                <div class="col-md-4">
                    <h6 class="form-label">Количество</h6>
                    <input type="number" class="form-control" id="productQuantity" placeholder="Введите количество"
                           min="1">
                </div>


                <div class="col-md-4">
                    <h6 class="form-label">Рейтинг товара</h6>
                    <input type="number" class="form-control" id="rating" placeholder="Введите рейтинг товара" min="1"
                           max="5">
                </div>


                <div class="col-md-4">
                    <h6 class="form-label">Основная категория</h6>
                    <select class="form-select" id="category1" onchange="updateCategory2()">
                        <option selected value="">Выберите категорию...</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <h6 class="form-label">Подкатегория</h6>
                    <select class="form-select" id="category2" onchange="updateCategory3()" disabled>
                        <option selected value="">Выберите подкатегорию...</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <h6 class="form-label">Тип</h6>
                    <select class="form-select" id="category3" disabled>
                        <option selected value="">(Не обязательно) Выберите тип...</option>
                    </select>
                </div>


                <div class="col-12">
                    <h6>Атрибуты (не обязательно, выборочные атрибуты пример "XL-L")</h6>
                    <div id="attributes" class="mb-3">
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="text" class="form-control attributeName" placeholder="Имя атрибута">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control attributeValue"
                                       placeholder="Значение атрибута (Выборочные атрибуты через ( - )">
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-dark" onclick="addAttribute()">Еще атрибут</button>
                </div>

                <div class="col-12">
                    <h6>Изображение товара</h6>
                    <div id="images" class="mb-3">
                        <div class="mb-2">
                            <input type="file" class="form-control" accept=".jpg, .jpeg, .png">
                        </div>
                    </div>
                    <button type="button" class="btn btn-dark" onclick="addImage()">Еще изображение</button>
                </div>

                <div class="col-12">
                    <h6>Видео товара</h6>
                    <div id="video" class="mb-3">
                        <div class="mb-2">
                            <input type="file" class="form-control" accept=".mp4, .webm, .mov">
                        </div>
                    </div>
                </div>



                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-warning">Сохранить товар</button>
                </div>

            </form>
        </div>
    </div>

    <div class="modal fade" id="myModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Заголовок модального окна</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <p>Здесь идет основной текст модального окна</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <a type="button" id="productPage" class="btn btn-primary" target="_blank">Перейти на страницу товара</a>
                </div>
            </div>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            let categoriesData = [];

            async function fetchCategories() {
                try {
                    const response = await fetch("/products/categories");
                    categoriesData = await response.json();
                    populateCategory1();
                } catch (error) {
                    console.error("Ошибка загрузки категорий:", error);
                }
            }

            function populateCategory1() {
                const category1 = document.getElementById("category1");
                category1.innerHTML = "<option value=''>Выберите категорию...</option>";
                categoriesData.forEach(category => {
                    let option = document.createElement("option");
                    option.value = category.id;
                    option.textContent = category.name;
                    category1.appendChild(option);
                });
            }

            function updateCategory2() {
                const category1 = document.getElementById("category1").value;
                const category2 = document.getElementById("category2");
                category2.innerHTML = "<option value=''>Выберите подкатегорию...</option>";
                category2.disabled = !category1;

                if (category1) {
                    const selectedCategory = categoriesData.find(cat => cat.id == category1);
                    selectedCategory.subcategories.forEach(subcat => {
                        let option = document.createElement("option");
                        option.value = subcat.id;
                        option.textContent = subcat.name;
                        category2.appendChild(option);
                    });
                }

                document.getElementById("category3").innerHTML = "<option value=''>Выберите тип...</option>";
                document.getElementById("category3").disabled = true;
            }

            function updateCategory3() {
                const category2 = document.getElementById("category2").value;
                const category3 = document.getElementById("category3");
                category3.innerHTML = "<option value=''>Выберите тип...</option>";
                category3.disabled = !category2;

                if (category2) {
                    const selectedCategory = categoriesData
                        .flatMap(cat => cat.subcategories)
                        .find(subcat => subcat.id == category2);
                    selectedCategory.types.forEach(type => {
                        let option = document.createElement("option");
                        option.value = type.id;
                        option.textContent = type.name;
                        category3.appendChild(option);
                    });
                }
            }

            fetchCategories();

            function addAttribute() {
                let container = document.getElementById('attributes');
                let div = document.createElement('div');
                div.classList.add('row', 'g-2', 'mb-2');
                div.innerHTML = `
            <div class="col-md-6">
                <input type="text" class="form-control attributeName" placeholder="Имя атрибута">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control attributeValue" placeholder="Значение атрибута (Выборочные атрибуты через ( , )">
            </div>
        `;
                container.appendChild(div);
            }

            function addImage() {
                let container = document.getElementById('images');
                let div = document.createElement('div');
                div.classList.add('mb-2');
                div.innerHTML = `<input type="file" class="form-control" accept="image/*">`;
                container.appendChild(div);
            }

            document.querySelector("form").addEventListener("submit", function (event) {
                event.preventDefault();

                const formData = new FormData();

                formData.append("productName", document.getElementById("productName").value);
                formData.append("productDescription", document.getElementById("productDescription").value);
                formData.append("productPrice", document.getElementById("productPrice").value);
                formData.append("productQuantity", document.getElementById("productQuantity").value);
                formData.append("productRating", document.getElementById("rating").value);
                formData.append("category1", document.getElementById("category1").value);
                formData.append("category2", document.getElementById("category2").value);
                formData.append("category3", document.getElementById("category3").value);
                const myModal = new bootstrap.Modal(document.getElementById('myModal'));
                const productPage = document.getElementById('productPage');

                myModal._element.addEventListener('hidden.bs.modal', () => {
                    location.reload();
                });

                // Атрибуты
                const attributes = [];
                document.querySelectorAll(".attributeName").forEach((nameInput, index) => {
                    const valueInput = document.querySelectorAll(".attributeValue")[index];
                    if (nameInput.value.trim() && valueInput.value.trim()) {
                        attributes.push({ [nameInput.value.trim()]: valueInput.value.trim() });
                    }
                });
                formData.append("attributes", JSON.stringify(attributes));

                // Картинки
                document.querySelectorAll("#images input[type='file']").forEach((input, index) => {
                    if (input.files.length > 0) {
                        formData.append(`images[${index}]`, input.files[0]);
                    }
                });

                // Видео (одно)
                const videoInput = document.querySelector('#video input[type="file"]');

                if (videoInput && videoInput.files && videoInput.files.length > 0) {
                    formData.append('video', videoInput.files[0]);
                }

                fetch('/shop/addProduct', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`Ошибка HTTP: ${response.status} ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            productPage.href = data.product_url || ('/product/' + data.product_id);
                            myModal.show();
                        } else {
                            throw new Error(`Ошибка сервера: ${data.message || 'Неизвестная ошибка'}`);
                        }
                    })
                    .catch(error => alert(`Ошибка загрузки: ${error.message}`));

            });


            window.updateCategory2 = updateCategory2;
            window.updateCategory3 = updateCategory3;
            window.addAttribute = addAttribute;
            window.addImage = addImage;
        });
    </script>


@endsection
