<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\Validator;

class ProductVideosRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'videos' => ['required_without_all:video,video_urls', 'nullable', 'array', 'max:5'],
            'videos.*' => ['file', 'mimes:mp4,webm,mov,m4v', 'max:51200'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm,mov,m4v', 'max:51200'],
            'video_urls' => ['required_without_all:video,videos', 'nullable', 'array', 'max:5'],
            'video_urls.*' => ['string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'videos.required_without_all' => 'Загрузите видео в videos/video или передайте video_urls.',
            'videos.array' => 'Поле videos должно быть массивом файлов.',
            'videos.max' => 'Можно передать не более 5 видео за один запрос.',
            'videos.*.mimes' => 'Видео должно быть MP4, WEBM или MOV.',
            'videos.*.max' => 'Размер видео не должен превышать 50 МБ.',
            'video.mimes' => 'Видео должно быть MP4, WEBM или MOV.',
            'video.max' => 'Размер видео не должен превышать 50 МБ.',
            'video_urls.required_without_all' => 'Загрузите видео или передайте ссылки в video_urls.',
            'video_urls.*.string' => 'Ссылка на видео должна быть строкой.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $count = count((array) $this->input('videos', []))
                + ($this->file('video') ? 1 : 0)
                + count((array) $this->input('video_urls', []));
            if ($count > 5) {
                $validator->errors()->add('videos', 'У товара может быть не более 5 видео.');
            }
        });
    }
}
