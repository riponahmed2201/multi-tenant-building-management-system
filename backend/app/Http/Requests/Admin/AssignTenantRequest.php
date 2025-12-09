<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssignTenantRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->role === \App\Enums\UserRole::Admin;
    }

    public function rules()
    {
        return [
            'email' => 'required|email',
            'flat_id' => 'required|exists:flats,id',
        ];
    }
}
