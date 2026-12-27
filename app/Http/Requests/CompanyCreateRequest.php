<?php

namespace App\Http\Requests;

use Faker\Guesser\Name;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CompanyCreateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255' , 'unique:companies,name'],
            'address' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'url' , 'max:255'],

            //Owner Details
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'owner_password' => ['required', 'string', 'min:8'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'The Category name field is required.',
            'name.unique' => 'The Category name has already been taken.',
            'name.max' => 'The Category name may not be greater than 255 characters.',
            'name.string' => 'The Category name must be a string.',
            'address.required' => 'The address field is required.',
            'address.max' => 'The address may not be greater than 255 characters.',
            'address.string' => 'The address must be a string.',
            'industry.required' => 'The industry field is required.',
            'industry.max' => 'The industry may not be greater than 255 characters.',
            'industry.string' => 'The industry must be a string.',
            'website.url' => 'The website must be a valid URL.',
            'website.max' => 'The website may not be greater than 255 characters.',
            'website.string' => 'The website must be a string.',

            //Owner Details
            'owner_name.required' => 'The owner name field is required.',
            'owner_name.max' => 'The owner name may not be greater than 255 characters.',
            'owner_name.string' => 'The owner name must be a string.',
            'owner_email.required' => 'The owner email field is required.',
            'owner_email.email' => 'The owner email must be a valid email address.',
            'owner_email.max' => 'The owner email may not be greater than 255 characters.',
            'owner_email.unique' => 'The owner email has already been taken.',
            'owner_password.required' => 'The owner password field is required.',
            'owner_password.string' => 'The owner password must be a string.',
            'owner_password.min' => 'The owner password must be at least 8 characters.',
        ];
    }
}
