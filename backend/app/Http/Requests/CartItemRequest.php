<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Thêm mới (POST) mới cần product_id; sửa số lượng (PUT) chỉ gửi quantity
            'product_id' => [$this->isMethod('post') ? 'required' : 'prohibited', 'integer'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required'   => 'Vui lòng chọn sản phẩm.',
            'product_id.prohibited' => 'Không được đổi sản phẩm của dòng giỏ hàng.',
            'quantity.required'     => 'Vui lòng nhập số lượng.',
            'quantity.min'          => 'Số lượng tối thiểu là 1.',
            'quantity.max'          => 'Số lượng tối đa là 100.',
        ];
    }
}