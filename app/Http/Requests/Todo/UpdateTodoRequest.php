<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTodoRequest extends FormRequest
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
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:255'],
            'status'       => ['sometimes', 'in:pending,done'],
            'priority'     => ['sometimes', 'in:low,medium,high'],
            'due_date'     => ['nullable', 'date', 'after_or_equal:today'],
            'category_id'  => ['required', Rule::exists('categories', 'id')->where('user_id', $this->user()->id), ]
        ];
    }
}
