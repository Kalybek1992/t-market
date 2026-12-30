# Banners API T-MARKET — v1

Баннеры хранятся в таблице `banners` (миграция `2026_12_30_000022_create_banners_table.php`) и управляются через админку продавца `/seller/banners` и REST API. При первом применении миграции в таблицу переносятся 4 главных баннера из `config/banners.php` и 4 внутренних баннера из `config/inline_banners.php`.

## Поля баннера

| Поле | Тип | Описание |
|---|---|---|
| `id` | integer | ID записи |
| `placement` | `main` \| `inline` | Главная карусель или внутренний баннер в ленте товаров |
| `code` | string | Уникальный код в пределах placement; используется в CSS/DOM |
| `template` | string\|null | Для `main`: `main`, `cargo`, `order`, `pickup`, `generic` |
| `theme` | `yellow` \| `green` \| `dark` \| `light` | Цветовая тема |
| `label` | string\|null | ARIA-подпись слайда |
| `kicker` | string\|null | Надзаголовок |
| `title` | string | Заголовок |
| `accent` | string\|null | Подстрока `title` для акцентной подсветки |
| `subtitle` | string\|null | Описание/подзаголовок |
| `cta_text` | string\|null | Текст кнопки |
| `cta_url` | string\|null | Ссылка кнопки (путь `/...` или `http(s)://...`) |
| `icon` | string\|null | Иконка внутреннего баннера (`truck`, `cart`, `tag`, …) |
| `span` | 2 \| 3 | Ширина внутреннего баннера в колонках сетки |
| `image_desktop`, `image_mobile`, `image_alt` | string\|null | Пути/URL изображений и alt-текст |
| `is_active` | boolean | Включён ли баннер |
| `is_visible` | boolean (read-only) | Активен и попадает в окно показа `starts_at`–`ends_at` |
| `sort_order` | integer | Порядок вывода (меньше — раньше) |
| `starts_at`, `ends_at` | ISO date\|null | Период показа (принимаются ISO-дата или Unix timestamp) |
| `created_at`, `updated_at` | ISO date\|null | Служебные даты |

## Публичные методы (без авторизации)

### `GET /api/v1/banners`

Query: `placement=main|inline` (необязательно). Возвращает только активные и видимые в текущий момент баннеры, отсортированные по `sort_order`, затем по `id`. Без `placement` сначала идут `main`, затем `inline`.

```bash
curl https://tmarket.kg/api/v1/banners?placement=main -H "Accept: application/json"
```

Ответ: `{"data":[{...}],"meta":{"count":4,"placement":"main"}}`.

### `GET /api/v1/banners/{id}`

Возвращает один видимый баннер или `404`.

## Управление (Bearer-токен продавца)

Требуется `Authorization: Bearer <token>` продавца (`api.auth` + `api.shop`).

### `GET /api/v1/banners/manage?placement=main|inline`

Все баннеры, включая выключенные и вне периода показа.

### `POST /api/v1/banners`

`multipart/form-data` или JSON. Обязательны `placement` и `title`. Остальные поля из таблицы выше. Для загрузки изображений можно передать `image_desktop_file` / `image_mobile_file` (JPG/PNG/WEBP/GIF/SVG до 5 МБ); файл сохраняется в `/storage/banners/...`. Для удаления загруженного изображения передайте `remove_image_desktop=1` / `remove_image_mobile=1` или пустое значение поля.

```bash
curl -X POST https://tmarket.kg/api/v1/banners \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"placement":"inline","title":"Распродажа","kicker":"Акция","theme":"green","icon":"tag","span":3,"cta_text":"В каталог","cta_url":"/catalog","is_active":true,"sort_order":5}'
```

Ответ `201`: `{"message":"Баннер создан.","data":{...}}`.

### `PUT|PATCH /api/v1/banners/{id}`

Обновляет переданные поля. Ответ `200`: `{"message":"Баннер обновлён.","data":{...}}`.

### `DELETE /api/v1/banners/{id}`

Удаляет баннер и загруженные через админку/API файлы из `/storage/banners/`. Ответ `200`: `{"message":"Баннер удалён."}`.

## Админка

`/seller/banners` (вход продавца) — список с фильтром по месту показа, создание, редактирование (включая загрузку изображений предпросмотром), удаление и управление порядком/периодом показа. Пункт «Баннеры» добавлен в навигацию панели продавца.
