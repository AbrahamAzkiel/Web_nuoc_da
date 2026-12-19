<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Nước Đá Vuông', 'nuoc-da-vuong', 'Đá viên dạng vuông dùng cho đồ uống và nhu cầu giải khát.', true],
            ['Nước Đá Xay', 'nuoc-da-xay', 'Đá xay dùng trong pha chế và chế biến đồ uống.', true],
            ['Nước Đá Bốn', 'nuoc-da-bon', 'Sản phẩm đá viên kích thước nhỏ gọn, tiện sử dụng.', true],
            ['Nước Đá Tám Tinh Khiết', 'nuoc-da-tam', 'Đá viên dạng ống dành cho nhu cầu sử dụng hằng ngày.', true],
            ['Nước Đá Mi', 'nuoc-da-mi', 'Đá mi phù hợp cho pha chế và các nhu cầu làm mát.', true],
            ['Nước Đá Bào', 'nuoc-da-bao', 'Đá bào sử dụng trong các món giải khát và tráng miệng.', false],
            ['Nước Đá Bi', 'nuoc-da-bi', 'Đá viên dạng bi dùng trong các loại thức uống.', false],
            ['Đá Lạnh Dạng Cây', 'da-lanh-dang-cay', 'Đá dạng cây dành cho nhu cầu làm lạnh.', false],
            ['Nước Đá Bi 168 Túi 15KG', 'nuoc-da-bi-tui-15kg', 'Đá bi đóng túi 15 kg, phù hợp cho cơ sở kinh doanh.', false],
            ['Nước Đá Mi 168 Túi 2KG', 'nuoc-da-mi-tui-2kg', 'Đá mi đóng túi 2 kg, thuận tiện cho nhu cầu sử dụng nhỏ.', false],
            ['Nước Đá Mi 168 Túi 5KG', 'nuoc-da-mi-tui-5kg', 'Đá mi đóng túi 5 kg, dành cho nhu cầu sử dụng thường xuyên.', false],
        ];

        foreach ($products as $index => [$name, $slug, $summary, $isFeatured]) {
            Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'summary' => $summary,
                    'description' => $summary,
                    'image_path' => null,
                    'is_featured' => $isFeatured,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
