<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Concerns\ValidatesBannerPayload;
use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    use ValidatesBannerPayload;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->bannerRules(false);
    }

    public function messages(): array
    {
        return $this->bannerMessages();
    }
}
