<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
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
        // Khi SỬA: route có {brand} -> lấy id để bỏ qua chính nó
        // Khi THÊM: không có {brand} -> $id = null
        $id = $this->route('brand')?->id;

        return [
            'name'       => ['required', 'string', 'max:150'],
            'slug'       => ['required', 'string', 'max:170',
                             Rule::unique('brands', 'slug')->ignore($id)],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'status'     => ['sometimes', Rule::in(['active', 'hidden'])],
        ];
    }

    // Thông báo lỗi tiếng Việt
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên thương hiệu.',
            'name.max'      => 'Tên thương hiệu tối đa 150 ký tự.',
            'slug.unique'   => 'Slug đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'status.in'     => 'Trạng thái chỉ nhận active hoặc hidden.',
        ];
    }
}
