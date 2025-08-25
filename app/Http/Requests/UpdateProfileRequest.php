<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'name'=>'required|max:50',
            'email' => 'required|email|unique:users,email,' . $this->user()->id,
            'password'=>'nullable',
            'phone'=>'nullable',
            'address'=>'nullable',
            'id_country'=>'nullable',
            'avatar' => 'nullable|max:1024',
            // 'avatar' => 'nullable|mimes:jpeg,png,jpg,gif|max:1024',
        ];
    }

    public function messages()
    {
        return[
            'required' => ':attribute: Không được để trống',
            'max' => ':attribute: Không được quá ký tự',
            'email.email' => ':attribute: Sai định dạng email',
            'avatar.max' => ':attribute: Kích thước ảnh quá lớn'
        ];
    }
}
