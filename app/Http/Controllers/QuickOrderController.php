<?php

namespace App\Http\Controllers;

use App\Mail\DonHangNhanh;
use App\Models\Category;
use App\Services\IceShopOrderService;
use App\Services\SessionOrderHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

/** Nhận yêu cầu đặt đá nhanh từ biểu mẫu trên trang chủ và gửi email cho cửa hàng. */
class QuickOrderController extends Controller
{
    /** Kiểm tra thông tin đặt hàng, đổi mã loại đá thành tên và gửi nội dung email. */
    public function store(Request $request, IceShopOrderService $orders, SessionOrderHistory $orderHistory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'ice_type' => ['required', 'string', 'exists:categories,slug'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $recipient = config('ice_shop.order_email');
        if (! $recipient) {
            throw new RuntimeException('ICE_ORDER_EMAIL is not configured.');
        }

        $category = Category::findBySlug($data['ice_type']);
        if (! $category) {
            abort(404);
        }

        $order = $orders->createQuickOrder($data, $category);
        $orderHistory->remember($request, $order);

        Mail::to($recipient)->send(new DonHangNhanh([
            ...$data,
            'ice_name' => $category->name,
            'order_id' => $order->id,
        ]));

        return redirect()->route('cart')->with('status', 'Yêu cầu đặt hàng đã được gửi. Chúng tôi sẽ liên hệ với bạn sớm.');
    }
}
