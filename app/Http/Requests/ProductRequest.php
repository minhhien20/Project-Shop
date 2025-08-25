<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'price' => 'required',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'sale_type' => 'required|in:0,1',
            'image' => 'nullable|image|max:2048',
            'profile' => 'nullable',
            'detail' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute: Không được để trống',
            'max' => ':attribute: Không được quá ký tự',
        ];
    }
}
