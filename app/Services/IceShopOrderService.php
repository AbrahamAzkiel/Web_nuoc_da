<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class IceShopOrderService
{
    public function createQuickOrder(array $data, Category $category): Order
    {
        return DB::transaction(function () use ($data, $category): Order {
            $customer = $this->customerFor($data);
            $order = $customer->orders()->create([
                'source' => 'quick',
                'delivery_address' => $data['address'],
            ]);

            $order->items()->create([
                'product_name' => $category->name,
                'quantity' => $data['quantity'],
            ]);

            return $order->load(['customer', 'items']);
        });
    }

    /**
     * @param  Collection<int, array{product: Product, quantity: int}>  $items
     */
    public function createCartOrder(array $data, Collection $items): Order
    {
        return DB::transaction(function () use ($data, $items): Order {
            $customer = $this->customerFor($data);
            $orderItems = $items->map(function (array $item): array {
                $product = $item['product'];
                $unitPrice = (float) ($product->sale_price ?? $product->price ?? 0);
                $quantity = (int) $item['quantity'];

                return [
                    'product_id' => $product->id,
                    'product_name' => (string) $product->name,
                    'sku' => (string) $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $quantity,
                ];
            });
            $total = $orderItems->sum('line_total');

            $order = $customer->orders()->create([
                'source' => 'cart',
                'delivery_address' => $data['address'],
                'total' => $total,
            ]);
            $order->items()->createMany($orderItems->all());

            return $order->load(['customer', 'items']);
        });
    }

    private function customerFor(array $data): Customer
    {
        $customer = Customer::query()->firstOrNew(['phone' => $data['phone']]);
        $customer->name = $data['name'];
        $customer->address = $data['address'];
        $customer->save();

        return $customer;
    }
}
