<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Carbon;

class StoreReviewRequest extends ApiFormRequest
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
            'author_name' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:5', 'max:1000'],
            'created_at' => ['nullable', 'date'],
            'base_likes' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'base_dislikes' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_name.max' => 'Имя автора не должно превышать 100 символов.',
            'rating.required' => 'Поставьте оценку от 1 до 5 звёзд.',
            'rating.integer' => 'Оценка должна быть целым числом от 1 до 5.',
            'rating.min' => 'Оценка не может быть меньше 1 звезды.',
            'rating.max' => 'Оценка не может быть больше 5 звёзд.',
            'text.required' => 'Напишите текст отзыва.',
            'text.min' => 'Текст отзыва должен содержать минимум 5 символов.',
            'text.max' => 'Текст отзыва не должен превышать 1000 символов.',
            'created_at.date' => 'Укажите корректную дату отзыва.',
        ];
    }
}
