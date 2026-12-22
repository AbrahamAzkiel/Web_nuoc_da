<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class StorefrontUiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CompanyProfile::query()->create([
            'name' => 'Saigon Ice',
            'tagline' => 'Nước đá mỗi ngày',
            'introduction' => 'Giới thiệu cửa hàng.',
            'about' => 'Thông tin công ty.',
            'address' => 'Quận 8',
            'phone' => '0000000168',
            'email' => 'shop@example.test',
        ]);
    }

    public function test_home_and_product_pages_use_catalog_data(): void
    {
        $product = $this->createProduct([
            'name' => 'Nước đá viên',
            'slug' => 'nuoc-da-vien',
            'is_featured' => true,
        ]);
        $this->createVariant($product, ['name' => 'Bao', 'price' => '125.00']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Saigon Ice')
            ->assertSee('Nước đá viên');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Nước đá viên')
            ->assertSee('Bao 2 kg')
            ->assertSee('Thêm vào giỏ hàng');
    }

    public function test_catalog_filters_and_category_pages_render_database_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Đá viên',
            'slug' => 'da-vien',
            'sort_order' => 1,
        ]);

        $matching = $this->createProduct([
            'name' => 'Đá viên trong',
            'slug' => 'da-vien-trong',
            'price' => '250.00',
        ]);
        $this->createVariant($matching, ['name' => 'Bao', 'price' => '250.00']);
        $matching->categories()->attach($category);

        $other = $this->createProduct([
            'name' => 'Đá bi',
            'slug' => 'da-bi',
            'price' => '800.00',
        ]);
        $this->createVariant($other, ['name' => 'Bao 5kg', 'price' => '800.00']);

        $this->get(route('products.index', [
            'search' => 'viên',
            'min_price' => '200',
            'max_price' => '300',
        ]))
            ->assertOk()
            ->assertSee('Đá viên trong')
            ->assertDontSee('Đá bi');

        $this->get(route('catalog', $category->slug))
            ->assertOk()
            ->assertSee('Đá viên')
            ->assertSee('Đá viên trong')
            ->assertDontSee('Đá bi');

        $this->get(route('products.index', [
            'min_price' => '300',
            'max_price' => '200',
        ]))->assertSessionHasErrors('min_price');
    }

    public function test_cart_and_favorites_pages_use_cookie_backed_actions(): void
    {
        $product = $this->createProduct();
        $variant = $this->createVariant($product);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 2))
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name);

        $this->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 2))
            ->patch(route('cart.update', $product), ['variant_id' => $variant->id, 'quantity' => 3])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Đã cập nhật giỏ hàng.');

        $this->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 3))
            ->delete(route('cart.destroy', $product->id), ['variant_id' => $variant->id])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Đã xóa sản phẩm khỏi giỏ hàng.');

        $this->withCredentials()
            ->from(route('products.show', $product->slug))
            ->post(route('favorites.toggle', $product))
            ->assertRedirect(route('products.show', $product->slug))
            ->assertSessionHas('status', 'Đã thêm vào danh sách yêu thích.');

        $this->withCredentials()
            ->withCookie('favoriteProducts', json_encode([$product->id]))
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Sản phẩm yêu thích')
            ->assertSee($product->name);
    }

    public function test_cart_rejects_a_variant_from_another_product_and_inactive_variants(): void
    {
        $firstProduct = $this->createProduct(['slug' => 'san-pham-thu-nhat']);
        $secondProduct = $this->createProduct(['slug' => 'san-pham-thu-hai']);
        $otherVariant = $this->createVariant($secondProduct, ['name' => 'Bao khác']);

        $this->postJson('/api/cart/items', [
            'product_id' => $firstProduct->id,
            'variant_id' => $otherVariant->id,
            'quantity' => 1,
        ])->assertNotFound();

        $inactiveVariant = $this->createVariant($firstProduct, [
            'name' => 'Quy cách tạm dừng',
            'is_active' => false,
        ]);

        $this->postJson('/api/cart/items', [
            'product_id' => $firstProduct->id,
            'variant_id' => $inactiveVariant->id,
            'quantity' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('product');
    }

    public function test_authenticated_checkout_creates_order_and_history_is_private(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => 'orders@example.test']);

        $user = $this->createUser('buyer@example.test');
        $otherUser = $this->createUser('other@example.test');
        $product = $this->createProduct([
            'slug' => 'da-co-gia',
            'quantity' => 3,
        ]);
        $variant = $this->createVariant($product, ['name' => 'Bao', 'price' => '125.00']);
        $cartCookie = $this->cartCookie($product, $variant, 2);

        $this->get(route('checkout'))->assertOk();

        $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $cartCookie)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Thông tin đặt hàng');

        $response = $this->actingAs($user)
            ->withCredentials()
            ->withCookie('cart', $cartCookie)
            ->post(route('checkout.store'), [
                'phone' => '0900000000',
                'address' => 'Quận 8, Thành phố Hồ Chí Minh',
            ])
            ->assertRedirect();

        $order = Order::query()->where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('checkout.success'));

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price' => '125.00',
        ]);
        $this->actingAs($user)->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Lịch sử đơn hàng');

        $this->actingAs($user)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_code);

        $this->actingAs($otherUser)->get(route('orders.show', $order))
            ->assertNotFound();
    }

    public function test_guest_checkout_records_order_and_duplicate_submission_is_idempotent(): void
    {
        Mail::fake();
        config(['ice_shop.order_email' => null]);

        $product = $this->createProduct([
            'slug' => 'da-vien-dat-nhanh',
            'quantity' => 3,
        ]);
        $variant = $this->createVariant($product, ['name' => 'Bao', 'price' => '125.00']);
        $cartCookie = $this->cartCookie($product, $variant, 2);
        $checkoutToken = (string) Str::uuid();
        $payload = [
            'customer_name' => 'Khách đặt hàng',
            'customer_email' => 'guest@example.test',
            'phone' => '0900 000 000',
            'delivery_area' => 'Khu vực khách cung cấp',
            'address' => '12 Đường Mẫu',
            'notes' => 'Gọi trước khi giao',
            'checkout_token' => $checkoutToken,
            'price' => '0.01',
            'total' => '0.01',
        ];

        $this->withCredentials()
            ->withCookie('cart', $cartCookie)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.success'));

        $order = Order::query()->where('checkout_token', $checkoutToken)->firstOrFail();
        $this->assertNull($order->user_id);
        $this->assertSame('250.00', $order->total);
        $this->assertSame('DS-'.str_pad((string) $order->id, 8, '0', STR_PAD_LEFT), $order->order_code);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_area' => 'Khu vực khách cung cấp',
            'notes' => 'Gọi trước khi giao',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price' => '125.00',
        ]);
        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('orders.show', $order))->assertRedirect(route('login'));

        $this->withCredentials()
            ->withCookie('cart', $cartCookie)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.success'));

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 3]);

        $this->withCredentials()
            ->get(route('checkout.success'))
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('sẽ liên hệ để xác nhận');
    }

    public function test_guest_checkout_rejects_invalid_contact_data(): void
    {
        $product = $this->createProduct([
            'slug' => 'da-checkout-invalid',
        ]);
        $variant = $this->createVariant($product, ['name' => 'Bao', 'price' => '100.00']);
        $cookie = $this->cartCookie($product, $variant, 1);

        $this->withCredentials()
            ->withCookie('cart', $cookie)
            ->post(route('checkout.store'), [
                'customer_email' => 'guest@example.test',
                'customer_name' => '',
                'phone' => '0900000000',
                'address' => 'Địa chỉ giao hàng',
            ])
            ->assertSessionHasErrors('customer_name');

        $this->withCredentials()
            ->withCookie('cart', $cookie)
            ->post(route('checkout.store'), [
                'customer_name' => 'Khách',
                'customer_email' => 'guest@example.test',
                'phone' => 'khong-phai-so',
                'address' => 'Địa chỉ giao hàng',
            ])
            ->assertSessionHasErrors('phone');

        $this->withCredentials()
            ->withCookie('cart', $cookie)
            ->post(route('checkout.store'), [
                'customer_name' => 'Khách',
                'customer_email' => 'guest@example.test',
                'phone' => '0900000000',
                'address' => '',
            ])
            ->assertSessionHasErrors('address');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::query()->create(array_merge([
            'name' => 'Đá sản phẩm',
            'slug' => 'da-san-pham',
            'summary' => 'Sản phẩm nước đá.',
            'description' => 'Thông tin sản phẩm.',
            'image_path' => null,
            'sku' => null,
            'quantity' => 5,
            'price' => null,
            'sale_price' => null,
            'availability_status' => 'available',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 1,
        ], $overrides));
    }

    private function createVariant(Product $product, array $overrides = []): ProductVariant
    {
        return $product->variants()->create(array_merge([
            'name' => 'Bao',
            'measure_value' => 2,
            'measure_unit' => 'kg',
            'price' => '100.00',
            'sale_price' => null,
            'is_active' => true,
            'sort_order' => 0,
        ], $overrides));
    }

    private function cartCookie(Product $product, ProductVariant $variant, int $quantity): string
    {
        $price = $variant->sale_price ?? $variant->price;

        return json_encode([
            $product->id.':'.$variant->id => [
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $quantity,
                'price_snapshot' => $price,
            ],
        ], JSON_THROW_ON_ERROR);
    }

    private function createUser(string $email): User
    {
        return User::query()->create([
            'name' => 'Khách hàng',
            'email' => $email,
            'password' => 'test-password',
        ]);
    }
}
