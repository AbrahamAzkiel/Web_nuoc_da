<footer id="lien-he" class="site-footer">
    {{-- Các thông tin liên hệ chỉ xuất hiện nếu đã cấu hình trong .env. --}}
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="brand" href="{{ route('home') }}"><span aria-hidden="true">❄</span> {{ config('app.name') }}</a>
            <p>Danh mục nước đá và thông tin đặt hàng được tập hợp tại một nơi. Gửi yêu cầu để cửa hàng xác nhận chi tiết.</p>
        </div>
        <div class="footer-contact">
            <h2>Thông tin cửa hàng</h2>
            @if (config('ice_shop.phone'))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('ice_shop.phone')) }}">{{ config('ice_shop.phone') }}</a>
            @endif
            @if (config('ice_shop.zalo_url'))
                <a href="{{ config('ice_shop.zalo_url') }}" target="_blank" rel="noopener noreferrer">Nhắn Zalo</a>
            @endif
            @if (config('ice_shop.order_email'))
                <a href="mailto:{{ config('ice_shop.order_email') }}">{{ config('ice_shop.order_email') }}</a>
            @endif
            @if (config('ice_shop.address'))
                <p>{{ config('ice_shop.address') }}</p>
            @endif
        </div>
        <div class="footer-note">
            <a href="{{ route('home') }}#dat-hang">Gửi yêu cầu đặt hàng</a>
            <p>© {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </div>
</footer>
