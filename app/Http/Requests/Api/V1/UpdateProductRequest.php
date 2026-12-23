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
            'quantity' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000000'],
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
            'category_id.required' => 'Укажите категорию товара.',
            'category_id.exists' => 'Выбранная категория не найдена или отключена.',
            'subcategory_id.required' => 'Укажите подкатегорию товара.',
            'subcategory_id.exists' => 'Выбранная подкатегория не найдена.',
            'rating.min' => 'Рейтинг не может быть меньше 0.',
            'rating.max' => 'Рейтинг не может быть больше 5.',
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
        });
    }
}
