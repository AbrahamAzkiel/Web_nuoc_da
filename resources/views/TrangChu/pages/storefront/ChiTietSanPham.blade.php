@extends('TrangChu.layouts.BoCuc')

@section('title', $title)

@section('content')
    {{-- Thông tin chi tiết sản phẩm, thuộc tính, giá và nút thêm vào giỏ hàng. --}}
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            @foreach ($breadcrumbs as $breadcrumb)
                <span aria-hidden="true">/</span>
                @if ($breadcrumb['url'] !== 'javascript:void(0);')
                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                @else
                    <span>{{ $breadcrumb['title'] }}</span>
                @endif
            @endforeach
        </nav>
        <div class="product-detail">
            <div class="product-detail-image">
                <img src="{{ $product->getFirstImgUrl() }}" alt="{{ $product->name }}">
            </div>
            <div>
                <p class="eyebrow eyebrow--blue">{{ $product->quantity > 0 ? 'Còn hàng' : 'Tạm hết hàng' }}</p>
                <h1 class="page-title">{{ $product->name }}</h1>
                <p class="price price--large">{{ number_format((float) ($product->sale_price ?? $product->price), 0, ',', '.') }} ₫</p>
                <p class="description">{{ $product->description }}</p>
                @if ($product->quantity > 0)
                    <form class="inline-order" method="post" action="{{ route('cart.products.store') }}">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $product->slug }}">
                        <label>Số lượng
                            <input name="quantity" type="number" min="1" max="99" value="1" required>
                        </label>
                        <button class="button button--primary" type="submit">Thêm vào giỏ hàng</button>
                    </form>
                @endif
                <a class="text-link" href="{{ route('home') }}#dat-hang">Hoặc gửi yêu cầu đặt nhanh</a>
            </div>
        </div>
    </section>
@endsection
