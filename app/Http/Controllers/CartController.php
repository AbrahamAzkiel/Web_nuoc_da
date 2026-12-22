<?php

namespace App\Http\Controllers;

use App\Actions\Cart;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Product;
use App\Repositories\CartRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request, CartRepository $cart): JsonResponse|View
    {
        $summary = $cart->summary($request);

        if ($this->expectsJson($request)) {
            return response()->json($summary);
        }

        return view('cart.index', ['cart' => $summary]);
    }

    public function store(
        StoreCartItemRequest $request,
        Cart $cart,
        CartRepository $repository,
    ): JsonResponse|RedirectResponse {
        $data = $request->validated();
        $product = Product::query()->findOrFail($data['product_id']);
        $variant = $product->variants()->whereKey($data['variant_id'])->firstOrFail();
        $items = $cart->add($request, $product, $variant, $data['quantity'] ?? 1);
        $summary = $repository->summaryFor($items);

        if (! $this->expectsJson($request)) {
            return redirect()->route('cart.index')->with('status', 'Đã thêm sản phẩm vào giỏ hàng.');
        }

        return response()->json([
            'cartItems' => array_map(
                fn (array $line): array => [
                    'id' => $line['variant_id'],
                    'product_id' => $line['product_id'],
                    'variant_id' => $line['variant_id'],
                    'quantity' => $line['quantity'],
                ],
                array_values($items),
            ),
            'cartCount' => $summary['count'],
            'cart' => $summary,
        ]);
    }

    public function update(
        UpdateCartItemRequest $request,
        Product $product,
        Cart $cart,
        CartRepository $repository,
    ): JsonResponse|RedirectResponse {
        $data = $request->validated();
        $variant = $product->variants()->whereKey($data['variant_id'])->firstOrFail();
        $items = $cart->setQuantity($request, $product, $variant, $data['quantity']);
        $summary = $repository->summaryFor($items);

        if (! $this->expectsJson($request)) {
            return redirect()->route('cart.index')->with('status', 'Đã cập nhật giỏ hàng.');
        }

        return response()->json([
            'cartItems' => array_map(
                fn (array $line): array => [
                    'id' => $line['variant_id'],
                    'product_id' => $line['product_id'],
                    'variant_id' => $line['variant_id'],
                    'quantity' => $line['quantity'],
                ],
                array_values($items),
            ),
            'cartCount' => $summary['count'],
            'cart' => $summary,
        ]);
    }

    public function destroy(
        Request $request,
        int $product,
        Cart $cart,
        CartRepository $repository,
    ): JsonResponse|RedirectResponse {
        $data = $request->validate(['variant_id' => ['required', 'integer', 'min:1']]);
        $items = $cart->remove($request, $product, (int) $data['variant_id']);
        $summary = $repository->summaryFor($items);

        if (! $this->expectsJson($request)) {
            return redirect()->route('cart.index')->with('status', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        return response()->json([
            'cartItems' => array_map(
                fn (array $line): array => [
                    'id' => $line['variant_id'],
                    'product_id' => $line['product_id'],
                    'variant_id' => $line['variant_id'],
                    'quantity' => $line['quantity'],
                ],
                array_values($items),
            ),
            'cartCount' => $summary['count'],
            'cart' => $summary,
        ]);
    }

    private function expectsJson(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }
}
