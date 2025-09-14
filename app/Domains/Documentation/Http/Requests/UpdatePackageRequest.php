<?php

namespace App\Domains\Documentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('package'); // adjust to your route parameter name

        return [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'slug' => 'required|string|unique:packages,slug,' . $id,
            'limited' => 'required',
            'is_active' => 'required|in:1,0',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The package name is required.',
            'name.string' => 'The package name must be a valid string.',
            'name.max' => 'The package name may not be greater than 100 characters.',

            'description.required' => 'The description is required.',
            'description.string' => 'The description must be a valid string.',

            'slug.required' => 'The slug is required.',
            'slug.unique' => 'The slug has already been taken, please choose another one.',

            'limited.required' => 'The request limit is required.',

            'is_active.required' => 'The package status is required.',
            'is_active.in' => 'The status must be either active or inactive.',

            'price.required' => 'The price is required.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be at least 0.',
        ];
    }
}
