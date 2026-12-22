<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Repositories\CartRepository;
use App\Support\PriceCalculator;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class OrderService
{
    public function __construct(
        private readonly CartRepository $cart,
        private readonly PriceCalculator $prices,
    ) {}

    public function checkout(?User $user, array $data, Request $request): Order
    {
        $recipient = config('ice_shop.order_email');
        $checkoutToken = $data['checkout_token'] ?? (string) Str::uuid();

        $existingOrder = Order::query()
            ->where('checkout_token', $checkoutToken)
            ->first();

        if ($existingOrder !== null) {
            return $existingOrder->load('items');
        }

        $cartItems = $this->cart->readItems($request);

        if ($cartItems === []) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        $customerName = $data['customer_name'] ?? $user?->name;
        $customerEmail = $data['customer_email'] ?? $user?->email;

        if (! is_string($customerName) || ! is_string($customerEmail)) {
            throw ValidationException::withMessages([
                'customer_name' => 'Vui lòng cung cấp thông tin người đặt hàng.',
            ]);
        }

        try {
            $order = DB::transaction(function () use ($cartItems, $user, $data, $checkoutToken, $customerName, $customerEmail): Order {
                $existingOrder = Order::query()
                    ->where('checkout_token', $checkoutToken)
                    ->lockForUpdate()
                    ->first();

                if ($existingOrder !== null) {
                    return $existingOrder->load('items');
                }

                $products = Product::query()
                    ->whereIn('id', array_unique(array_column($cartItems, 'product_id')))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                $variants = ProductVariant::query()
                    ->whereIn('id', array_unique(array_column($cartItems, 'variant_id')))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($products->count() !== count(array_unique(array_column($cartItems, 'product_id'))) || $variants->count() !== count($cartItems)) {
                    throw ValidationException::withMessages(['cart' => 'Một hoặc nhiều sản phẩm/quy cách không còn tồn tại. Vui lòng kiểm tra lại giỏ hàng.']);
                }

                $lineItems = [];
                $totalCents = 0;

                foreach ($cartItems as $line) {
                    /** @var Product|null $product */
                    $product = $products->get($line['product_id']);
                    /** @var ProductVariant|null $variant */
                    $variant = $variants->get($line['variant_id']);
                    $quantity = $line['quantity'];

                    if (
                        $product === null
                        || $variant === null
                        || $variant->product_id !== $product->id
                        || ! $product->canAcceptOrders()
                        || ! $variant->is_active
                    ) {
                        throw ValidationException::withMessages(['cart' => 'Một hoặc nhiều sản phẩm/quy cách hiện không nhận đặt hàng.']);
                    }

                    if (
                        $variant->sale_price !== null
                        && ($variant->price === null || $this->prices->toMinorUnits($variant->sale_price) > $this->prices->toMinorUnits($variant->price))
                    ) {
                        throw ValidationException::withMessages(['cart' => 'Giá khuyến mãi của '.$variant->measurement_label.' không hợp lệ.']);
                    }

                    $unitPrice = $this->prices->effectivePrice($variant);

                    if ($unitPrice === null) {
                        throw ValidationException::withMessages([
                            'cart' => 'Quy cách '.$variant->measurement_label.' chưa có giá được xác nhận.',
                        ]);
                    }

                    if ($this->priceChanged($line['price_snapshot'], $unitPrice) && ! ($data['confirm_price_change'] ?? false)) {
                        throw ValidationException::withMessages([
                            'confirm_price_change' => 'Giá của '.$variant->measurement_label.' đã thay đổi. Vui lòng xem lại giỏ hàng và xác nhận mức giá mới.',
                        ]);
                    }

                    $unitPriceCents = $this->prices->toMinorUnits($unitPrice);
                    $lineTotalCents = $unitPriceCents * $quantity;

                    if ($lineTotalCents > 999999999999 || $totalCents > 999999999999 - $lineTotalCents) {
                        throw ValidationException::withMessages(['cart' => 'The order total exceeds the supported amount.']);
                    }

                    $totalCents += $lineTotalCents;
                    $lineItems[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'quantity' => $quantity,
                        'unit_price' => $this->prices->fromMinorUnits($unitPriceCents),
                        'line_total' => $this->prices->fromMinorUnits($lineTotalCents),
                    ];
                }

                $order = Order::query()->create([
                    'user_id' => $user?->id,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'delivery_area' => $data['delivery_area'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'checkout_token' => $checkoutToken,
                    'status' => 'pending',
                    'total' => $this->prices->fromMinorUnits($totalCents),
                ]);

                foreach ($lineItems as $lineItem) {
                    /** @var Product $product */
                    $product = $lineItem['product'];
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_variant_id' => $lineItem['variant']->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'variant_name' => $lineItem['variant']->name,
                        'variant_measure_value' => $lineItem['variant']->measure_value,
                        'variant_measure_unit' => $lineItem['variant']->measure_unit,
                        'unit_price' => $lineItem['unit_price'],
                        'quantity' => $lineItem['quantity'],
                        'line_total' => $lineItem['line_total'],
                    ]);
                }

                return $order->load('items');
            });
        } catch (UniqueConstraintViolationException $exception) {
            $order = Order::query()
                ->where('checkout_token', $checkoutToken)
                ->with('items')
                ->first();

            if ($order === null) {
                throw $exception;
            }
        }

        if (
            $order->wasRecentlyCreated
            && is_string($recipient)
            && trim($recipient) !== ''
        ) {
            try {
                Mail::raw($this->emailBody($order), function (Message $message) use ($recipient, $order): void {
                    $message->to($recipient)
                        ->subject('New order '.$order->order_code);
                });
            } catch (TransportExceptionInterface $exception) {
                Log::warning('Order was saved but its notification email could not be sent.', [
                    'order_id' => $order->getKey(),
                    'exception' => $exception->getMessage(),
                ]);
            }
        }

        return $order;
    }

    private function emailBody(Order $order): string
    {
        $lines = [
            'Order #'.$order->getKey(),
            'Customer: '.$order->customer_name,
            'Email: '.$order->customer_email,
            'Phone: '.$order->phone,
            'Address: '.$order->address,
            'Delivery area: '.($order->delivery_area ?: 'Not specified'),
            'Notes: '.($order->notes ?: 'None'),
            '',
            'Items:',
        ];

        foreach ($order->items as $item) {
            $lines[] = sprintf(
                '- %s%s (SKU: %s) x %d: %s',
                $item->product_name,
                $item->variant_name === null ? '' : ' / '.$item->variant_name,
                $item->sku ?? 'N/A',
                $item->quantity,
                $item->line_total,
            );
        }

        $lines[] = '';
        $lines[] = 'Total: '.$order->total;

        return implode(PHP_EOL, $lines);
    }

    private function priceChanged(?string $snapshot, string $current): bool
    {
        return $snapshot === null
            || $this->prices->toMinorUnits($snapshot) !== $this->prices->toMinorUnits($current);
    }
}
