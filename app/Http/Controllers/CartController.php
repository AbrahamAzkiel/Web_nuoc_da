<?php

namespace App\Http\Controllers;

use App\Actions\Cart;
use App\Helpers\Breadcrumbs;
use App\Models\Product;
use App\Repositories\CartRepository;
use App\Services\SessionOrderHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Hiển thị giỏ hàng và tiếp nhận thêm, sửa hoặc xóa sản phẩm trong giỏ. */
class CartController extends Controller
{
    /** Đọc nội dung giỏ từ cookie và dựng trang giỏ hàng. */
    public function index(
        Request $request,
        Breadcrumbs $breadcrumbs,
        CartRepository $cartRepository,
        SessionOrderHistory $orderHistory
    ): View {
        $breadcrumbs->add(__('Cart'));
        $items = $cartRepository->getItems($request);
        $quantities = collect($items)->mapWithKeys(fn (array $item) => [$item['id'] => $item['quantity']]);

        return view('TrangChu.pages.storefront.GioHang', [
            'title' => __('My cart'),
            'breadcrumbs' => $breadcrumbs->crumbs(),
            'cartProducts' => $cartRepository->getProducts($request),
            'quantities' => $quantities,
            'trackedOrders' => $orderHistory->forCurrentSession($request),
        ]);
    }

    /** Thêm sản phẩm vào giỏ; trả JSON cho yêu cầu bất đồng bộ hoặc chuyển đến giỏ. */
    public function store(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'slug' => 'required|string',
            'quantity' => 'sometimes|integer|min:1|max:99',
        ]);

        $product = Product::where('slug', $data['slug'])->firstOrFail();
        $payload = $cart->add($product, $request, (int) ($data['quantity'] ?? 1));

        return $request->expectsJson()
            ? response()->json(['success' => true, ...$payload])
            : redirect()->route('cart');
    }

    /** Cập nhật số lượng sản phẩm; số lượng 0 được xử lý như xóa khỏi giỏ. */
    public function update(Product $product, Request $request, Cart $cart)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $payload = $cart->setQuantity($product, $request, (int) $data['quantity']);

        return $request->expectsJson()
            ? response()->json(['success' => true, ...$payload])
            : redirect()->route('cart');
    }

    /** Xóa sản phẩm khỏi giỏ hàng và trả kết quả theo kiểu yêu cầu của trình duyệt. */
    public function destroy(Product $product, Request $request, Cart $cart)
    {
        $payload = $cart->remove($product, $request);

        return $request->expectsJson()
            ? response()->json(['success' => true, ...$payload])
            : redirect()->route('cart');
    }
}
