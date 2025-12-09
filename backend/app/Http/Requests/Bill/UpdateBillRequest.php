<?php

namespace App\Http\Requests\Bill;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBillRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'amount' => 'numeric',
            'status' => [\Illuminate\Validation\Rule::enum(\App\Enums\BillStatus::class)],
        ];
    }
}
