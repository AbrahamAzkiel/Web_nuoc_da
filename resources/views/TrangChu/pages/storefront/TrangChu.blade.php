@extends('TrangChu.layouts.BoCuc')

@section('title', $title)
@section('meta_description', $metaDescription)

@section('content')
    {{-- Phần mở đầu: giới thiệu nhanh cửa hàng và dẫn tới giá/biểu mẫu đặt hàng. --}}
    <section class="hero hero--home">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="hero-label"><span aria-hidden="true"></span> {{ $shopSettings->hero_label }}</p>
                <h1>{{ $shopSettings->hero_title }}</h1>
                <p class="hero-description">{{ $shopSettings->hero_description }}</p>
                <div class="hero-actions">
                    <a class="button button--white" href="#bang-gia">Bảng giá</a>
                    <a class="button button--outline" href="#dat-hang">Đặt hàng nhanh</a>
                </div>
                <div class="hero-points">
                    <span>Đá viên</span>
                    <span>Đá bi</span>
                    <span>Đá cây</span>
                    <span>Quy cách theo sản phẩm</span>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-card">
                    <img src="{{ asset('img/da-vien.png') }}" alt="Đá viên trong, dùng để ướp lạnh đồ uống">
                    <p>Chọn loại đá theo nhu cầu sử dụng</p>
                </div>
                <span class="hero-orbit hero-orbit--one" aria-hidden="true"></span>
                <span class="hero-orbit hero-orbit--two" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    {{-- Giới thiệu ngắn về cách khách chọn và đặt nước đá. --}}
    <section id="gioi-thieu" class="container intro-section">
        <div class="intro-copy">
            <p class="eyebrow eyebrow--blue">Giới thiệu</p>
            <h2>{{ $shopSettings->intro_title }}</h2>
            <p>{{ $shopSettings->intro_description }}</p>
        </div>
        <div class="intro-points">
            <article>
                <span aria-hidden="true">01</span>
                <div><h3>Dễ đối chiếu</h3><p>Tên sản phẩm và quy cách được trình bày rõ ràng.</p></div>
            </article>
            <article>
                <span aria-hidden="true">02</span>
                <div><h3>Chủ động đặt</h3><p>Gửi nhu cầu trực tuyến, không cần tạo tài khoản.</p></div>
            </article>
            <article>
                <span aria-hidden="true">03</span>
                <div><h3>Xác nhận trước</h3><p>Đơn hàng được trao đổi lại trước khi chốt.</p></div>
            </article>
        </div>
    </section>

    {{-- Danh mục sản phẩm lấy từ cơ sở dữ liệu. --}}
    <section id="danh-muc" class="container section">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow--blue">Danh mục</p>
                <h2>Tìm loại đá phù hợp</h2>
            </div>
            <p class="section-aside">Mở danh mục để xem các sản phẩm và quy cách hiện có.</p>
        </div>
        <div class="category-grid">
            @forelse ($danhMucMenu as $danhMuc)
                <a class="category-card" href="{{ route('catalog', $danhMuc->slug) }}">
                    <span class="category-icon" aria-hidden="true">❄</span>
                    <span class="category-card-copy">
                        <strong>{{ $danhMuc->name }}</strong>
                        <small>Xem sản phẩm trong danh mục</small>
                    </span>
                    <span class="category-arrow" aria-hidden="true">↗</span>
                </a>
            @empty
                <p class="empty-note">Danh mục đang được cập nhật. Bạn vẫn có thể gửi yêu cầu để hỏi sản phẩm phù hợp.</p>
            @endforelse
        </div>
    </section>

    {{-- Bảng giá lấy từ sản phẩm đang hoạt động trong cửa hàng. --}}
    <section id="bang-gia" class="price-section">
        <div class="container section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow eyebrow--blue">Sản phẩm & giá</p>
                    <h2>Bảng giá tham khảo</h2>
                </div>
                <p class="section-aside">Giá hiển thị theo dữ liệu sản phẩm trong cửa hàng.</p>
            </div>
            @if ($sanPhamNoiBat->isNotEmpty())
                <div class="price-table-wrap">
                    <table class="price-table">
                        <thead>
                            <tr><th scope="col">Sản phẩm / quy cách</th><th scope="col">Giá</th><th scope="col"><span class="visually-hidden">Chi tiết</span></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($sanPhamNoiBat as $product)
                                <tr>
                                    <td>
                                        <a class="price-product-name" href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
                                        <span class="price-product-note">{{ $product->quantity > 0 ? 'Đang có hàng' : 'Tạm hết hàng' }}</span>
                                    </td>
                                    <td class="price-value">
                                        @if ($product->sale_price ?? $product->price)
                                            {{ number_format((float) ($product->sale_price ?? $product->price), 0, ',', '.') }} ₫
                                        @else
                                            Liên hệ
                                        @endif
                                    </td>
                                    <td><a class="table-link" href="{{ route('product', $product->slug) }}">Xem chi tiết <span aria-hidden="true">→</span></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="price-empty">
                    <p>Bảng giá đang được cập nhật. Gửi loại đá và số lượng để cửa hàng phản hồi thông tin phù hợp.</p>
                    <a class="text-link" href="#dat-hang">Gửi yêu cầu đặt hàng <span aria-hidden="true">→</span></a>
                </div>
            @endif
        </div>
    </section>

    {{-- Tóm tắt các bước từ chọn hàng đến xác nhận giao. --}}
    <section id="quy-trinh" class="container section process-section">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow--blue">Cách đặt hàng</p>
                <h2>Từ lựa chọn đến giao nhận</h2>
            </div>
        </div>
        <div class="process-grid">
            <article class="process-card"><span>01</span><h3>Chọn sản phẩm</h3><p>Tham khảo loại đá, quy cách và giá đang hiển thị.</p></article>
            <article class="process-card"><span>02</span><h3>Gửi thông tin</h3><p>Điền số điện thoại, địa chỉ nhận và số lượng cần đặt.</p></article>
            <article class="process-card"><span>03</span><h3>Chờ xác nhận</h3><p>Cửa hàng liên hệ để thống nhất đơn hàng và thời gian giao.</p></article>
        </div>
    </section>

    {{-- Phạm vi giao hàng và địa chỉ được quản lý trong trang admin. --}}
    <section id="khu-vuc" class="delivery-section">
        <div class="container delivery-panel">
            <div>
                <p class="eyebrow">Khu vực giao hàng</p>
                <h2>Kiểm tra khả năng giao đến địa chỉ của bạn</h2>
                <p>{{ $shopSettings->service_area ?: config('ice_shop.service_area') ?: 'Phạm vi giao phụ thuộc vào địa chỉ và số lượng đặt. Gửi thông tin để cửa hàng xác nhận trước khi chốt đơn.' }}</p>
                @if ($shopSettings->address)
                    <p>Địa chỉ cửa hàng: {{ $shopSettings->address }}</p>
                @endif
            </div>
            <a class="button button--white" href="#dat-hang">Nhập địa chỉ nhận hàng</a>
        </div>
    </section>

    {{-- Biểu mẫu nhận thông tin khách và gửi yêu cầu đặt hàng nhanh. --}}
    <section id="dat-hang" class="container section order-section">
        <div class="order-intro">
            <p class="eyebrow eyebrow--blue">Đặt hàng nhanh</p>
            <h2>Gửi yêu cầu giao nước đá</h2>
            <p>Điền thông tin nhận hàng và mặt hàng cần mua. Cửa hàng sẽ liên hệ xác nhận giá, số lượng và lịch giao.</p>
            @if ($shopSettings->phone || $shopSettings->zalo_url || config('ice_shop.phone') || config('ice_shop.zalo_url'))
                <div class="order-contact-links">
                    @if ($shopSettings->phone || config('ice_shop.phone'))
                        @php($phone = $shopSettings->phone ?: config('ice_shop.phone'))
                        <a class="text-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">Gọi {{ $phone }}</a>
                    @endif
                    @if ($shopSettings->zalo_url || config('ice_shop.zalo_url'))
                        <a class="text-link" href="{{ $shopSettings->zalo_url ?: config('ice_shop.zalo_url') }}" target="_blank" rel="noopener noreferrer">Nhắn Zalo</a>
                    @endif
                </div>
            @endif
        </div>
        <form class="order-form" method="post" action="{{ route('quick-order.store') }}">
            @csrf
            <label>Họ và tên
                <input name="name" value="{{ old('name') }}" autocomplete="name" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Số điện thoại
                <input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required>
                @error('phone') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Địa chỉ giao hàng
                <input name="address" value="{{ old('address') }}" autocomplete="street-address" required>
                @error('address') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Loại đá
                <select name="ice_type" required>
                    <option value="">Chọn loại đá</option>
                    @foreach ($danhMucMenu as $danhMuc)
                        <option value="{{ $danhMuc->slug }}" @selected(old('ice_type') === $danhMuc->slug)>{{ $danhMuc->name }}</option>
                    @endforeach
                </select>
                @error('ice_type') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Số lượng bao
                <input name="quantity" type="number" min="1" max="999" value="{{ old('quantity', 1) }}" required>
                @error('quantity') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button button--primary" type="submit">Gửi yêu cầu đặt hàng</button>
        </form>
    </section>
@endsection
