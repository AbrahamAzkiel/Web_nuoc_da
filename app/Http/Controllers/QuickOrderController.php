<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\QuickOrder;
use App\Mail\DonHangNhanh;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Nhận yêu cầu đặt đá nhanh từ biểu mẫu trên trang chủ và gửi email cho cửa hàng. */
class QuickOrderController extends Controller
{
    /** Kiểm tra và lưu yêu cầu trước; email lỗi không làm mất đơn đã lưu. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'ice_type' => ['required', 'string', 'exists:categories,slug'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.string' => 'Họ và tên không hợp lệ.',
            'name.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.string' => 'Số điện thoại không hợp lệ.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'address.string' => 'Địa chỉ giao hàng không hợp lệ.',
            'address.max' => 'Địa chỉ giao hàng không được vượt quá 500 ký tự.',
            'ice_type.required' => 'Vui lòng chọn loại đá.',
            'ice_type.string' => 'Loại đá không hợp lệ.',
            'ice_type.exists' => 'Loại đá đã chọn không tồn tại.',
            'quantity.required' => 'Vui lòng nhập số lượng.',
            'quantity.integer' => 'Số lượng phải là số nguyên.',
            'quantity.min' => 'Số lượng phải ít nhất là 1.',
            'quantity.max' => 'Số lượng không được vượt quá 999.',
        ]);

        $order = QuickOrder::create($data);
        $recipient = config('ice_shop.order_email');

        if ($recipient && class_exists(DonHangNhanh::class)) {
            $category = Category::findBySlug($data['ice_type']);
            try {
                Mail::to($recipient)->send(new DonHangNhanh([
                    ...$order->only(['name', 'phone', 'address', 'quantity']),
                    'ice_name' => $category?->name ?? $data['ice_type'],
                ]));
            } catch (Throwable $exception) {
                Log::warning('Unable to send quick order notification email.', [
                    'quick_order_id' => $order->id,
                    'exception' => $exception,
                ]);
            }
        }

        $success = 'Yêu cầu đặt hàng đã được gửi. Chúng tôi sẽ liên hệ với bạn sớm.';
        return redirect()->route('home')->with(['success' => $success, 'status' => $success]);
    }
}
