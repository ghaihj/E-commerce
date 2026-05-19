<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:110',
            'description' => 'required|string',
            'poster' => 'required|mimes:jpeg,jpg,png,svg|max:5048',
            'price' => 'required',
            'quantity' => 'nullable',
        ];
    }
}
