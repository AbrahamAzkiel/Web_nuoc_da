<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_about_pages_show_company_information(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Công ty TNHH Nước Đá Sài Gòn Ice')
            ->assertSee('Nước Đá Vuông');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Lịch sử hình thành')
            ->assertSee('Giá trị cốt lõi');
    }

    public function test_contact_page_shows_fictional_company_contact_details(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Đường Cao Lỗ')
            ->assertSee('0000000168')
            ->assertSee('lienhe@saigonice.example')
            ->assertSee('https://saigonice.example');
    }

    public function test_price_process_and_delivery_pages_use_database_and_do_not_invent_delivery_coverage(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('prices'))
            ->assertOk()
            ->assertSee('Bảng giá sản phẩm')
            ->assertSee('Liên hệ');

        $this->get(route('process'))
            ->assertOk()
            ->assertSee('Điều phối giao hàng')
            ->assertSee('thủ công');

        $this->get(route('delivery-areas'))
            ->assertOk()
            ->assertSee('chưa có danh sách khu vực giao hàng chính thức')
            ->assertSee('Đường Cao Lỗ');
    }

    public function test_product_pages_only_show_active_products(): void
    {
        $this->seed(DatabaseSeeder::class);
        Product::query()->where('slug', 'nuoc-da-vuong')->update(['is_active' => false]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Nước Đá Mi')
            ->assertDontSee('Nước Đá Vuông');

        $this->get(route('products.show', 'nuoc-da-vuong'))->assertNotFound();
        $this->get(route('products.show', 'nuoc-da-xay'))
            ->assertOk()
            ->assertSee('Nước Đá Xay');
    }

    public function test_database_seeder_is_repeatable_and_does_not_create_a_sample_user(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('company_profiles', 1);
        $this->assertDatabaseCount('products', 11);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
