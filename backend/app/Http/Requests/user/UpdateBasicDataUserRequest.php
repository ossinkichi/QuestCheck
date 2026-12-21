<?php

namespace App\Http\Requests\User;

use App\DTOs\User\UpdateBasicDataUserDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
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
            'name' => 'required|string|min:3',
            'nick' => 'string|min:3|sometimes',
            'email' => 'required|email',
            Rule::unique('users', 'email')->ignore($this->input('id')),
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
        return new UpdateBasicDataUserDto(
            $this->input('id'),
            $this->input('name'),
            $this->input('nick'),
            $this->input('email'),
            $this->input('password'),
        );
    }
}
