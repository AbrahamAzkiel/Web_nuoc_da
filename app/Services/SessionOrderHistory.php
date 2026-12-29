<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class SessionOrderHistory
{
    private const SESSION_KEY = 'tracked_order_ids';

    public function remember(Request $request, Order $order): void
    {
        $orderIds = $request->session()->get(self::SESSION_KEY, []);
        if (! is_array($orderIds)) {
            $orderIds = [];
        }

        $orderIds[] = $order->getKey();

        $request->session()->put(self::SESSION_KEY, array_values(array_unique($orderIds)));
    }

    /**
     * @return Collection<int, Order>
     */
    public function forCurrentSession(Request $request): Collection
    {
        $orderIds = $request->session()->get(self::SESSION_KEY, []);
        if (! is_array($orderIds) || $orderIds === []) {
            return new Collection;
        }

        return Order::query()
            ->with('items')
            ->whereKey($orderIds)
            ->latest('created_at')
            ->get();
    }
}
