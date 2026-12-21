<?php

namespace App\Http\Requests\User;

use App\DTOs\User\UpdatePasswordDTO;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdatePasswordRequest extends FormRequest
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
            'id' => 'required|string|exists:users,id',
            'current_password' => 'required|string|min:8',
            'newPassword' => 'required|string|min:8|confirmed',
            'newPassword_confirmation' => 'required|string|min:8',
        ];
    }

    #[Override]
    public function messages()
    {
        return parent::messages();
    }

    public function toDTO()
    {
        return new UpdatePasswordDTO(
            $this->input('id'),
            $this->input('current_password'),
            $this->input('newPassword')
        );
    }
}
