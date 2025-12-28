<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductBrandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization logic if needed
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20'],
            'supplier_id' => ['nullable', 'integer', 'exists:cs_suppliers,id'],
            'sequence' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp,bmp,ico', 'max:10240'],
            'release date' => ['nullable', 'date'],
            'release time' => ['nullable', 'date_format:H:i:s'],
            'is_active' => ['required', 'boolean'],
            'created_by' => ['nullable', 'integer'],
            'updated_by' => ['nullable', 'integer'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name must not exceed 100 characters.',
            'slug.required' => 'The slug field is required.',
            'slug.string' => 'The slug must be a string.',
            'slug.max' => 'The slug must not exceed 100 characters.',
            'slug.alpha_dash' => 'The slug may only contain letters, numbers, dashes, and underscores.',
            'slug.unique' => 'The slug has already been taken.',
            'code.required' => 'The code field is required.',
            'code.string' => 'The code must be a string.',
            'code.max' => 'The code must not exceed 20 characters.',
            'supplier_id.required' => 'The supplier id field is required.',
            'supplier_id.integer' => 'The supplier id must be an integer.',
            'supplier_id.exists' => 'The selected supplier id is invalid or does not exist in cs suppliers.',
            'sequence.required' => 'The sequence field is required.',
            'sequence.numeric' => 'The sequence must be a number.',
            'sequence.regex' => 'The sequence must be a valid decimal number.',
            'image.required' => 'The image field is required.',
            'image.image' => 'The image must be a valid image.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, GIF, SVG, WEBP, BMP, or ICO file.',
            'image.max' => 'The image must not exceed 10MB.',
            'release date.required' => 'The release date field is required.',
            'release date.date' => 'The release date must be a valid date.',
            'release time.required' => 'The release time field is required.',
            'release time.string' => 'The release time must be a string.',
            'is_active.required' => 'The is active field is required.',
            'is_active.boolean' => 'The is active must be true or false.',
            'created_by.required' => 'The created by field is required.',
            'created_by.integer' => 'The created by must be an integer.',
            'updated_by.required' => 'The updated by field is required.',
            'updated_by.integer' => 'The updated by must be an integer.',
        ];
    }
}
