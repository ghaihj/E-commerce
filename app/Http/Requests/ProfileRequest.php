<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'full_name' => 'required|string|max:110',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|mimes:jpg,jpeg,png|max:5048',
        ];
    }
}
