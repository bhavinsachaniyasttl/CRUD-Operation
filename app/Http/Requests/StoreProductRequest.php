<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     * return $this->user()?->can('create-products') ?? false;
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
     * Define validation rules for creating a product
     * - name: Required, string, max 150 characters
     * - description: Optional, string type
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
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
            'name.required' => 'Product name is required',
            'name.max' => 'Product name cannot exceed 150 characters',
        ];
    }
}
