<?php

namespace App\Http\Requests\Concerns;

use App\Project\Services\BannerService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

trait ValidatesBannerPayload
{
    protected function prepareForValidation(): void
    {
        foreach (['starts_at', 'ends_at'] as $field) {
            $value = $this->input($field);
            if ($value !== null && $value !== '' && is_numeric($value)) {
                $this->merge([$field => Carbon::createFromTimestamp((int) $value)->toIso8601String()]);
            }
        }
    }

    protected function bannerRules(bool $updating): array
    {
        $required = $updating ? ['sometimes', 'required'] : ['required'];

        return [
            'placement' => $updating
                ? ['sometimes', 'required', Rule::in(BannerService::PLACEMENTS)]
                : ['required', Rule::in(BannerService::PLACEMENTS)],
            'code' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-\s]+$/'],
            'template' => ['nullable', Rule::in(BannerService::MAIN_TEMPLATES)],
            'theme' => ['nullable', Rule::in(BannerService::THEMES)],
            'label' => ['nullable', 'string', 'max:255'],
            'kicker' => ['nullable', 'string', 'max:255'],
            'title' => $updating ? ['sometimes', 'required', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'accent' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:5000'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'cta_url' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', Rule::in(BannerService::ICONS)],
            'span' => ['nullable', 'integer', Rule::in([2, 3])],
            'image_desktop' => ['nullable', 'string', 'max:500'],
            'image_mobile' => ['nullable', 'string', 'max:500'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'image_desktop_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:5120'],
            'image_mobile_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'remove_image_desktop' => ['nullable', 'boolean'],
            'remove_image_mobile' => ['nullable', 'boolean'],
        ];
    }

    protected function bannerMessages(): array
    {
        return [
            'placement.required' => 'Выберите место показа баннера.',
            'placement.in' => 'Место показа должно быть main или inline.',
            'title.required' => 'Укажите заголовок баннера.',
            'title.max' => 'Заголовок не должен превышать 255 символов.',
            'template.in' => 'Выберите допустимый шаблон главного баннера.',
            'theme.in' => 'Выберите допустимую цветовую тему.',
            'icon.in' => 'Выберите иконку из списка.',
            'span.in' => 'Ширина внутреннего баннера должна быть 2 или 3 колонки.',
            'image_desktop_file.mimes' => 'Изображение должно быть JPG, PNG, WEBP, GIF или SVG.',
            'image_desktop_file.max' => 'Размер изображения не должен превышать 5 МБ.',
            'image_mobile_file.mimes' => 'Изображение должно быть JPG, PNG, WEBP, GIF или SVG.',
            'image_mobile_file.max' => 'Размер изображения не должен превышать 5 МБ.',
            'ends_at.after_or_equal' => 'Дата окончания показа не может быть раньше даты начала.',
            'code.regex' => 'Код баннера может содержать только латинские буквы, цифры, дефис и подчёркивание.',
        ];
    }
}
