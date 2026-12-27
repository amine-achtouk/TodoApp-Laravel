<?php

namespace App\Http\Requests\Index;

use App\Enums\TodoPriority;
use App\Enums\TodoStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexTodoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status'    => ['nullable', Rule::enum(TodoStatus::class)],
            'priority'  => ['nullable', Rule::enum(TodoPriority::class)],
            'search'    => ['nullable', 'string', 'max:100'],
            'page'      => ['nullable', 'integer', 'min:1' ]
        ];
    }
}
