<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Công ty TNHH Nước Đá Sài Gòn Ice',
                'tagline' => 'Nước đá cho nhu cầu mỗi ngày',
                'introduction' => 'Công ty TNHH Nước Đá Sài Gòn Ice là doanh nghiệp giả lập trong đồ án, định hướng cung cấp các dòng sản phẩm nước đá phục vụ hộ gia đình, quán ăn và cơ sở kinh doanh tại Quận 8.',
                'about' => 'Giới thiệu: Sài Gòn Ice là mô hình doanh nghiệp giả lập tập trung vào các sản phẩm nước đá và nhu cầu phục vụ tại khu vực Quận 8.'."\n\n".
                    'Lịch sử hình thành: Doanh nghiệp được xây dựng trong phạm vi đồ án từ ý tưởng mô phỏng một cơ sở cung ứng nước đá tại địa phương, hướng đến phục vụ hộ gia đình, quán ăn và các cơ sở kinh doanh.'."\n\n".
                    'Tầm nhìn: Trở thành lựa chọn quen thuộc của khách hàng tại Quận 8 và khu vực lân cận nhờ danh mục sản phẩm phù hợp và cách phục vụ tận tâm.'."\n\n".
                    'Sứ mệnh: Cung cấp các sản phẩm nước đá phù hợp với nhu cầu sử dụng hằng ngày, đồng thời duy trì sự rõ ràng và trách nhiệm trong quá trình phục vụ.'."\n\n".
                    'Giá trị cốt lõi: Tận tâm, minh bạch, ổn định và trách nhiệm.',
                'address' => 'Đường Cao Lỗ, Quận 8, Thành phố Hồ Chí Minh',
                'phone' => '0000000168',
                'email' => 'lienhe@saigonice.example',
                'website' => 'https://saigonice.example',
                'tax_code' => null,
            ],
        );
    }
}
