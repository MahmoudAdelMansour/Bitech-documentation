<?php

namespace App\Domains\Documentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'example_request' => 'nullable|string',
            'example_resource' => 'nullable|string',
            'type' => 'nullable|string|in:GET,POST,PUT,DELETE,PATCH',
            'header' => 'nullable|string',
            'base_url' => 'nullable|string|url',
            'status' => 'nullable|string|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'base_url.url' => 'The base URL must be a valid URL.',
            'type.in' => 'The type must be one of: GET, POST, PUT, DELETE, PATCH.',
        ];
    }
}
