# Product API T-MARKET — v1

REST API для управления товарами магазина: авторизация владельца магазина, категории, создание/редактирование товаров, загрузка и удаление фото/видео, блокировка/разблокировка, мягкое удаление и восстановление.

- **Базовый URL:** `http://localhost:8080/api/v1` (в production — `https://<ваш-домен>/api/v1`)
- **Формат:** JSON (`Accept: application/json`, `Content-Type: application/json`) кроме загрузки файлов — `multipart/form-data`.
- **Авторизация:** `Authorization: Bearer <token>`
- **CSRF:** для `/api/*` не требуется.

## Архитектура

- Маршруты: `routes/api.php` (подключается в `bootstrap/app.php` с префиксом `/api`).
- Контроллеры: `app/Http/Controllers/Api/V1/*`.
- Валидация: `app/Http/Requests/Api/V1/*` (наследуют `ApiFormRequest`, ошибки всегда JSON `422`).
- Middleware: `app/Http/Middleware/Api/*`:
  - `ForceJsonResponse` — принудительно JSON-ответы для API;
  - `api.auth` / `AuthenticateApi` — проверка Bearer-токена (`buyer_users.token`);
  - `api.shop` / `EnsureApiShop` — аккаунт должен быть продавцом (`account_type = seller`) и иметь магазин (`user_shop`);
  - `api.product` / `ResolveOwnedProduct` — товар существует, не удалён и принадлежит магазину текущего пользователя.
- Бизнес-логика и работа с файлами/БД: `app/Project/Services/ProductApiService.php`.
- Ресурс ответа: `app/Http/Resources/Api/V1/ProductResource.php`.

## Коды ответов и ошибки

| Код | Значение |
|---|---|
| `200` | Успех |
| `201` | Товар создан |
| `401` | Нет/неверный Bearer-токен или неверный телефон/пароль |
| `403` | Аккаунт не продавец или у него нет магазина |
| `404` | Товар не найден / чужой товар / неверный маршрут |
| `422` | Ошибка валидации или удаляемое медиа не найдено |
| `500` | Внутренняя ошибка |

Ошибка валидации:

```json
{
  "message": "Ошибка валидации.",
  "errors": {
    "name": ["Укажите название товара."],
    "images": ["Загрузите хотя бы одно изображение или передайте image_urls."]
  }
}
```

Ошибка авторизации/доступа:

```json
{"message": "Требуется авторизация. Передайте Bearer-токен в заголовке Authorization."}
```

## Авторизация

### `POST /auth/login`

Публичный. Вход по телефону и паролю покупателя/владельца магазина. Возвращает Bearer-токен (постоянный `buyer_users.token`).

Поля:

| Поле | Тип | Обязательно | Описание |
|---|---|---|---|
| `phone` | string | да | Телефон в любом формате, нормализуется до 9 цифр |
| `password` | string | да | Пароль, 6–100 символов |

```bash
curl -X POST http://localhost:8080/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"phone":"700000001","password":"password123"}'
```

Ответ `200`:

```json
{
  "message": "Вход выполнен.",
  "data": {
    "token": "7ecf6ef91bbd8f21cc34aa0b885fc2d6",
    "token_type": "Bearer",
    "user": {"id": 1, "name": "Азамат Осмонов", "phone": "700000001"},
    "shop": {"id": 1, "shop_name": "T-MARKET Официальный"}
  }
}
```

Если у пользователя нет магазина, `shop` будет `null` — товарные методы вернут `403`.

Ошибка: `401 {"message":"Неверный телефон или пароль."}`.

### `GET /auth/me`

Требует `api.auth` (Bearer). Возвращает текущего пользователя и его магазин (может быть `null`).

```bash
curl http://localhost:8080/api/v1/auth/me \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

## Категории

### `GET /categories`

Публичный. Дерево активных категорий → подкатегорий → типов товаров. Нужен для выбора `category_id`, `subcategory_id`, `type_id` при создании/обновлении товара.

Ответ `200`:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Электроника",
      "name_ru": "Электроника",
      "name_ky": "Электроника",
      "slug": "electronics",
      "subcategories": [
        {
          "id": 1,
          "name": "Смартфоны и гаджеты",
          "name_ky": "Смартфоны и гаджеты",
          "slug": "smartfony-i-gadzety",
          "types": [
            {"id": 1, "name": "Смартфон", "name_ky": "Смартфон", "slug": "smartfon"}
          ]
        }
      ]
    }
  ]
}
```

## Объект товара

```json
{
  "id": 565,
  "name": "API Test Product",
  "slug": "api-test-product",
  "description": "Описание товара",
  "description_ky": "Кыргызча сүрөттөмө",
  "price": 1234.5,
  "processing_days": null,
  "delivery_min_days": 2,
  "delivery_max_days": 7,
  "quantity": 7,
  "sort_order": 565,
  "status": "active",
  "is_active": true,
  "deleted": false,
  "deleted_at": null,
  "shop_id": 1,
  "category_id": 1,
  "subcategory_id": 1,
  "type_id": 1,
  "category": {"id": 1, "name": "Электроника", "name_ky": "Электроника", "slug": "electronics"},
  "subcategory": {"id": 1, "name": "Смартфоны и гаджеты", "name_ky": "...", "slug": "smartfony-i-gadzety"},
  "type": {"id": 1, "name": "Смартфон", "name_ky": "Смартфон", "slug": "smartfon"},
  "characteristics": {"Brand": "TestBrand", "Color": "Black"},
  "variants": {"Memory": ["64GB", "128GB"]},
  "images": [
    "http://localhost:8080/storage/file-products/xxx.jpg"
  ],
  "videos": [
    "http://localhost:8080/storage/file-products/yyy.mp4"
  ],
  "rating": 4.5,
  "created_at": "2026-12-23T03:41:42+00:00"
}
```

- `status`: `active` (можно купить) или `blocked` (скрыт с витрины).
- `deleted`: `true` для архивных товаров (после `DELETE`), они скрыты с витрины и из обычного списка API.
- **Характеристики** (`characteristics`) — объект «название → значение» (строка/число): бренд, цвет, гарантия, материал и т.п.
- **Выборочные параметры** (`variants`) — объект «название → массив вариантов»: память, размер, цвет корпуса и т.п. В БД оба типа хранятся в `product_attributes.attributes` (скаляр = характеристика, массив = выборочный параметр).
- **Совместимость:** в запросах можно передавать `attributes` (старый формат: скаляр → характеристика, массив → выборочный параметр). Если переданы `characteristics`/`variants`, они имеют приоритет. Ключи характеристик и выборочных параметров не должны совпадать.
- `images`/`videos` в ответе — абсолютные URL. В БД хранятся относительные пути (`/storage/...`, `/image/...`) или внешние URL.

## Список товаров магазина

### `GET /products`

Требует `api.auth` + `api.shop`. Возвращает только товары магазина текущего пользователя.

Query-параметры:

| Параметр | Тип | Описание |
|---|---|---|
| `q` | string (≤100) | Поиск по названию/описанию |
| `status` | `active`, `blocked`, `all` | Фильтр по статусу, по умолчанию `all` |
| `category_id` | integer | Фильтр по категории (`products.type_id`) |
| `include_deleted` | boolean | `1`/`true` — включить архивные (удалённые) товары |
| `page` | integer ≥1 | Страница, по умолчанию 1 |
| `per_page` | integer 1–100 | Размер страницы, по умолчанию 20 |

Ответ:

```json
{
  "data": [ /* массив объектов товара */ ],
  "meta": {
    "current_page": 1,
    "per_page": 20,
    "total": 47,
    "last_page": 3,
    "from": 1,
    "to": 20
  },
  "links": {}
}
```

```bash
curl "http://localhost:8080/api/v1/products?status=active&per_page=10&page=1" \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

## Создание товара

### `POST /products`

Требует `api.auth` + `api.shop`. `multipart/form-data` (файлы) или JSON (если передаются только `image_urls`/`video_urls`).

| Поле | Тип | Обязательно | Ограничения |
|---|---|---|---|
| `name` | string | да | до 255 символов; slug генерируется автоматически |
| `description` | string | да | до 20000 символов |
| `description_ky` | string | нет | до 20000 символов |
| `price` | number | да | > 0, до 9999999999.99 |
| `processing_days` | integer | нет | 1–30, срок обработки товара |
| `delivery_min_days` | integer | нет | 1–60, минимальный срок доставки; если не передавать пару, по умолчанию 2 |
| `delivery_max_days` | integer | нет | 1–60, максимальный срок доставки, не меньше `delivery_min_days`; по умолчанию 7 |
| `quantity` | integer | да | 0…1000000000 |
| `status` | string | нет | `active` (по умолчанию) или `blocked` |
| `sort_order` | integer | нет | порядок сортировки, по умолчанию равен `id` |
| `category_id` | integer | да | активная категория `product_categories.id` |
| `subcategory_id` | integer | да | подкатегория из выбранной категории |
| `type_id` | integer | нет | тип из выбранной подкатегории или `0` |
| `characteristics` | object | нет | `{"Brand":"Nova","Color":"Black"}`; значения непустые строки/числа |
| `variants` | object | нет | `{"Memory":["64GB","128GB"]}`; до 50 вариантов на параметр |
| `attributes` | object | нет | legacy-формат (см. выше) |
| `images` | file[] | да* | JPG/JPEG/PNG/WEBP/GIF, до 5 МБ каждое, до 10 всего |
| `image_urls` | string[] | да* | до 10 ссылок (локальный путь или http(s)) |
| `videos` | file[] | нет | MP4/WEBM/MOV/M4V, до 50 МБ каждое |
| `video` | file | нет | одно видео (альтернатива `videos[]`) |
| `video_urls` | string[] | нет | до 5 ссылок |
| `rating` | number | нет | 0…5, по умолчанию 0 |

\* Нужно передать хотя бы одно изображение: `images` или `image_urls`. Всего изображений не более 10, видео — не более 5.

Ответ `201`:

```json
{
  "message": "Товар создан.",
  "data": { /* объект товара */ }
}
```

Пример multipart-запроса:

```bash
curl -X POST http://localhost:8080/api/v1/products \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json" \
  -F "name=Nova Смартфон Classic 102" \
  -F "description=Современный смартфон с ярким экраном и хорошей автономностью." \
  -F "description_ky=Заманбап смартфон." \
  -F "price=18500" \
  -F "quantity=10" \
  -F "category_id=1" \
  -F "subcategory_id=1" \
  -F "type_id=1" \
  -F "characteristics[Бренд]=Nova" \
  -F "characteristics[Цвет]=Чёрный" \
  -F "characteristics[Гарантия]=12 месяцев" \
  -F "variants[Память][]=64 ГБ" \
  -F "variants[Память][]=128 ГБ" \
  -F "variants[Память][]=256 ГБ" \
  -F "images[]=@public/image/products/product-1.jpg" \
  -F "images[]=@public/image/products/product-2.jpg" \
  -F "videos[]=@public/videos/products/product-1.mp4"
```

Ошибки: `422` с `errors` по каждому полю (включая проверку принадлежности подкатегории категории, типа подкатегории, MIME-типов файлов и лимитов).

## Получение товара

### `GET /products/{id}`

Требует `api.auth` + `api.shop` + `api.product` (товар своего магазина, не удалён).

```bash
curl http://localhost:8080/api/v1/products/565 \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

Ответ `200`: `{"data": { ...объект товара... }}`. Чужой/несуществующий/удалённый товар → `404 {"message":"Товар не найден."}`.

## Обновление товара

### `PATCH /products/{id}` или `PUT /products/{id}`

Требует `api.auth` + `api.shop` + `api.product`. Передаются только изменяемые поля (для `PATCH`; `PUT` работает так же — обновляет переданные поля). Медиа обновляются отдельными эндпоинтами.

Принимаемые поля: `name`, `description`, `description_ky`, `price`, `quantity`, `status` (`active`/`blocked`), `sort_order`, `processing_days`, `delivery_min_days`, `delivery_max_days`, `category_id`, `subcategory_id`, `type_id`, `characteristics`, `variants`, `attributes`, `rating`.

Отзывы и управление рейтингом вынесены в отдельные эндпоинты — см. [`reviews.md`](reviews.md). Баннеры сайта — см. [`banners.md`](banners.md).

Особенности:
- При смене `name` slug пересчитывается автоматически и проверяется на уникальность.
- `delivery_min_days` и `delivery_max_days` задают срок доставки конкретного товара; в ответе и на странице товара используется эта пара. Если передать только одно из полей, сервер проверит итоговый диапазон и вернёт `422`, если максимум меньше минимума.
- При смене категории/подкатегории нужно передать согласованную `subcategory_id`; если `category_id`/`subcategory_id` меняются без `type_id`, тип сбрасывается в `0`.
- `characteristics` заменяет только блок характеристик, `variants` — только блок выборочных параметров; второй блок сохраняется. Пустой объект `{}` очищает соответствующий блок. Legacy `attributes` заменяет оба блока.
- Неизвестные/непереданные поля не меняются.

```bash
curl -X PATCH http://localhost:8080/api/v1/products/565 \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Nova Смартфон Classic 102 Pro",
    "price": 19900,
    "quantity": 12,
    "characteristics": {"Бренд": "Nova", "Цвет": "Синий"},
    "variants": {"Память": ["128 ГБ", "256 ГБ"]}
  }'
```

Ответ `200`: `{"message":"Товар обновлён.","data":{...}}`.

## Блокировка и разблокировка

### `POST /products/{id}/block`

Требует `api.auth` + `api.shop` + `api.product`. Ставит `status = 0`.

Товар:
- исчезает с витрины: главная, каталог, категории, поиск, подборки, магазин, похожие товары, страница товара (`404`);
- не добавляется в корзину и не оформляется в заказ;
- остаётся доступен в API владельцу (`GET /products` / `GET /products/{id}`) со статусом `blocked`.

```bash
curl -X POST http://localhost:8080/api/v1/products/565/block \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

Ответ `200`: `{"message":"Товар заблокирован.","data":{"status":"blocked","is_active":false,...}}`. Повторный вызов идемпотентен.

### `POST /products/{id}/unblock`

Возвращает `status = 1` (товар снова доступен на витрине и для заказа).

```bash
curl -X POST http://localhost:8080/api/v1/products/565/unblock \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

Ответ `200`: `{"message":"Товар разблокирован.","data":{"status":"active","is_active":true,...}}`.

## Удаление и восстановление (архив)

### `DELETE /products/{id}`

Требует `api.auth` + `api.shop` + `api.product`. Мягкое удаление: `status = 0`, `deleted_at = текущий timestamp`. Физически товар и его история не удаляются (заказы, отзывы, архивные данные сохраняются). Товар скрывается с витрины и из обычного списка API.

Ответ `200`: `{"message":"Товар удалён (архивирован).","data":{"deleted":true,"deleted_at":"...","status":"blocked",...}}`.

Повторный `DELETE` → `404`.

### `POST /products/{id}/restore`

Требует `api.auth` + `api.shop` (без `api.product`, т.к. товар уже в архиве). Возвращает товар: `deleted_at = 0`, `status = 1`.

```bash
curl -X POST http://localhost:8080/api/v1/products/565/restore \
  -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

Ответ `200`: `{"message":"Товар восстановлен.","data":{...}}`. Несуществующий/чужой товар → `404`.

## Работа с изображениями

### `POST /products/{id}/images` — добавить изображения

`multipart/form-data`: `images[]` (файлы) и/или `image_urls[]` (строки). Требует `api.auth` + `api.shop` + `api.product`.
Лимит: всего у товара не более 10 изображений; JPG/JPEG/PNG/WEBP/GIF до 5 МБ.

```bash
curl -X POST http://localhost:8080/api/v1/products/565/images \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -F "images[]=@public/image/products/product-3.jpg"
```

Ответ `200`: `{"message":"Изображения добавлены.","data":{...}}`.

### `PUT /products/{id}/images` — заменить все изображения

Тот же формат, что `POST`, но старые изображения заменяются новыми, а старые загруженные файлы `/storage/...` удаляются с диска.

Для `multipart/form-data` используйте `POST` с полем `_method=PUT` (ограничение PHP для PUT-файлов):

```bash
curl -X POST http://localhost:8080/api/v1/products/565/images \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -F "_method=PUT" \
  -F "images[]=@public/image/products/product-4.jpg"
```

Ответ `200`: `{"message":"Изображения обновлены.","data":{...}}`.

### `DELETE /products/{id}/images` — удалить изображение

Тело JSON: `{"url": "http://localhost:8080/storage/file-products/....jpg"}` (можно передать и относительный путь `/storage/...`).

```bash
curl -X DELETE http://localhost:8080/api/v1/products/565/images \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"url":"http://localhost:8080/storage/file-products/xxxx.jpg"}'
```

Ответ `200`: `{"message":"Изображение удалено.","data":{...}}`.
Если URL не найден у товара → `422` (`errors.url`). Удалённый загруженный файл `/storage/...` удаляется с диска; внешние URL и `/image/...` не трогаются.

## Работа с видео

### `POST /products/{id}/videos` — добавить видео

`multipart/form-data`: `videos[]` (несколько файлов), `video` (один файл) и/или `video_urls[]` (строки).
MP4/WEBM/MOV/M4V до 50 МБ; всего у товара не более 5 видео.

```bash
curl -X POST http://localhost:8080/api/v1/products/565/videos \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -F "videos[]=@public/videos/products/product-2.mp4"
```

Ответ `200`: `{"message":"Видео добавлено.","data":{...}}`.

### `PUT /products/{id}/videos` — заменить все видео

Аналогично `POST`; старые видео и их загруженные файлы `/storage/...` удаляются. Для multipart используйте `_method=PUT`:

```bash
curl -X POST http://localhost:8080/api/v1/products/565/videos \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -F "_method=PUT" \
  -F "video=@public/videos/products/product-3.mp4"
```

Ответ `200`: `{"message":"Видео обновлено.","data":{...}}`.

### `DELETE /products/{id}/videos` — удалить видео

Тело JSON: `{"url": "http://localhost:8080/storage/file-products/....mp4"}` или относительный путь.

```bash
curl -X DELETE http://localhost:8080/api/v1/products/565/videos \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"url":"http://localhost:8080/storage/file-products/xxxx.mp4"}'
```

Ответ `200`: `{"message":"Видео удалено.","data":{...}}`. Не найдено → `422` (`errors.url`).

## Влияние на витрину и заказы

- **Блокировка/архивирование:** товар исключается из всех публичных выборок (`ProductsLM`, главная, каталог, категории, поиск, подборки, магазины, похожие товары, избранное), страница `/product/{id}/...` отдаёт `404`, товар нельзя добавить в корзину и оформить заказ.
- **Восстановление/разблокировка:** товар возвращается на витрину.
- **Данные:** заказы, отзывы, комментарии и рейтинг не удаляются; архивный товар можно восстановить.

## Файлы

- Изображения и видео сохраняются на диске `public` в каталог `storage/app/public/file-products` и доступны по URL `/storage/file-products/...`.
- Публичный диск должен быть слинкован с `public/storage` (в Docker это делает `entrypoint` командой `php artisan storage:link`).
- При замене/удалении медиа файлы `/storage/...` удаляются с диска; внешние ссылки и старые пути `/image/...` не удаляются.
