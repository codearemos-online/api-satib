<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . optional($this->route('user'))->id,
            'role_id' => 'required|exists:roles,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('default.name.required'),
            'email.required' => __('default.email.required'),
            'email.email' => __('default.email.email'),
            'email.unique' => __('default.email.unique'),
            'name.max' => __('default.name.max'),
            'name.string' => __('default.name.string'),
            'role_id.required' => __('default.role_id.required'),
            'role_id.exists' => __('default.role_id.exists'),
        ];
    }
}
