<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndFavoritesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_add_update_and_remove_use_product_variants_without_stock_checks(): void
    {
        $product = Product::query()->create([
            'name' => 'Đá viên',
            'slug' => 'da-vien',
            'description' => 'Mô tả',
            'quantity' => 0,
            'price' => '999.00',
            'is_active' => true,
            'availability_status' => 'available',
        ]);
        $variant = $product->variants()->create([
            'name' => 'Bao',
            'measure_value' => '2.000',
            'measure_unit' => 'kg',
            'price' => '12.50',
            'is_active' => true,
        ]);

        $added = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertOk()
            ->assertJsonPath('cartCount', 2)
            ->assertJsonPath('cart.subtotal', '25.00')
            ->assertJsonPath('cartItems.0.product_id', $product->id)
            ->assertJsonPath('cartItems.0.variant_id', $variant->id);

        $cookie = $added->getCookie('cart')->getValue();

        $this->withCredentials()->withCookie('cart', $cookie)
            ->postJson('/api/cart/items', ['product_id' => $product->id])
            ->assertUnprocessable();

        $this->withCredentials()->withCookie('cart', $cookie)
            ->patchJson('/api/cart/items/'.$product->id, ['variant_id' => $variant->id, 'quantity' => 0])
            ->assertOk()
            ->assertJsonPath('cartCount', 0);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 0]);
    }

    public function test_cart_uses_ids_instead_of_product_slugs(): void
    {
        $slug = str_repeat('a', 151);
        $product = Product::query()->create([
            'name' => 'Đá viên',
            'slug' => $slug,
            'description' => 'Mô tả',
            'quantity' => 1,
            'price' => null,
            'is_active' => true,
        ]);
        $variant = $product->variants()->create([
            'name' => 'Bao 2kg',
            'price' => '12.50',
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk()
            ->assertJsonPath('cartCount', 1);
    }

    public function test_legacy_product_only_cart_cookie_is_rejected_with_recovery_guidance(): void
    {
        $product = Product::query()->create([
            'name' => 'Đá viên cũ',
            'slug' => 'da-vien-cu',
            'description' => 'Mô tả',
            'is_active' => true,
        ]);

        $this->withCredentials()
            ->withCookie('cart', json_encode([$product->id => 1]))
            ->getJson('/api/cart')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart')
            ->assertJsonPath('errors.cart.0', 'Giỏ hàng cũ chưa có thông tin quy cách. Vui lòng thêm lại sản phẩm trước khi đặt hàng.');
    }

    public function test_favorites_toggle_and_list_preserve_cookie_backed_ids(): void
    {
        $product = Product::query()->create([
            'name' => 'Đá bi',
            'slug' => 'da-bi',
            'description' => 'Mô tả',
            'is_active' => true,
        ]);

        $added = $this->postJson('/api/favorites/'.$product->id)
            ->assertOk()
            ->assertJsonPath('is_favorite', true)
            ->assertJsonPath('count', 1);

        $cookie = $added->getCookie('favoriteProducts')->getValue();
        $favoriteResponse = $this->withCredentials()->withCookie('favoriteProducts', $cookie)
            ->getJson('/api/favorites')
            ->assertOk();
        $favoriteResponse
            ->assertJsonPath('ids.0', $product->id)
            ->assertJsonPath('products.0.slug', 'da-bi');

        $this->withCredentials()->withCookie('favoriteProducts', $cookie)
            ->postJson('/api/favorites/'.$product->id)
            ->assertOk()
            ->assertJsonPath('is_favorite', false)
            ->assertJsonPath('count', 0);
    }
}
