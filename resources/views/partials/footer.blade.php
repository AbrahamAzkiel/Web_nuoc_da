<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="brand" href="{{ route('home') }}"><span aria-hidden="true">❄</span> {{ $companyProfile->name ?? config('app.name') }}</a>
            @if ($companyProfile?->introduction)
                <p>{{ $companyProfile->introduction }}</p>
            @endif
        </div>
        <div class="footer-contact">
            <h2>Thông tin cửa hàng</h2>
            @if ($companyProfile?->address)
                <p>{{ $companyProfile->address }}</p>
            @endif
            @if ($companyProfile?->phone)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $companyProfile->phone) }}">{{ $companyProfile->phone }}</a>
            @endif
            @if ($companyProfile?->email)
                <a href="mailto:{{ $companyProfile->email }}">{{ $companyProfile->email }}</a>
            @endif
            <a href="{{ route('contact') }}">Trang liên hệ</a>
        </div>
        <div class="footer-note">
            <a href="{{ route('products.index') }}">Xem sản phẩm</a>
            <a href="{{ route('prices') }}">Bảng giá</a>
            <a href="{{ route('process') }}">Quy trình đặt hàng</a>
            <a href="{{ route('delivery-areas') }}">Khu vực giao hàng</a>
            <p>© {{ date('Y') }} {{ $companyProfile->name ?? config('app.name') }}</p>
        </div>
    </div>
</footer>
