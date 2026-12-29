@extends('TrangChu.layouts.BoCuc')

@section('title', $title)

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('cart') }}">Giỏ hàng</a>
            <span aria-hidden="true">/</span>
            <span>Xác nhận đặt hàng</span>
        </nav>

        <h1 class="page-title">{{ $title }}</h1>
        <p>Kiểm tra sản phẩm và số lượng trong giỏ. Bạn không cần chọn lại mặt hàng.</p>

        <div class="cart-list">
            @php $tongTien = 0; @endphp
            @foreach ($orderItems as $item)
                @php
                    $product = $item['product'];
                    $soLuong = $item['quantity'];
                    $donGia = (float) ($product->sale_price ?? $product->price ?? 0);
                    $thanhTien = $donGia * $soLuong;
                    $tongTien += $thanhTien;
                @endphp
                <article class="cart-row">
                    <a class="cart-product-image" href="{{ route('product', $product->slug) }}">
                        <img src="{{ $product->getFirstImgUrl() }}" alt="{{ $product->name }}">
                    </a>
                    <div class="cart-product-info">
                        <a class="product-name" href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
                        <span>{{ number_format($donGia, 0, ',', '.') }} ₫ / sản phẩm</span>
                    </div>
                    <span>Số lượng: {{ $soLuong }}</span>
                    <strong>{{ number_format($thanhTien, 0, ',', '.') }} ₫</strong>
                </article>
            @endforeach
        </div>

        <div class="cart-total">
            <strong>Tổng cộng: {{ number_format($tongTien, 0, ',', '.') }} ₫</strong>
            <a class="button button--light" href="{{ route('cart') }}">Chỉnh sửa giỏ hàng</a>
        </div>

        <section class="order-section">
            <div class="order-intro">
                <p class="eyebrow eyebrow--blue">Thông tin giao hàng</p>
                <h2>Gửi yêu cầu đặt hàng</h2>
                <p>Cửa hàng sẽ liên hệ xác nhận đơn hàng và thời gian giao.</p>
            </div>
            <form class="order-form" method="post" action="{{ route('cart.checkout.store') }}">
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
                <button class="button button--primary" type="submit">Gửi yêu cầu đặt hàng</button>
            </form>
        </section>
    </section>
@endsection
