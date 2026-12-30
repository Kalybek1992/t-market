<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Carbon;

class UpdateReviewRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $value = $this->input('created_at');
        if ($value !== null && $value !== '' && is_numeric($value)) {
            $this->merge(['created_at' => Carbon::createFromTimestamp((int) $value)->toIso8601String()]);
        }
    }

    public function rules(): array
    {
        return [
            'author_name' => ['sometimes', 'required', 'string', 'max:100'],
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'text' => ['sometimes', 'required', 'string', 'min:5', 'max:1000'],
            'created_at' => ['sometimes', 'nullable', 'date'],
            'base_likes' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:1000000'],
            'base_dislikes' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_name.required' => 'Имя автора не может быть пустым.',
            'author_name.max' => 'Имя автора не должно превышать 100 символов.',
            'rating.required' => 'Поставьте оценку от 1 до 5 звёзд.',
            'rating.integer' => 'Оценка должна быть целым числом от 1 до 5.',
            'rating.min' => 'Оценка не может быть меньше 1 звезды.',
            'rating.max' => 'Оценка не может быть больше 5 звёзд.',
            'text.required' => 'Текст отзыва не может быть пустым.',
            'text.min' => 'Текст отзыва должен содержать минимум 5 символов.',
            'text.max' => 'Текст отзыва не должен превышать 1000 символов.',
            'created_at.date' => 'Укажите корректную дату отзыва.',
        ];
    }
}
