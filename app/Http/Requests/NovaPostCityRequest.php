<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NovaPostCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'query' => ['nullable', 'string', 'min:2', 'max:100'],
        ];
    }
}
