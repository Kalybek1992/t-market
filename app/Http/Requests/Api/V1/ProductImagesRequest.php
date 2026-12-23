<?php

namespace App\Http\Requests\Api\V1;

class ProductImagesRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'images' => ['required_without:image_urls', 'nullable', 'array', 'min:1', 'max:10'],
            'images.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'image_urls' => ['required_without:images', 'nullable', 'array', 'min:1', 'max:10'],
            'image_urls.*' => ['string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.required_without' => 'Загрузите хотя бы одно изображение или передайте image_urls.',
            'images.array' => 'Поле images должно быть массивом файлов.',
            'images.max' => 'Можно передать не более 10 изображений за один запрос.',
            'images.*.mimes' => 'Изображение должно быть JPG, PNG, WEBP или GIF.',
            'images.*.max' => 'Размер изображения не должен превышать 5 МБ.',
            'image_urls.required_without' => 'Передайте изображения в images или ссылки в image_urls.',
            'image_urls.*.string' => 'Ссылка на изображение должна быть строкой.',
        ];
    }
}
