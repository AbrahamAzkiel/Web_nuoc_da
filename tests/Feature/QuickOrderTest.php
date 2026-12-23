<?php

namespace Tests\Feature;

use App\Mail\DonHangNhanh;
use App\Models\Category;
use App\Models\Product;
use App\Models\QuickOrder;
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

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('status');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('quick_orders', [
            'name' => 'Nguyễn An',
            'ice_type' => 'da-vien',
            'quantity' => 3,
            'status' => 'pending',
        ]);
        Mail::assertSent(DonHangNhanh::class, function (DonHangNhanh $mail): bool {
            return $mail->hasTo('orders@example.com')
                && $mail->orderDetails['name'] === 'Nguyễn An'
                && $mail->orderDetails['quantity'] === 3;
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
        Mail::assertNothingOutgoing();
    }

    public function test_quick_order_is_saved_without_email_configuration_or_stock_changes(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => null]);

        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        $product = Product::create([
            'name' => ['vi' => 'Đá viên túi 2 kg'],
            'slug' => 'da-vien-tui-2kg',
            'quantity' => 10,
            'price' => 10000,
            'active' => true,
        ]);

        $this->post(route('quick-order.store'), [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1, Thành phố Hồ Chí Minh',
            'ice_type' => 'da-vien',
            'quantity' => 3,
        ])->assertRedirect(route('home'))->assertSessionHas('success');

        $this->assertSame(10, $product->fresh()->quantity);
        $this->assertSame('pending', QuickOrder::query()->sole()->status);
        Mail::assertNothingOutgoing();
    }
}
