<?php

namespace App\Http\Requests\Api\V1;

class ListProductsRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:active,blocked,archived,all'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'include_deleted' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Статус должен быть active, blocked, archived или all.',
            'per_page.max' => 'Максимум 100 товаров на страницу.',
        ];
    }
}
