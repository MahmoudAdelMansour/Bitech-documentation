<?php

namespace App\Domains\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeveloperRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('developers')->ignore($this->developer),
            ],
            'password' => 'sometimes|string|min:6',
            'package_id' => 'nullable|integer|exists:packages,id',
        ];
    }
}
