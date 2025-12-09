<?php

namespace App\Http\Requests\BillCategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
        ];
    }
}
