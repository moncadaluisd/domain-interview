<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDomainRequest extends FormRequest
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
        $id = request('id');
        
        return [
            'domain' => [
                'required',
                'string',
                'max:255',
                'unique:domains,id,' . $id,
                'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9][a-z0-9-]{0,61}[a-z0-9]$/i'
            ]
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id.required' => 'The domain ID is required',
            'id.exists' => 'The domain ID does not exist',
            'domain.required' => 'The domain is required',
            'domain.string' => 'The domain must be a string',
            'domain.max' => 'The domain must be less than 255 characters',
            'domain.unique' => 'The domain already exists',
            'domain.url' => 'The domain must be a valid URL',
        ];
    }
}
