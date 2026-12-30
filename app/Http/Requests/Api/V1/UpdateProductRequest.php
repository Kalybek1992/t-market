<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Api\V1\Concerns\ValidatesProductPayload;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends ApiFormRequest
{
    use ValidatesProductPayload;

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'max:20000'],
            'description_ky' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'processing_days' => ['sometimes', 'nullable', 'integer', 'between:1,30'],
            'delivery_min_days' => ['sometimes', 'nullable', 'integer', 'between:1,60'],
            'delivery_max_days' => ['sometimes', 'nullable', 'integer', 'between:1,60'],
            'sale_price' => ['sometimes', 'nullable', 'numeric', 'min:0.01'],
            'sale_starts_at' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'sale_ends_at' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000000'],
            'status' => ['sometimes', 'required', 'string', 'in:active,blocked'],
            'sort_order' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:1000000000'],
            'category_id' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
                Rule::exists('product_categories', 'id')->where(fn ($query) => $query->where('status', 1)),
            ],
            'subcategory_id' => ['sometimes', 'required', 'integer', 'min:1', Rule::exists('subcategories', 'id')],
            'type_id' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'characteristics' => ['sometimes', 'nullable', 'array'],
            'variants' => ['sometimes', 'nullable', 'array'],
            'attributes' => ['sometimes', 'nullable', 'array'],
            'rating' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название товара не может быть пустым.',
            'name.max' => 'Название товара не должно превышать 255 символов.',
            'description.required' => 'Описание товара не может быть пустым.',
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
            'rating.min' => 'Рейтинг не может быть меньше 0.',
            'rating.max' => 'Рейтинг не может быть больше 5.',
            'status.in' => 'Статус должен быть active или blocked.',
            'sort_order.integer' => 'Порядок сортировки должен быть целым числом.',
            'sort_order.min' => 'Порядок сортировки не может быть отрицательным.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $shop = $this->attributes->get('api_shop') ?? \App\Project\Models\UserShop::$user_shop;
            $productId = (int) $this->route('product');
            $existing = null;

            if (is_object($shop) && $productId > 0) {
                $existing = DB::table('products')
                    ->where('id', $productId)
                    ->where('shop_id', (int) $shop->id)
                    ->where('deleted_at', 0)
                    ->first();
            }

            $this->validateProductRelations($validator, $existing);
            $this->validateProductAttributesPayload($validator);

            $salePrice = $this->input('sale_price', $existing->sale_price ?? null);
            $regularPrice = $this->input('price', $existing->price ?? null);
            if ($salePrice !== null && $salePrice !== '' && $regularPrice !== null && (float) $salePrice >= (float) $regularPrice) {
                $validator->errors()->add('sale_price', 'Акционная цена должна быть ниже обычной цены.');
            }
            if ($this->filled('sale_starts_at') && $this->filled('sale_ends_at') && (int) $this->input('sale_ends_at') < (int) $this->input('sale_starts_at')) {
                $validator->errors()->add('sale_ends_at', 'Дата окончания должна быть позже даты начала акции.');
            }

            $deliveryInput = $this->all();
            if ($productId > 0 && (array_key_exists('delivery_min_days', $deliveryInput) || array_key_exists('delivery_max_days', $deliveryInput))) {
                $currentDelivery = DB::table('product_delivery_periods')->where('product_id', $productId)->first();
                $deliveryMin = array_key_exists('delivery_min_days', $deliveryInput) && $deliveryInput['delivery_min_days'] !== null && $deliveryInput['delivery_min_days'] !== ''
                    ? (int) $deliveryInput['delivery_min_days']
                    : (int) ($currentDelivery->min_days ?? 2);
                $deliveryMax = array_key_exists('delivery_max_days', $deliveryInput) && $deliveryInput['delivery_max_days'] !== null && $deliveryInput['delivery_max_days'] !== ''
                    ? (int) $deliveryInput['delivery_max_days']
                    : (int) ($currentDelivery->max_days ?? 7);
                if ($deliveryMin > $deliveryMax) {
                    $validator->errors()->add('delivery_max_days', 'Максимальный срок доставки не может быть меньше минимального.');
                }
            }
        });
    }
}
