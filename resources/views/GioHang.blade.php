@extends('layouts.BoCuc')

@section('title', $title)

@section('content')
    {{-- Danh sách sản phẩm trong giỏ; biểu mẫu cho phép sửa số lượng hoặc xóa hàng. --}}
    <section class="container section">
        <nav class="breadcrumbs"><a href="{{ route('home') }}">Trang chủ</a><span>/</span><span>Giỏ hàng</span></nav>
        <h1 class="page-title">{{ $title }}</h1>

        @if ($cartProducts->isEmpty())
            <div class="empty-state">
                <p>Giỏ hàng đang trống.</p>
                <a class="button button--primary" href="{{ route('home') }}#san-pham">Xem các loại đá</a>
            </div>
        @else
            @php $tongTien = 0; @endphp
            <div class="cart-list">
                @foreach ($cartProducts as $product)
                    @php
                        $soLuong = (int) ($quantities[$product->id] ?? 1);
                        $donGia = (float) ($product->sale_price ?? $product->price ?? 0);
                        $tongTien += $donGia * $soLuong;
                    @endphp
                    <article class="cart-row">
                        <a class="cart-product-image" href="{{ route('product', $product->slug) }}">
                            <img src="{{ $product->getFirstImgUrl() }}" alt="{{ $product->name }}">
                        </a>
                        <div class="cart-product-info">
                            <a class="product-name" href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
                            <span>{{ number_format($donGia, 0, ',', '.') }} ₫ / sản phẩm</span>
                        </div>
                        <form class="inline-order" method="post" action="{{ route('cart.products.update', $product) }}">
                            @csrf
                            @method('PATCH')
                            <label>Số lượng
                                <input name="quantity" type="number" min="1" max="99" value="{{ $soLuong }}" required>
                            </label>
                            <button class="button button--light" type="submit">Cập nhật</button>
                        </form>
                        <strong>{{ number_format($donGia * $soLuong, 0, ',', '.') }} ₫</strong>
                        <form method="post" action="{{ route('cart.products.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button class="button button--light" type="submit">Xóa</button>
                        </form>
                    </article>
                @endforeach
            </div>
            <div class="cart-total">
                <strong>Tổng cộng: {{ number_format($tongTien, 0, ',', '.') }} ₫</strong>
                <a class="button button--primary" href="{{ route('home') }}#dat-hang">Đặt hàng nhanh</a>
            </div>
        @endif
    </section>
@endsection
