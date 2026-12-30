<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Api\V1\Concerns\ValidatesProductPayload;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreProductRequest extends ApiFormRequest
{
    use ValidatesProductPayload;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
            'description_ky' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'processing_days' => ['nullable', 'integer', 'between:1,30'],
            'delivery_min_days' => ['nullable', 'integer', 'between:1,60'],
            'delivery_max_days' => ['nullable', 'integer', 'between:1,60'],
            'sale_price' => ['nullable', 'numeric', 'min:0.01', 'lt:price'],
            'sale_starts_at' => ['nullable', 'integer', 'min:1'],
            'sale_ends_at' => ['nullable', 'integer', 'min:1', 'gte:sale_starts_at'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'status' => ['nullable', 'string', 'in:active,blocked'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'category_id' => [
                'required',
                'integer',
                'min:1',
                Rule::exists('product_categories', 'id')->where(fn ($query) => $query->where('status', 1)),
            ],
            'subcategory_id' => ['required', 'integer', 'min:1', Rule::exists('subcategories', 'id')],
            'type_id' => ['nullable', 'integer', 'min:0'],
            'characteristics' => ['nullable', 'array'],
            'variants' => ['nullable', 'array'],
            'attributes' => ['nullable', 'array'],
            'images' => ['required_without:image_urls', 'nullable', 'array', 'min:1', 'max:10'],
            'images.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'image_urls' => ['required_without:images', 'nullable', 'array', 'min:1', 'max:10'],
            'image_urls.*' => ['string', 'max:500'],
            'videos' => ['nullable', 'array', 'max:5'],
            'videos.*' => ['file', 'mimes:mp4,webm,mov,m4v', 'max:51200'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm,mov,m4v', 'max:51200'],
            'video_urls' => ['nullable', 'array', 'max:5'],
            'video_urls.*' => ['string', 'max:500'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return $this->productMessages();
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $this->validateProductRelations($validator);
            $this->validateProductAttributesPayload($validator);

            $imagesCount = count((array) $this->input('images', [])) + count((array) $this->input('image_urls', []));
            if ($imagesCount > 10) {
                $validator->errors()->add('images', 'У товара может быть не более 10 изображений.');
            }

            $videosCount = count((array) $this->input('videos', []))
                + ($this->file('video') ? 1 : 0)
                + count((array) $this->input('video_urls', []));
            if ($videosCount > 5) {
                $validator->errors()->add('videos', 'У товара может быть не более 5 видео.');
            }

            $deliveryMin = $this->input('delivery_min_days');
            $deliveryMax = $this->input('delivery_max_days');
            $hasMin = $deliveryMin !== null && $deliveryMin !== '';
            $hasMax = $deliveryMax !== null && $deliveryMax !== '';
            if ($hasMin xor $hasMax) {
                $validator->errors()->add('delivery_max_days', 'Укажите оба срока доставки: от и до.');
            } elseif ($hasMin && $hasMax && (int) $deliveryMin > (int) $deliveryMax) {
                $validator->errors()->add('delivery_max_days', 'Максимальный срок доставки не может быть меньше минимального.');
            }
        });
    }

    protected function productMessages(): array
    {
        return [
            'name.required' => 'Укажите название товара.',
            'name.max' => 'Название товара не должно превышать 255 символов.',
            'description.required' => 'Укажите описание товара.',
            'description.max' => 'Описание не должно превышать 20000 символов.',
            'price.required' => 'Укажите цену товара.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена должна быть больше нуля.',
            'quantity.required' => 'Укажите количество товара на складе.',
            'quantity.integer' => 'Количество должно быть целым числом.',
            'quantity.min' => 'Количество не может быть отрицательным.',
            'delivery_min_days.integer' => 'Минимальный срок доставки должен быть целым числом.',
            'delivery_min_days.between' => 'Минимальный срок доставки должен быть от 1 до 60 дней.',
            'delivery_max_days.integer' => 'Максимальный срок доставки должен быть целым числом.',
            'delivery_max_days.between' => 'Максимальный срок доставки должен быть от 1 до 60 дней.',
            'category_id.required' => 'Укажите категорию товара.',
            'category_id.exists' => 'Выбранная категория не найдена или отключена.',
            'subcategory_id.required' => 'Укажите подкатегорию товара.',
            'subcategory_id.exists' => 'Выбранная подкатегория не найдена.',
            'images.required_without' => 'Загрузите хотя бы одно изображение или передайте image_urls.',
            'images.max' => 'Можно загрузить не более 10 изображений.',
            'images.*.mimes' => 'Изображение должно быть JPG, PNG, WEBP или GIF.',
            'images.*.max' => 'Размер изображения не должен превышать 5 МБ.',
            'image_urls.required_without' => 'Передайте изображения в images или ссылки в image_urls.',
            'videos.*.mimes' => 'Видео должно быть MP4, WEBM или MOV.',
            'videos.*.max' => 'Размер видео не должен превышать 50 МБ.',
            'video.mimes' => 'Видео должно быть MP4, WEBM или MOV.',
            'video.max' => 'Размер видео не должен превышать 50 МБ.',
            'rating.min' => 'Рейтинг не может быть меньше 0.',
            'rating.max' => 'Рейтинг не может быть больше 5.',
            'status.in' => 'Статус должен быть active или blocked.',
            'sort_order.integer' => 'Порядок сортировки должен быть целым числом.',
            'sort_order.min' => 'Порядок сортировки не может быть отрицательным.',
        ];
    }
}
