<?php

namespace App\Http\Requests\Bill;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'flat_id' => 'required|exists:flats,id',
            'bill_category_id' => 'required|exists:bill_categories,id',
            'amount' => 'required|numeric',
            'month' => 'required|string',
            'year' => 'required|integer',
            'status' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\BillStatus::class)],
        ];
    }
}
