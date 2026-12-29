<?php

namespace App\Http\Controllers;

use App\Actions\Cart;
use App\Mail\DonHangNhanh;
use App\Repositories\CartRepository;
use App\Services\IceShopOrderService;
use App\Services\SessionOrderHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

/** Xác nhận đơn hàng từ các sản phẩm và số lượng đã có trong giỏ. */
class CartCheckoutController extends Controller
{
    public function create(Request $request, CartRepository $cartRepository): View|RedirectResponse
    {
        $orderItems = $cartRepository->getOrderItems($request);
        if ($orderItems->isEmpty()) {
            return redirect()->route('cart')->withErrors([
                'cart' => 'Giỏ hàng đang trống, vui lòng thêm sản phẩm trước khi đặt hàng.',
            ]);
        }

        return view('TrangChu.pages.storefront.DatHangGioHang', [
            'title' => 'Xác nhận đặt hàng',
            'orderItems' => $orderItems,
        ]);
    }

    public function store(
        Request $request,
        CartRepository $cartRepository,
        Cart $cart,
        IceShopOrderService $orders,
        SessionOrderHistory $orderHistory
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $orderItems = $cartRepository->getOrderItems($request);
        if ($orderItems->isEmpty()) {
            return redirect()->route('cart')->withErrors([
                'cart' => 'Giỏ hàng đang trống, vui lòng thêm sản phẩm trước khi đặt hàng.',
            ]);
        }

        $recipient = config('ice_shop.order_email');
        if (! $recipient) {
            throw new RuntimeException('ICE_ORDER_EMAIL is not configured.');
        }

        $items = $orderItems->map(function (array $item): array {
            $product = $item['product'];
            $unitPrice = (float) ($product->sale_price ?? $product->price ?? 0);

            return [
                'name' => (string) $product->name,
                'sku' => (string) $product->sku,
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $item['quantity'],
            ];
        })->all();

        $order = $orders->createCartOrder($data, $orderItems);
        $orderHistory->remember($request, $order);

        Mail::to($recipient)->send(new DonHangNhanh([
            ...$data,
            'items' => $items,
            'total' => (float) $order->total,
            'order_id' => $order->id,
        ]));

        $cart->clear();

        return redirect()->route('cart')->with(
            'status',
            'Yêu cầu đặt hàng đã được gửi. Chúng tôi sẽ liên hệ với bạn sớm.'
        );
    }
}
