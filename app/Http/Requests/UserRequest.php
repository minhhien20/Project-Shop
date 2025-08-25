<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $userId = Auth::id();
        if ($this->isMethod('post') && !$this->route('id')) {
            $passwordRule = 'required|string|min:6|confirmed';
        } else {
            $passwordRule = 'nullable|string|min:6';
        }

        return [
            'name' => 'required|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => $passwordRule,
            'avatar' => 'nullable|image|max:2048',
            'address' => 'required',
            'id_country' => 'required|exists:countries,id',
            'level' => 'required|in:0,1',
        ];
    }
    public function messages()
    {
        return [
            'required' => ':attribute: Không được để trống',
            'max' => ':attribute: Không được quá ký tự',
            'email.email' => ':attribute: Email sai định dạng',
            'email.unique' => ':attribute: Email này dã được sử dụng',
        ];
    }

    protected function prepareForValidation()
    {
        $user = Auth::user();

        $this->merge([
            'email' => $this->email ?? $user->email,
            'level' => $this->level ?? $user->level,
        ]);

    }
}
