# Reviews & Rating API T-MARKET — v1

API для чтения отзывов, начального наполнения отзывов/рейтингов и управления рейтингом товара. Реальные отзывы покупателей из личного кабинета (`user_id` заполнен) через API не изменяются и не удаляются — для них остаётся обычный UI-сценарий из заказа со статусом «В пункте выдачи» / «Получен».

## Публичное чтение

### `GET /api/v1/products/{product}/reviews`

Query-параметры:

| Параметр | Тип | Описание |
|---|---|---|
| `page` | integer ≥1 | Страница, по умолчанию 1 |
| `per_page` | integer 1–100 | Размер страницы, по умолчанию 20 |
| `rating` | integer 1–5 | Фильтр по числу звёзд |
| `sort` | `new`, `oldest`, `rating_desc`, `rating_asc`, `likes_desc` | Сортировка |

Ответ:

```json
{
  "data": [
    {
      "id": 1450,
      "product_id": 1,
      "user_id": null,
      "order_id": null,
      "author_name": "Айбек Т.",
      "rating": 5,
      "text": "Товар пришёл вовремя...",
      "base_likes": 12,
      "base_dislikes": 0,
      "likes": 12,
      "dislikes": 0,
      "is_demo": false,
      "seeded": true,
      "created_at": "2026-12-29T10:00:00+00:00",
      "updated_at": "2026-12-29T10:00:00+00:00"
    }
  ],
  "meta": {"current_page": 1, "per_page": 20, "total": 4, "last_page": 1, "from": 1, "to": 4},
  "summary": {
    "reviews_count": 4,
    "average": 5,
    "rating": 5,
    "breakdown": {"5": {"count": 4, "percent": 100}, "4": {"count": 0, "percent": 0}}
  }
}
```

## Управление отзывами и рейтингом (Bearer-токен продавца)

Методы требуют `api.auth` + `api.shop` + `api.product` (товар принадлежит магазину продавца, не удалён).

### `POST /api/v1/products/{product}/reviews` — создать отзыв для начального наполнения

| Поле | Тип | Обязательно | Ограничения |
|---|---|---|---|
| `author_name` | string | нет | до 100 символов; по умолчанию «Покупатель» |
| `rating` | integer | да | 1–5 звёзд |
| `text` | string | да | 5–1000 символов |
| `created_at` | date/ISO/timestamp | нет | дата отзыва; по умолчанию сейчас |
| `base_likes`, `base_dislikes` | integer | нет | 0–1 000 000 (стартовые голоса) |

Созданный отзыв получает `user_id = null`, `seeded = true`; средний рейтинг товара в `product_ratings` пересчитывается автоматически по всем отзывам товара. Ответ `201`: `{"message":"Отзыв создан.","data":{...},"summary":{...}}`.

```bash
curl -X POST https://tmarket.kg/api/v1/products/1/reviews \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"author_name":"Айбек Т.","rating":5,"text":"Отличный товар, доставка вовремя.","created_at":"2026-12-20T10:00:00Z","base_likes":4}'
```

### `PATCH|PUT /api/v1/products/{product}/reviews/{review}` — изменить seeded-отзыв

Те же поля, все необязательные (`sometimes`). Для отзыва с `user_id` (оставлен покупателем через сайт) вернётся `403`.

### `DELETE /api/v1/products/{product}/reviews/{review}` — удалить seeded-отзыв

Удаляет отзыв и связанные комментарии/голоса, пересчитывает рейтинг. Для отзыва с `user_id` — `403`.

### `PUT /api/v1/products/{product}/rating` — установить рейтинг напрямую

```bash
curl -X PUT https://tmarket.kg/api/v1/products/1/rating \
  -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"rating":4.75}'
```

`rating` — число 0…5. Ответ `200`: `{"message":"Рейтинг товара обновлён.","data":{"product_id":1,"rating":4.75},"summary":{...}}`. Также рейтинг можно передавать при создании/обновлении товара полем `rating` (см. `products.md`).

> Примечание: создание/обновление/удаление отзыва через API пересчитывает `product_ratings` как среднее всех отзывов товара, поэтому после массового наполнения отзывами отдельный вызов `/rating` обычно не нужен.
