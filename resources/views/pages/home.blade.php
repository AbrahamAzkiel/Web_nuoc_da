@extends('layouts.site')

@section('title', 'Trang chủ')
@section('meta_description', $companyProfile->introduction)

@section('content')
    <section class="hero hero--home">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="hero-label"><span aria-hidden="true"></span> Nước đá cho sinh hoạt và kinh doanh</p>
                <h1>{{ $companyProfile->name }}<br><span>{{ $companyProfile->tagline }}</span></h1>
                <p class="hero-description">{{ $companyProfile->introduction }}</p>
                <div class="hero-actions">
                    <a class="button button--white" href="{{ route('products.index') }}">Xem sản phẩm</a>
                    <a class="button button--outline" href="{{ route('cart.index') }}">Xem giỏ hàng</a>
                </div>
                <div class="hero-points">
                    <span>Sản phẩm từ cửa hàng</span>
                    <span>Giá và tồn kho theo dữ liệu hiện có</span>
                    <span>Gửi yêu cầu đặt hàng trực tuyến</span>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-card">
                    <img src="{{ asset('img/da-vien.png') }}" alt="Nước đá viên">
                    <p>Chọn sản phẩm phù hợp với nhu cầu</p>
                </div>
                <span class="hero-orbit hero-orbit--one" aria-hidden="true"></span>
                <span class="hero-orbit hero-orbit--two" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    <section id="gioi-thieu" class="container intro-section">
        <div class="intro-copy">
            <p class="eyebrow eyebrow--blue">Giới thiệu</p>
            <h2>{{ $companyProfile->tagline ?: $companyProfile->name }}</h2>
            <p>{{ $companyProfile->introduction }}</p>
            <a class="text-link" href="{{ route('about') }}">Tìm hiểu về công ty <span aria-hidden="true">→</span></a>
        </div>
        <div class="intro-points">
            <article>
                <span aria-hidden="true">01</span>
                <div><h3>Xem sản phẩm</h3><p>Danh sách lấy trực tiếp từ catalog của cửa hàng.</p></div>
            </article>
            <article>
                <span aria-hidden="true">02</span>
                <div><h3>Kiểm tra thông tin</h3><p>Giá và tình trạng kho hiển thị theo dữ liệu đã cấu hình.</p></div>
            </article>
            <article>
                <span aria-hidden="true">03</span>
                <div><h3>Gửi yêu cầu đặt hàng</h3><p>Có thể đặt hàng không cần tài khoản; cơ sở sẽ liên hệ xác nhận.</p></div>
            </article>
        </div>
    </section>

    <section id="danh-muc" class="container section">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow--blue">Danh mục</p>
                <h2>Tìm loại đá phù hợp</h2>
            </div>
            <p class="section-aside">Mở danh mục để xem các sản phẩm hiện có.</p>
        </div>
        <div class="category-grid">
            @forelse ($categories as $category)
                <a class="category-card" href="{{ route('catalog', $category->slug) }}">
                    <span class="category-icon" aria-hidden="true">❄</span>
                    <span class="category-card-copy">
                        <strong>{{ $category->name }}</strong>
                        <small>Xem sản phẩm trong danh mục</small>
                    </span>
                    <span class="category-arrow" aria-hidden="true">↗</span>
                </a>
                @foreach ($category->children as $child)
                    <a class="category-card" href="{{ route('catalog', $child->slug) }}">
                        <span class="category-icon" aria-hidden="true">❄</span>
                        <span class="category-card-copy">
                            <strong>{{ $child->name }}</strong>
                            <small>{{ $category->name }}</small>
                        </span>
                        <span class="category-arrow" aria-hidden="true">↗</span>
                    </a>
                @endforeach
            @empty
                <p class="empty-note">Danh mục đang được cập nhật. Bạn vẫn có thể xem toàn bộ sản phẩm.</p>
            @endforelse
        </div>
    </section>

    <section id="bang-gia" class="price-section">
        <div class="container section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow eyebrow--blue">Sản phẩm & giá</p>
                    <h2>Sản phẩm nổi bật</h2>
                </div>
                <a class="text-link" href="{{ route('prices') }}">Xem bảng giá</a>
            </div>
            @if ($featuredProducts->isNotEmpty())
                <div class="product-grid">
                    @foreach ($featuredProducts as $product)
                        @include('partials.product-card', ['product' => $product, 'favoriteIds' => $favoriteIds])
                    @endforeach
                </div>
            @else
                <div class="price-empty">
                    <p>Hiện chưa có sản phẩm nổi bật.</p>
                    <a class="text-link" href="{{ route('products.index') }}">Xem danh sách sản phẩm <span aria-hidden="true">→</span></a>
                </div>
            @endif
        </div>
    </section>

    <section id="quy-trinh" class="container section process-section">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow--blue">Cách đặt hàng</p>
                <h2>Từ lựa chọn đến giao hàng</h2>
            </div>
        </div>
        <div class="process-grid">
            <article class="process-card"><span>01</span><h3>Chọn sản phẩm</h3><p>Chọn loại đá và số lượng cần đặt.</p></article>
            <article class="process-card"><span>02</span><h3>Gửi yêu cầu</h3><p>Nhập thông tin nhận hàng và ghi chú.</p></article>
            <article class="process-card"><span>03</span><h3>Xác nhận</h3><p>Cơ sở liên hệ để xác nhận đơn và thời gian giao.</p></article>
            <article class="process-card"><span>04</span><h3>Điều phối</h3><p>Phương tiện và nhân sự được sắp xếp thủ công.</p></article>
            <article class="process-card"><span>05</span><h3>Giao hàng</h3><p>Giao theo thông tin đã thống nhất.</p></article>
        </div>
        <p><a class="button button--primary" href="{{ route('process') }}">Xem quy trình</a></p>
    </section>

    <section id="khu-vuc" class="delivery-section">
        <div class="container delivery-panel">
            <div>
                <p class="eyebrow">Liên hệ</p>
                <h2>Xác nhận khu vực giao hàng</h2>
                <p>Liên hệ cửa hàng để xác nhận khả năng giao đến địa chỉ của bạn.</p>
            </div>
            <a class="button button--white" href="{{ route('delivery-areas') }}">Khu vực giao hàng</a>
        </div>
    </section>
@endsection
