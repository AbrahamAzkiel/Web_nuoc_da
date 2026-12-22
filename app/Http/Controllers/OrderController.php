<?php

namespace App\Http\Controllers;

use App\Actions\Cart;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Repositories\CartRepository;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout(Request $request, CartRepository $cart): View
    {
        $checkoutToken = $request->session()->get('checkout_token');

        if (! is_string($checkoutToken)) {
            $checkoutToken = (string) Str::uuid();
            $request->session()->put('checkout_token', $checkoutToken);
        }

        return view('orders.checkout', [
            'cart' => $cart->summary($request),
            'checkoutToken' => $checkoutToken,
        ]);
    }

    public function store(
        CheckoutRequest $request,
        OrderService $orders,
        Cart $cart,
    ): JsonResponse|RedirectResponse {
        $order = $orders->checkout(
            $request->user(),
            $request->validated(),
            $request,
        );
        $cart->clear();

        if (! $this->expectsJson($request)) {
            $request->session()->forget('checkout_token');

            return redirect()
                ->route('checkout.success')
                ->with('checkout_confirmation', ['orderCode' => $order->order_code]);
        }

        return response()->json(['data' => $order->load('items')], $order->wasRecentlyCreated ? 201 : 200);
    }

    public function confirmation(Request $request): View|RedirectResponse
    {
        $confirmation = $request->session()->pull('checkout_confirmation');

        if (! is_array($confirmation) || ! isset($confirmation['orderCode'])) {
            return redirect()->route('home');
        }

        return view('orders.confirmation', $confirmation);
    }

    public function index(Request $request): JsonResponse|View
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(12);

        if (! $this->expectsJson($request)) {
            return view('orders.index', ['orders' => $orders]);
        }

        return response()->json($orders);
    }

    public function show(Request $request, Order $order): JsonResponse|View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if (! $this->expectsJson($request)) {
            return view('orders.show', ['order' => $order->load('items')]);
        }

        return response()->json(['data' => $order->load('items')]);
    }

    private function expectsJson(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }
}
