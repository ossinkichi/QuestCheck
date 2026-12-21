<?php

namespace App\Http\Requests\User;

use App\DTOs\User\LoginUserDTO;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class LoginRequest extends FormRequest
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
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ];
    }

    #[Override]
    public function messages()
    {
        return parent::messages();
    }

    public function toDTO()
    {
        return new LoginUserDTO(
            $this->input('email'),
            $this->input('password')
        );
    }
}
