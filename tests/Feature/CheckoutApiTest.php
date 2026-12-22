<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_uses_database_variant_price_and_ignores_client_totals(): void
    {
        config(['ice_shop.order_email' => 'orders@example.test']);
        Mail::fake();

        $user = $this->createUser();
        $product = $this->createProduct([
            'sku' => 'ICE-001',
            'quantity' => 5,
            'price' => '999.00',
            'sale_price' => '1.00',
        ]);
        $variant = $this->createVariant($product, [
            'name' => 'Bao',
            'measure_value' => '20.000',
            'measure_unit' => 'kg',
            'price' => '30.00',
            'sale_price' => '25.00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 2, '25.00'))
            ->postJson('/api/checkout', [
                'phone' => '0900 000 000',
                'address' => '12 Đường Mẫu, Thành phố Hồ Chí Minh',
                'price' => '0.01',
                'total' => '0.00',
                'subtotal' => '999999.99',
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.customer_email', $user->email)
            ->assertJsonPath('data.total', '50.00')
            ->assertJsonPath('data.items.0.product_name', $product->name)
            ->assertJsonPath('data.items.0.product_variant_id', $variant->id)
            ->assertJsonPath('data.items.0.variant_name', 'Bao')
            ->assertJsonPath('data.items.0.variant_measure_value', '20.000')
            ->assertJsonPath('data.items.0.unit_price', '25.00');
        $this->assertSame('', $response->getCookie('cart')->getValue());

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $response->json('data.id'),
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'sku' => 'ICE-001',
            'variant_name' => 'Bao',
            'variant_measure_value' => '20.000',
            'variant_measure_unit' => 'kg',
            'quantity' => 2,
            'unit_price' => '25.00',
            'line_total' => '50.00',
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $response->json('data.id'),
            'total' => '50.00',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 5]);
    }

    public function test_checkout_rejects_empty_invalid_unavailable_and_unpriced_cart_lines(): void
    {
        config(['ice_shop.order_email' => null]);
        $user = $this->createUser();

        $this->actingAs($user)
            ->withCredentials()
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->rawCartCookie(999999, 999999, 1, '10.00'))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $product = $this->createProduct();
        $unpricedVariant = $this->createVariant($product, [
            'name' => 'Chưa có giá',
            'price' => null,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $unpricedVariant, 1, null))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $pricedVariant = $this->createVariant($product, [
            'name' => 'Bao 2kg',
            'price' => '10.00',
            'is_active' => true,
        ]);

        $invalidLines = [
            $this->rawCartCookie($product->id, $pricedVariant->id, 0, '10.00'),
            $this->rawCartCookie($product->id, $pricedVariant->id, -1, '10.00'),
            $this->rawCartCookie($product->id, $pricedVariant->id, '1', '10.00'),
            $this->rawCartCookie($product->id, $pricedVariant->id, 100, '10.00'),
            $this->rawCartCookie($product->id + 1, $pricedVariant->id, 1, '10.00'),
        ];

        foreach ($invalidLines as $cookie) {
            $this->actingAs($user)
                ->withCredentials()
                ->withCookie('cart', $cookie)
                ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('cart');
        }

        $product->update(['availability_status' => 'paused']);
        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $pricedVariant, 1, '10.00'))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $product->update(['availability_status' => 'available', 'is_active' => false]);
        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $pricedVariant, 1, '10.00'))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $product->update(['is_active' => true]);
        $pricedVariant->update(['is_active' => false]);
        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $pricedVariant, 1, '10.00'))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_checkout_rolls_back_order_when_an_order_item_cannot_be_written(): void
    {
        config(['ice_shop.order_email' => null]);
        $user = $this->createUser();
        $product = $this->createProduct(['quantity' => 4]);
        $variant = $this->createVariant($product, ['price' => '10.00', 'is_active' => true]);
        $secondProduct = $this->createProduct(['quantity' => 7]);
        $secondVariant = $this->createVariant($secondProduct, [
            'name' => 'Quy cách thứ hai',
            'price' => '12.00',
            'is_active' => true,
        ]);

        DB::unprepared("CREATE TRIGGER fail_order_item_insert BEFORE INSERT ON order_items WHEN NEW.product_variant_id = {$secondVariant->id} BEGIN SELECT RAISE(ABORT, 'forced order item write failure'); END");

        $response = $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartItemsCookie([
                [$product, $variant, 2, '10.00'],
                [$secondProduct, $secondVariant, 1, '12.00'],
            ]))
            ->postJson('/api/checkout', [
                'phone' => '0900 000 000',
                'address' => 'Địa chỉ',
            ]);

        $response->assertStatus(500);
        $this->assertNull($response->getCookie('cart'));
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 4]);
        $this->assertDatabaseHas('products', ['id' => $secondProduct->id, 'quantity' => 7]);
    }

    public function test_checkout_requires_confirmation_for_changed_price_and_uses_latest_value(): void
    {
        config(['ice_shop.order_email' => null]);
        $user = $this->createUser();
        $product = $this->createProduct();
        $variant = $this->createVariant($product, [
            'name' => 'Bao 5kg',
            'price' => '30.00',
            'sale_price' => '25.00',
            'is_active' => true,
        ]);
        $cookie = $this->cartCookie($product, $variant, 2, '25.00');
        $payload = ['phone' => '0900 000 000', 'address' => 'Địa chỉ'];

        $variant->update(['sale_price' => '27.00']);

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $cookie)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Giá của ít nhất một quy cách đã thay đổi')
            ->assertSee('54 ₫');

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $cookie)
            ->postJson('/api/checkout', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('confirm_price_change');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $cookie)
            ->postJson('/api/checkout', $payload + ['confirm_price_change' => true])
            ->assertCreated()
            ->assertJsonPath('data.total', '54.00')
            ->assertJsonPath('data.items.0.unit_price', '27.00');

        $this->assertDatabaseHas('order_items', [
            'product_variant_id' => $variant->id,
            'unit_price' => '27.00',
            'line_total' => '54.00',
        ]);
    }

    public function test_checkout_does_not_use_or_decrement_legacy_quantity(): void
    {
        config(['ice_shop.order_email' => 'orders@example.test']);
        Mail::fake();
        $user = $this->createUser();
        $product = $this->createProduct(['quantity' => 0]);
        $variant = $this->createVariant($product, ['price' => '15.00', 'is_active' => true]);

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 2, '15.00'))
            ->postJson('/api/checkout', ['phone' => '0900 000 000', 'address' => 'Địa chỉ'])
            ->assertCreated()
            ->assertJsonPath('data.total', '30.00');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 0]);
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'status' => 'pending']);
        $this->assertSame(1, Order::query()->count());
        $this->assertDatabaseCount('order_items', 1);
    }

    public function test_guest_checkout_is_idempotent_when_notification_delivery_fails(): void
    {
        config(['ice_shop.order_email' => 'orders@example.test']);
        Mail::shouldReceive('raw')->once()->andThrow(new TransportException('Mail transport unavailable.'));

        $product = $this->createProduct(['quantity' => null]);
        $variant = $this->createVariant($product, ['price' => '15.00', 'is_active' => true]);
        $cookie = $this->cartCookie($product, $variant, 2, '15.00');
        $token = (string) Str::uuid();
        $payload = [
            'customer_name' => 'Khách hàng',
            'customer_email' => 'guest@example.test',
            'phone' => '0900 000 000',
            'address' => 'Địa chỉ',
            'checkout_token' => $token,
        ];

        $this->withCredentials()
            ->withCookie('cart', $cookie)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.success'));

        $this->withCredentials()
            ->withCookie('cart', $cookie)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.success'));

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price' => '15.00',
            'line_total' => '30.00',
        ]);
    }

    private function createProduct(array $overrides = []): Product
    {
        static $sequence = 0;
        $sequence++;

        return Product::query()->create(array_merge([
            'name' => 'Đá sản phẩm '.$sequence,
            'slug' => 'da-san-pham-'.$sequence,
            'description' => 'Thông tin sản phẩm.',
            'sku' => null,
            'quantity' => null,
            'price' => null,
            'sale_price' => null,
            'is_active' => true,
            'availability_status' => 'available',
        ], $overrides));
    }

    private function createVariant(Product $product, array $overrides = []): ProductVariant
    {
        return $product->variants()->create(array_merge([
            'name' => 'Quy cách mẫu',
            'measure_value' => null,
            'measure_unit' => null,
            'price' => '10.00',
            'sale_price' => null,
            'is_active' => false,
            'sort_order' => 0,
        ], $overrides));
    }

    private function cartCookie(Product $product, ProductVariant $variant, mixed $quantity, ?string $price): string
    {
        return $this->cartItemsCookie([[$product, $variant, $quantity, $price]]);
    }

    private function cartItemsCookie(array $items): string
    {
        $cart = [];

        foreach ($items as [$product, $variant, $quantity, $price]) {
            $cart[$product->id.':'.$variant->id] = [
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $quantity,
                'price_snapshot' => $price,
            ];
        }

        return json_encode($cart, JSON_THROW_ON_ERROR);
    }

    private function rawCartCookie(int $productId, int $variantId, mixed $quantity, ?string $price): string
    {
        return json_encode([
            $productId.':'.$variantId => [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'price_snapshot' => $price,
            ],
        ], JSON_THROW_ON_ERROR);
    }

    private function createUser(): User
    {
        return User::query()->create([
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'password',
        ]);
    }
}
