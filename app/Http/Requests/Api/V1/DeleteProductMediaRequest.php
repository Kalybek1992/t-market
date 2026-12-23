<?php

namespace App\Http\Requests\Api\V1;

class DeleteProductMediaRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'Укажите ссылку на изображение или видео для удаления.',
        ];
    }
}
