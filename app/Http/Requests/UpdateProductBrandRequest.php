<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductBrandRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', 'sometimes'],
            'code' => ['sometimes', 'string', 'max:20'],
            'supplier_id' => ['nullable', 'integer', 'exists:cs_suppliers,id'],
            'sequence' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'image' => ['nullable', 'sometimes', 'file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp,bmp,ico', 'max:10240'],
            'release date' => ['nullable', 'date'],
            'release time' => ['nullable', 'date_format:H:i:s'],
            'is_active' => ['sometimes', 'boolean'],
            'updated_by' => ['nullable', 'integer'],
            'updated_at' => ['nullable', 'date'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.sometimes' => 'The name field is sometimes required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name must not exceed 100 characters.',
            'slug.required' => 'The slug field is required.',
            'slug.sometimes' => 'The slug field is sometimes required.',
            'slug.string' => 'The slug must be a string.',
            'slug.max' => 'The slug must not exceed 100 characters.',
            'slug.alpha_dash' => 'The slug may only contain letters, numbers, dashes, and underscores.',
            'slug.unique' => 'The slug has already been taken.',
            'code.required' => 'The code field is required.',
            'code.sometimes' => 'The code field is sometimes required.',
            'code.string' => 'The code must be a string.',
            'code.max' => 'The code must not exceed 20 characters.',
            'supplier_id.required' => 'The supplier id field is required.',
            'supplier_id.sometimes' => 'The supplier id field is sometimes required.',
            'supplier_id.integer' => 'The supplier id must be an integer.',
            'supplier_id.exists' => 'The selected supplier id is invalid or does not exist in cs suppliers.',
            'sequence.required' => 'The sequence field is required.',
            'sequence.sometimes' => 'The sequence field is sometimes required.',
            'sequence.numeric' => 'The sequence must be a number.',
            'sequence.regex' => 'The sequence must be a valid decimal number.',
            'image.required' => 'The image field is required.',
            'image.sometimes' => 'The image field is sometimes required.',
            'image.image' => 'The image must be a valid image.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, GIF, SVG, WEBP, BMP, or ICO file.',
            'image.max' => 'The image must not exceed 10MB.',
            'release date.required' => 'The release date field is required.',
            'release date.sometimes' => 'The release date field is sometimes required.',
            'release date.date' => 'The release date must be a valid date.',
            'release time.required' => 'The release time field is required.',
            'release time.sometimes' => 'The release time field is sometimes required.',
            'release time.string' => 'The release time must be a string.',
            'is_active.required' => 'The is active field is required.',
            'is_active.sometimes' => 'The is active field is sometimes required.',
            'is_active.boolean' => 'The is active must be true or false.',
            'updated_by.required' => 'The updated by field is required.',
            'updated_by.sometimes' => 'The updated by field is sometimes required.',
            'updated_by.integer' => 'The updated by must be an integer.',
            'updated_at.required' => 'The updated at field is required.',
            'updated_at.sometimes' => 'The updated at field is sometimes required.',
            'updated_at.date' => 'The updated at must be a valid date and time.',
        ];
    }
}
