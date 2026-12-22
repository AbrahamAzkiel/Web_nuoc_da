<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="{{ route('home') }}">
            <span aria-hidden="true">❄</span>
            {{ $companyProfile->name ?? config('app.name') }}
        </a>

        <nav class="main-nav" aria-label="Điều hướng chính">
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('about') }}">Giới thiệu</a>
            <a href="{{ route('products.index') }}">Sản phẩm</a>
            <a href="{{ route('prices') }}">Bảng giá</a>
            <a href="{{ route('process') }}">Quy trình</a>
            <a href="{{ route('delivery-areas') }}">Giao hàng</a>
            <a href="{{ route('contact') }}">Liên hệ</a>
        </nav>

        <form class="header-search" method="get" action="{{ route('products.index') }}" role="search">
            <label class="visually-hidden" for="site-search">Tìm sản phẩm</label>
            <input id="site-search" type="search" name="search" value="{{ request('search') }}" placeholder="Tìm sản phẩm">
            <button type="submit" aria-label="Tìm kiếm">Tìm</button>
        </form>

        <div class="header-actions">
            <a class="header-icon-link" href="{{ route('favorites.index') }}" aria-label="Sản phẩm yêu thích" title="Yêu thích">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.8 2.3Z" />
                </svg>
                <span>Yêu thích</span>
            </a>
            <a class="header-icon-link" href="{{ route('cart.index') }}" aria-label="Giỏ hàng" title="Giỏ hàng">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 8H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>
                <span>Giỏ hàng</span>
            </a>
            <details class="account-menu">
                <summary class="account-toggle">Tài khoản</summary>
                <div class="account-dropdown">
                    @auth
                        <a href="{{ route('profile.edit') }}">Hồ sơ của tôi</a>
                        <a href="{{ route('orders.index') }}">Đơn hàng</a>
                        @if (auth()->user()->is_admin)
                            <a href="{{ url('/admin') }}">Quản trị</a>
                        @endif
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="link-button" type="submit">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Đăng nhập</a>
                        <a href="{{ route('register') }}">Đăng ký</a>
                    @endauth
                </div>
            </details>
        </div>
    </div>

    @if ($navCategories->isNotEmpty())
        <nav class="category-nav" aria-label="Danh mục sản phẩm">
            <div class="container category-nav-row">
                @foreach ($navCategories as $category)
                    <a href="{{ route('catalog', $category->slug) }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </nav>
    @endif
</header>
