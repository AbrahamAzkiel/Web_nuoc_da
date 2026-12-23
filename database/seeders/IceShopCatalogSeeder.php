<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

class IceShopCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Dữ liệu catalog khởi tạo để trang chủ và các trang danh mục có hàng mẫu.
        $catalog = [
            [
                'slug' => 'da-vien',
                'name' => 'Đá viên',
                'products' => [
                    ['slug' => 'da-vien-tui-2kg', 'name' => 'Đá viên tinh khiết túi 2 kg', 'price' => 10000, 'quantity' => 100],
                    ['slug' => 'da-vien-tui-5kg', 'name' => 'Đá viên tinh khiết túi 5 kg', 'price' => 20000, 'quantity' => 100],
                    ['slug' => 'da-vien-tui-10kg', 'name' => 'Đá viên tinh khiết túi 10 kg', 'price' => 35000, 'quantity' => 80],
                ],
            ],
            [
                'slug' => 'da-bi',
                'name' => 'Đá bi',
                'products' => [
                    ['slug' => 'da-bi-tui-5kg', 'name' => 'Đá bi tinh khiết túi 5 kg', 'price' => 22000, 'quantity' => 80],
                ],
            ],
            [
                'slug' => 'da-cay',
                'name' => 'Đá cây',
                'products' => [
                    ['slug' => 'da-cay-20kg', 'name' => 'Đá cây tinh khiết 20 kg', 'price' => 45000, 'quantity' => 50],
                    ['slug' => 'da-cay-50kg', 'name' => 'Đá cây tinh khiết 50 kg', 'price' => 95000, 'quantity' => 30],
                ],
            ],
        ];

        foreach ($catalog as $order => $categoryData) {
            $category = Category::make([
                'name' => ['vi' => $categoryData['name']],
                'slug' => $categoryData['slug'],
                'order' => $order + 1,
            ]);
            $category->saveAsRoot();

            foreach ($categoryData['products'] as $productData) {
                $product = Product::create([
                    'name' => ['vi' => $productData['name']],
                    'slug' => $productData['slug'],
                    'description' => ['vi' => 'Nước đá sạch sản xuất từ nguồn nước tinh khiết, đóng gói vệ sinh và giao tận nơi.'],
                    'quantity' => $productData['quantity'],
                    'price' => $productData['price'],
                    'active' => true,
                ]);

                if (!$category->exists) {
                    throw new RuntimeException('Unable to create the ice product category.');
                }

                $product->categories()->attach($category);
            }
        }
    }
}
