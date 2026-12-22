@extends('layouts.site')

@section('title', $product->name)

@section('content')
    @php($prices = app(\App\Support\PriceCalculator::class))
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}">Sản phẩm</a><span aria-hidden="true">/</span>
            <span>{{ $product->name }}</span>
        </nav>
        <div class="product-detail">
            <div class="product-detail-image">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                @else
                    <span class="product-image-placeholder product-image-placeholder--large" aria-hidden="true">❄</span>
                @endif
            </div>
            <div>
                <p class="eyebrow eyebrow--blue">{{ $product->availabilityLabel() }}</p>
                <h1 class="page-title">{{ $product->name }}</h1>
                @if ($product->brand)
                    <p class="product-meta">Thương hiệu: {{ $product->brand->name }}</p>
                @endif
                @if ($product->categories->isNotEmpty())
                    <p class="product-meta">
                        Danh mục:
                        @foreach ($product->categories as $category)
                            <a class="text-link" href="{{ route('catalog', $category->slug) }}">{{ $category->name }}</a>@if (! $loop->last), @endif
                        @endforeach
                    </p>
                @endif
                @if ($product->sku)
                    <p class="product-meta">Mã sản phẩm: {{ $product->sku }}</p>
                @endif
                @if ($product->summary)
                    <p class="description">{{ $product->summary }}</p>
                @endif
                @if ($product->description)
                    <div class="description product-description">{{ $product->description }}</div>
                @endif
                @if ($product->canAcceptOrders() && $product->variants->isNotEmpty())
                    <form class="inline-order" method="post" action="{{ route('cart.store') }}" data-variant-form>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="variant_id">Chọn quy cách
                            <select id="variant_id" name="variant_id" required data-variant-selector>
                                <option value="" data-price-label="Chọn quy cách để xem giá" data-orderable="false">Chọn quy cách</option>
                                @foreach ($product->variants as $variant)
                                    @php($variantPrice = $prices->effectivePrice($variant))
                                    <option value="{{ $variant->id }}"
                                        data-price-label="{{ $variantPrice !== null ? number_format((float) $variantPrice, 0, ',', '.').' ₫' : 'Liên hệ báo giá' }}"
                                        data-orderable="{{ $variantPrice !== null ? 'true' : 'false' }}">
                                        {{ $variant->measurement_label }} —
                                        {{ $variantPrice !== null ? number_format((float) $variantPrice, 0, ',', '.').' ₫' : 'Liên hệ báo giá' }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <p class="price price--large" aria-live="polite" data-variant-price>Chọn quy cách để xem giá</p>
                        <label for="quantity">Số lượng
                            <input id="quantity" name="quantity" type="number" min="1" max="99" value="1" required>
                        </label>
                        <button class="button button--primary" type="submit" data-cart-submit disabled>Thêm vào giỏ hàng</button>
                    </form>
                @else
                    <p class="availability-note">
                        @if ($product->availability_status !== 'available')
                            Sản phẩm hiện tạm ngừng nhận đơn.
                        @else
                            Chưa có quy cách đang mở bán. Vui lòng liên hệ cửa hàng để được tư vấn.
                        @endif
                    </p>
                    <a class="button button--light" href="{{ route('contact') }}">Liên hệ</a>
                @endif
                <form class="favorite-form" method="post" action="{{ route('favorites.toggle', $product) }}">
                    @csrf
                    <button class="button button--light" type="submit">
                        {{ in_array($product->id, $favoriteIds, true) ? 'Bỏ yêu thích' : 'Thêm vào yêu thích' }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
