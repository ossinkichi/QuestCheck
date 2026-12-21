<?php

namespace App\Http\Requests\User;

use App\DTOs\User\UpdateNickDTO;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateNickRequest extends FormRequest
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
            'nick' => 'required|string',
            'password' => 'required|string|min:8'
        ];
    }

    #[Override]
    public function messages()
    {
        return parent::messages();
    }

    public function toDto(): UpdateNickDTO
    {
        return new UpdateNickDTO(
            $this->input('id'),
            $this->input('nick'),
            $this->input('password'),
        );
    }
}
