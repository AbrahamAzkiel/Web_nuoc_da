<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Kiểm tra storefront Blade, điều hướng menu, trang lỗi và dữ liệu trang chủ. */
class BladeStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_and_favorites_pages_render_without_inertia(): void
    {
        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('Giỏ hàng đang trống');

        $this->get(route('favorites'))
            ->assertOk()
            ->assertSee('Bạn chưa có sản phẩm yêu thích');
    }

    public function test_not_found_page_uses_the_blade_layout(): void
    {
        $this->get('/duong-dan-khong-ton-tai')
            ->assertNotFound()
            ->assertSee('Không tìm thấy trang');
    }

    public function test_filament_login_renders_without_the_vite_manifest(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_header_keeps_secondary_links_in_menu_and_account_dropdowns(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<nav class="main-nav"[^>]*>(.*?)<\/nav>/s', $html, $primaryNav));
        $this->assertStringContainsString('Trang chủ', $primaryNav[1]);
        $this->assertStringContainsString('Giới thiệu', $primaryNav[1]);
        $this->assertStringContainsString('Đặt hàng', $primaryNav[1]);
        $this->assertStringNotContainsString('Bảng giá', $primaryNav[1]);
        $this->assertStringContainsString('<details class="nav-menu" name="header-dropdown">', $html);
        $this->assertSame(1, preg_match('/<details class="account-menu" name="header-dropdown">(.*?)<\/details>/s', $html, $accountMenu));
        $this->assertStringContainsString('Đăng nhập', $accountMenu[1]);
        $this->assertStringContainsString('Đăng ký', $accountMenu[1]);
    }

    public function test_home_page_shows_product_prices_and_store_sections(): void
    {
        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        $product = Product::create([
            'name' => ['vi' => 'Đá viên túi 2 kg'],
            'slug' => 'da-vien-tui-2kg',
            'description' => ['vi' => 'Đá viên đóng túi.'],
            'quantity' => 10,
            'price' => 10000,
            'active' => true,
        ]);

        $this->assertStringEndsWith('/img/da-vien.png', $product->getFirstImgUrl());

        config([
            'ice_shop.phone' => '090 123 4567',
            'ice_shop.service_area' => 'Khu vực thử nghiệm',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Đá viên túi 2 kg')
            ->assertSee('10.000 ₫')
            ->assertSee('Đá viên')
            ->assertSee('Chọn đúng loại đá.')
            ->assertSee('img/da-vien.png', false)
            ->assertSee('Bảng giá tham khảo')
            ->assertSee('Từ lựa chọn đến giao nhận')
            ->assertSee('Khu vực thử nghiệm')
            ->assertSee('tel:0901234567', false)
            ->assertSee('name="description"', false);
    }

    public function test_ball_ice_products_use_their_own_fallback_image(): void
    {
        $product = Product::create([
            'name' => ['vi' => 'Đá bi túi 5 kg'],
            'slug' => 'da-bi-tui-5kg',
            'description' => ['vi' => 'Đá bi đóng túi.'],
            'quantity' => 10,
            'price' => 22000,
            'active' => true,
        ]);

        $this->assertStringEndsWith('/img/da-bi.png', $product->getFirstImgUrl());
    }

    public function test_ice_block_products_use_their_own_fallback_image(): void
    {
        $product = Product::create([
            'name' => ['vi' => 'Đá cây 20 kg'],
            'slug' => 'da-cay-20kg',
            'description' => ['vi' => 'Đá cây 20 kg.'],
            'quantity' => 10,
            'price' => 45000,
            'active' => true,
        ]);

        $this->assertStringEndsWith('/img/da-cay.png', $product->getFirstImgUrl());
    }

    public function test_catalog_and_product_pages_resolve_slugs_and_hide_inactive_products(): void
    {
        $category = Category::make([
            'name' => ['vi' => 'Đá viên'],
            'slug' => 'da-vien',
        ]);
        $category->saveAsRoot();

        $product = Product::create([
            'name' => ['vi' => 'Đá viên túi 2 kg'],
            'slug' => 'da-vien-tui-2kg',
            'description' => ['vi' => 'Đá viên đóng túi.'],
            'quantity' => 10,
            'price' => 10000,
            'active' => true,
        ]);
        $category->products()->attach($product);

        $this->get(route('catalog', $category->slug))
            ->assertOk()
            ->assertSee('Đá viên')
            ->assertSee('Đá viên túi 2 kg');

        $this->get(route('product', $product->slug))
            ->assertOk()
            ->assertSee('Đá viên túi 2 kg');

        $inactiveProduct = Product::create([
            'name' => ['vi' => 'Đá viên tạm ngưng'],
            'slug' => 'da-vien-tam-ngung',
            'quantity' => 0,
            'price' => 10000,
            'active' => false,
        ]);
        $this->get(route('product', $inactiveProduct->slug))->assertNotFound();
        $this->get(route('catalog', 'khong-ton-tai'))->assertNotFound();
    }
}
