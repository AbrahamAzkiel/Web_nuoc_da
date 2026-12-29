<?php

namespace Tests\Feature;

use App\Mail\DonHangNhanh;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Kiểm tra gửi email đơn nhanh và từ chối dữ liệu đặt hàng không hợp lệ. */
class QuickOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_quick_order_emails_the_validated_order_details(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.com']);

        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        $response = $this->post(route('quick-order.store'), [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1, Thành phố Hồ Chí Minh',
            'ice_type' => 'da-vien',
            'quantity' => 3,
        ]);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('status');
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('customers', [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
        ]);
        $this->assertDatabaseHas('orders', [
            'source' => 'quick',
            'status' => Order::STATUS_PENDING,
            'total' => null,
        ]);
        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('Đơn hàng đã đặt')
            ->assertSee('Đá viên')
            ->assertSee('Chờ xác nhận');
        Mail::assertSent(DonHangNhanh::class, function (DonHangNhanh $mail): bool {
            return $mail->hasTo('orders@example.com')
                && $mail->orderDetails['name'] === 'Nguyễn An'
                && $mail->orderDetails['quantity'] === 3
                && isset($mail->orderDetails['order_id']);
        });
    }

    public function test_quick_order_rejects_invalid_quantities_without_sending_email(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.com']);

        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        $response = $this->from(route('home'))->post(route('quick-order.store'), [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1, Thành phố Hồ Chí Minh',
            'ice_type' => 'da-vien',
            'quantity' => 0,
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('customers', 0);
        Mail::assertNothingOutgoing();
    }

    public function test_repeat_orders_from_the_same_phone_reuse_the_customer_record(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.com']);

        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        foreach ([1, 2] as $_) {
            $this->post(route('quick-order.store'), [
                'name' => 'Nguyễn An',
                'phone' => '0900000000',
                'address' => 'Quận 1, Thành phố Hồ Chí Minh',
                'ice_type' => 'da-vien',
                'quantity' => 1,
            ])->assertRedirect(route('cart'));
        }

        $this->assertSame(1, Customer::query()->count());
        $this->assertSame(2, Order::query()->count());

        $cartPage = $this->get(route('cart'));
        foreach (Order::query()->pluck('id') as $orderId) {
            $cartPage->assertSee('Đơn hàng #'.$orderId);
        }
    }
}
