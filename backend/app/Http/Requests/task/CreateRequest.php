<?php

namespace App\Http\Requests\task;

use App\DTOs\CreateTaskDTO;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CreateRequest extends FormRequest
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
            'title' => 'string|min:5|required',
            'description' => 'string|min:8|nullable',
            'creator' => 'required|string|exists:users,id',
            'repeat' => 'boolean|sometimes',
            'period' => 'string|nullable',
        ];
    }

    #[Override]
    public function messages()
    {
        return parent::messages();
    }

    public function toDTO()
    {
        return new CreateTaskDTO(
            $this->input('title'),
            $this->input('description'),
            $this->input('creator'),
            $this->input('repeat'),
            $this->input('period'),
        );
    }
}
