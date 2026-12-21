<?php

namespace App\Http\Requests\User;

use App\DTOs\User\RegisterUserDto;
use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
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
            'name' => 'required|min:3|string',
            'nick' => 'sometimes|string|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|string|confirmed',
            'password_confirmation' => 'required|min:8|string'
        ];
    }

    public function messages(): array
    {
        return [
            'name' => ''
        ];
    }

    public function toDto(): RegisterUserDto
    {
        return new RegisterUserDto(
            $this->input('name'),
            $this->input('nick'),
            $this->input('email'),
            $this->input('password'),
            $this->input('password_confirmation'),
        );
    }
}
