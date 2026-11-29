<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // quyền đã do middleware kiểm tra
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'max:150'],
            'slug'      => ['required', 'unique:categories,slug'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ];
    }
}