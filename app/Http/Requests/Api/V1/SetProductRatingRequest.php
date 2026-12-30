<?php

namespace App\Http\Requests\Api\V1;

class SetProductRatingRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Укажите рейтинг товара.',
            'rating.numeric' => 'Рейтинг должен быть числом.',
            'rating.min' => 'Рейтинг не может быть меньше 0.',
            'rating.max' => 'Рейтинг не может быть больше 5.',
        ];
    }
}
