<?php

namespace App\Http\Requests\Building;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuildingRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Policy checks are handled in Controller via Service/Policy
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'address' => 'required|string',
        ];
    }
}
