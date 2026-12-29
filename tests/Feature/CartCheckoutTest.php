<?php

namespace Tests\Feature;

use App\Mail\DonHangNhanh;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Đảm bảo đơn hàng từ giỏ giữ nguyên các sản phẩm và số lượng khách đã chọn. */
class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_displays_products_and_quantities_from_the_cart(): void
    {
        $product = Product::create([
            'name' => ['vi' => 'Đá viên túi 2 kg'],
            'slug' => 'da-vien-tui-2kg',
            'quantity' => 10,
            'price' => 15000,
            'active' => true,
        ]);

        $this->withCookie('cart', json_encode([$product->id => 3]))
            ->get(route('cart.checkout'))
            ->assertOk()
            ->assertSee('Đá viên túi 2 kg')
            ->assertSee('Số lượng: 3')
            ->assertSee('15.000 ₫')
            ->assertDontSee('name="ice_type"', false)
            ->assertDontSee('name="quantity"', false);
    }

    public function test_checkout_emails_all_cart_products_without_reentering_quantities(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.com']);

        $iceCubes = Product::create([
            'name' => ['vi' => 'Đá viên túi 2 kg'],
            'slug' => 'da-vien-tui-2kg',
            'quantity' => 10,
            'price' => 15000,
            'active' => true,
        ]);
        $iceBlocks = Product::create([
            'name' => ['vi' => 'Đá cây 20 kg'],
            'slug' => 'da-cay-20kg',
            'quantity' => 10,
            'price' => 45000,
            'active' => true,
        ]);

        $response = $this->withCookie('cart', json_encode([
            $iceCubes->id => 2,
            $iceBlocks->id => 4,
        ]))->post(route('cart.checkout.store'), [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1, Thành phố Hồ Chí Minh',
        ]);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('status');
        $response->assertCookie('cart', '[]');
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertDatabaseHas('customers', [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
        ]);
        $this->assertDatabaseHas('orders', [
            'source' => 'cart',
            'status' => Order::STATUS_PENDING,
            'total' => 210000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $iceCubes->id,
            'product_name' => 'Đá viên túi 2 kg',
            'sku' => $iceCubes->sku,
            'quantity' => 2,
            'unit_price' => 15000,
            'line_total' => 30000,
        ]);
        $this->assertSame(1, Customer::query()->count());
        Mail::assertSent(DonHangNhanh::class, function (DonHangNhanh $mail): bool {
            $items = collect($mail->orderDetails['items'])->keyBy('name');
            $email = $mail->render();

            return $mail->hasTo('orders@example.com')
                && $mail->orderDetails['name'] === 'Nguyễn An'
                && $items->count() === 2
                && $items['Đá viên túi 2 kg']['quantity'] === 2
                && $items['Đá cây 20 kg']['quantity'] === 4
                && $mail->orderDetails['total'] === 210000.0
                && str_contains($email, 'Đá viên túi 2 kg')
                && str_contains($email, 'Đá cây 20 kg');
        });

        $order = Order::query()->firstOrFail();
        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('Đơn hàng đã đặt')
            ->assertSee('Đơn hàng #'.$order->id)
            ->assertSee('Đá viên túi 2 kg')
            ->assertSee('Chờ xác nhận');

        $order->update(['status' => Order::STATUS_CONFIRMED]);

        $this->get(route('cart'))
            ->assertSee('Đã xác nhận')
            ->assertDontSee('Chờ xác nhận');
    }

    public function test_checkout_redirects_to_cart_when_cart_is_empty(): void
    {
        $this->get(route('cart.checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHasErrors('cart');
    }

    public function test_checkout_does_not_send_an_order_if_the_cart_becomes_empty(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.com']);

        $this->post(route('cart.checkout.store'), [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1, Thành phố Hồ Chí Minh',
        ])
            ->assertRedirect(route('cart'))
            ->assertSessionHasErrors('cart');

        Mail::assertNothingOutgoing();
    }
}
