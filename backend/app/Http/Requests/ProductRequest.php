<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // quyền admin do middleware kiểm tra (Phần 2)
    }

    // Chạy TRƯỚC rules(): chuẩn hóa slug
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: (string) $this->input('name')),
        ]);
    }

    public function rules(): array
    {
        // Khi SỬA: route có {product} -> lấy id để bỏ qua chính nó
        // Khi THÊM: không có {product} -> $id = null
        $id = $this->route('product')?->id;

        return [
            'category_id'     => ['required', 'integer', 'exists:categories,id'],
            'brand_id'        => ['required', 'integer', 'exists:brands,id'],
            'name'            => ['required', 'string', 'max:255'],
            'slug'            => ['required', 'string', 'max:191',
                                  Rule::unique('products', 'slug')->ignore($id)],
            'description'     => ['nullable', 'string'],
            'specs'           => ['nullable', 'array'],
            'warranty_months' => ['sometimes', 'integer', 'min:0'],
            'price'           => ['required', 'numeric', 'min:0'],
            'status'          => ['sometimes', Rule::in(['active', 'hidden'])],
        ];
    }

    // Thông báo lỗi tiếng Việt
    public function messages(): array
    {
        return [
            'category_id.required'    => 'Vui lòng chọn danh mục.',
            'category_id.exists'      => 'Danh mục không tồn tại.',
            'brand_id.required'       => 'Vui lòng chọn thương hiệu.',
            'brand_id.exists'         => 'Thương hiệu không tồn tại.',
            'name.required'           => 'Vui lòng nhập tên sản phẩm.',
            'name.max'                => 'Tên sản phẩm tối đa 255 ký tự.',
            'slug.unique'             => 'Slug đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'warranty_months.integer' => 'Thời gian bảo hành phải là số nguyên.',
            'warranty_months.min'     => 'Thời gian bảo hành không được nhỏ hơn 0.',
            'price.required'          => 'Vui lòng nhập giá sản phẩm.',
            'price.numeric'           => 'Giá sản phẩm phải là số.',
            'price.min'               => 'Giá sản phẩm không được nhỏ hơn 0.',
            'status.in'               => 'Trạng thái chỉ nhận active hoặc hidden.',
        ];
    }
}
