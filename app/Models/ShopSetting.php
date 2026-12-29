<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSetting extends Model
{
    protected $fillable = [
        'hero_label',
        'hero_title',
        'hero_description',
        'intro_title',
        'intro_description',
        'phone',
        'zalo_url',
        'address',
        'service_area',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1], [
            'hero_label' => 'Nước đá cho sinh hoạt và kinh doanh',
            'hero_title' => 'Chọn đúng loại đá. Đặt hàng thật gọn.',
            'hero_description' => 'Xem các quy cách đang có, chọn sản phẩm phù hợp rồi gửi thông tin giao hàng. Cửa hàng sẽ liên hệ xác nhận đơn trước khi thực hiện.',
            'intro_title' => 'Một điểm bắt đầu đơn giản cho đơn nước đá của bạn',
            'intro_description' => 'Dù cần đá cho gia đình, quán nước hay bếp ăn, bạn có thể xem loại hàng và quy cách trước khi gửi yêu cầu. Thông tin đơn được tiếp nhận để cửa hàng xác nhận giá, số lượng và lịch giao phù hợp.',
        ]);
    }
}
