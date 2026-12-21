<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // khách và thành viên đều được đặt hàng
    }

    public function rules(): array
    {
        return [
            'shipping_recipient' => ['required', 'string', 'max:150'],
            'shipping_phone'     => ['required', 'string', 'regex:/^0\d{9,10}$/'],
            'shipping_address'   => ['required', 'string', 'max:500'],
            'payment_method'     => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'promo_code'         => ['nullable', 'string', 'max:50'],
            'note'               => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_recipient.required' => 'Vui lòng nhập tên người nhận.',
            'shipping_phone.required'     => 'Vui lòng nhập số điện thoại.',
            'shipping_phone.regex'        => 'Số điện thoại phải bắt đầu bằng 0 và có 10-11 chữ số.',
            'shipping_address.required'   => 'Vui lòng nhập địa chỉ giao hàng.',
            'payment_method.required'     => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in'           => 'Phương thức thanh toán không hợp lệ.',
            'items.required'              => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.min'                   => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.*.variant_id.exists'   => 'Biến thể sản phẩm không tồn tại.',
            'items.*.quantity.min'        => 'Số lượng sản phẩm tối thiểu là 1.',
        ];
    }
}
