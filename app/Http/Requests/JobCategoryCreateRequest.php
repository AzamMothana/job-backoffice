<?php

namespace App\Http\Requests;

use Faker\Guesser\Name;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class JobCategoryCreateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255' , 'unique:jop_categories,name'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'The Category name field is required.',
            'name.unique' => 'The Category name has already been taken.',
            'name.max' => 'The Category name may not be greater than 255 characters.',
            'name.string' => 'The Category name must be a string.',
        ];
    }
}
