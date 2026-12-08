<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NovaPostWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city_ref' => ['required', 'string', 'exists:np_cities,ref'],
            'query' => ['nullable', 'string', 'max:100'],
        ];
    }
}
