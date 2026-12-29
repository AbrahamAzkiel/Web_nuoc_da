<header class="site-header">
    <div class="container header-row">
        <div class="header-brand-group">
            <a class="brand" href="{{ route('home') }}"><span aria-hidden="true">❄</span> {{ config('ice_shop.name') }}</a>
            {{-- Điều hướng công khai gom danh mục, bảng giá, quy trình và khu vực giao. --}}
            <details class="nav-menu" name="header-dropdown">
                <summary class="menu-toggle" aria-label="Mở menu" title="Mở menu">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </summary>
                <nav class="menu-dropdown" aria-label="Menu cửa hàng">
                    <a href="{{ route('home') }}#danh-muc">Danh mục đá</a>
                    @foreach ($danhMucMenu as $danhMuc)
                        <a class="menu-category-link" href="{{ route('catalog', $danhMuc->slug) }}">{{ $danhMuc->name }}</a>
                    @endforeach
                    <a href="{{ route('home') }}#bang-gia">Bảng giá</a>
                    <a href="{{ route('home') }}#quy-trinh">Quy trình đặt hàng</a>
                    <a href="{{ route('home') }}#khu-vuc">Khu vực giao</a>
                </nav>
            </details>
        </div>

        {{-- Ba liên kết chính được giữ nổi bật trên thanh điều hướng. --}}
        <nav class="main-nav" aria-label="Điều hướng chính">
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('home') }}#gioi-thieu">Giới thiệu</a>
            <a href="{{ route('home') }}#dat-hang">Đặt hàng</a>
        </nav>

        {{-- Lối tắt yêu thích/giỏ hàng và menu tài khoản đăng nhập. --}}
        <div class="header-actions">
            <a class="header-icon-link" href="{{ route('favorites') }}" aria-label="Sản phẩm yêu thích ({{ $soYeuThich }})" title="Yêu thích">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.8 2.3Z" />
                </svg>
                <span class="header-count">{{ $soYeuThich }}</span>
            </a>
            <a class="header-icon-link" href="{{ route('cart') }}" aria-label="Giỏ hàng ({{ $soLuongGioHang }})" title="Giỏ hàng">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 8H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>
                <span class="header-count">{{ $soLuongGioHang }}</span>
            </a>
            <details class="account-menu" name="header-dropdown">
                <summary class="account-toggle">
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="3.5" />
                        <path d="M5 20c0-3.5 3.1-5.8 7-5.8s7 2.3 7 5.8" />
                    </svg>
                    <span>Tài khoản</span>
                </summary>
                <div class="account-dropdown">
                    @auth
                        <a href="{{ route('profile.edit') }}">Hồ sơ của tôi</a>
                        @if (auth()->user()->canAccessAdminPanel())
                            <a href="/admin">Quản trị</a>
                        @endif
                        <form method="post" action="{{ route('logout') }}" class="account-logout">
                            @csrf
                            <button class="link-button" type="submit">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Đăng nhập</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Đăng ký</a>
                        @endif
                    @endauth
                </div>
            </details>
        </div>
    </div>
</header>
