<?php

namespace App\Http\Requests\Flat;

use Illuminate\Foundation\Http\FormRequest;

class StoreFlatRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'building_id' => 'required|exists:buildings,id',
            'number' => 'required|string',
            'tenant_id' => 'nullable|exists:users,id'
        ];
    }
}
