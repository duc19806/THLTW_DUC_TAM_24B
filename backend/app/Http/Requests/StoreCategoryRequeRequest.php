<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // quyền đã do middleware kiểm tra
    }

    protected function prepareForValidation(): void{
        
        $this->merge([
            'slug' => Str::slug($this->input('slug', $this->input('name'))),
        ]);
    }
    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'exists:categories,id',Rule::notIn([$id])],
            'name' => ['required','string', 'max:150'],
            'slug' => ['required','string', 'max:170',
                         Rule::unique('categories', 'slug')->ignore($id)],
             'sort_order'  => ['sometimes', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'status'      => ['sometimes', Rule::in(['active', 'hidden'])],   
        ];
    }
     public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'brand_id.required'    => 'Vui lòng chọn thương hiệu.',
            'brand_id.exists'      => 'Thương hiệu không tồn tại.',
            'name.required'        => 'Vui lòng nhập tên sản phẩm.',
            'name.max'             => 'Tên sản phẩm tối đa 255 ký tự.',
            'slug.unique'          => 'Slug sản phẩm đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'price.numeric'        => 'Giá sản phẩm phải là số.',
            'price.min'            => 'Giá sản phẩm không được nhỏ hơn 0.',
        ];
    }
}
///