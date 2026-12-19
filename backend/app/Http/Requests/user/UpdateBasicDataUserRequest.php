<?php

namespace App\Http\Requests\user;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateBasicDataUserRequest extends FormRequest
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
            'id' => 'required|exists:users,id',
            'name' => 'string|min:3',
            'nick' => 'string|min:3|sometimes',
            'email' => 'email|unique:users,email|string'
        ];
    }

    #[Override]
    public function messages()
    {
        return parent::messages();
    }

    public function toDTO()
    {
        $this->input('id');
        $this->input('name');
        $this->input('nick');
        $this->input('email');
    }
}
