<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * Input: None
     * Output: bool - Authorization status
     * 
     * Logic:
     * Return true to allow all users (customize based on your auth requirements)
     * You can add role-based checks here, e.g.:
     * return $this->user()?->can('update-products') ?? false;
     */
    public function authorize(): bool
    {
        return true; // Changed from false to allow requests
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * Input: None
     * Output: array - Validation rules
     * 
     * Logic:
     * Define validation rules for updating a product
     * - 'sometimes' means the field is optional in the request
     * - Only provided fields will be validated and updated
     * - name: Optional, string, max 150 characters
     * - description: Optional, nullable, string type
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:150',
            'description' => 'sometimes|nullable|string',
        ];
    }

    /**
     * Get custom error messages for validation
     * 
     * Input: None
     * Output: array - Custom error messages
     * 
     * Logic: Provide user-friendly validation error messages
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.max' => 'Product name cannot exceed 150 characters',
        ];
    }
}
