@extends('layouts.site')

@section('title', 'Giỏ hàng')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Giỏ hàng</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Đơn hàng</p>
        <h1 class="page-title">Giỏ hàng</h1>

        @if (count($cart['items']) === 0)
            <div class="empty-state">
                <p>Giỏ hàng đang trống.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Xem sản phẩm</a>
            </div>
        @else
            <div class="cart-list">
                @foreach ($cart['items'] as $item)
                    <article class="cart-row">
                        <a class="cart-product-image" href="{{ $item['product'] ? route('products.show', $item['product']->slug) : route('products.index') }}">
                            @if ($item['product']?->image_url)
                                <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}">
                            @else
                                <span aria-hidden="true">❄</span>
                            @endif
                        </a>
                        <div class="cart-product-info">
                            <a class="product-name" href="{{ $item['product'] ? route('products.show', $item['product']->slug) : route('products.index') }}">
                                {{ $item['product']?->name ?? 'Sản phẩm không còn tồn tại' }}
                            </a>
                            @if ($item['variant'])
                                <span>Quy cách: {{ $item['variant']->measurement_label }}</span>
                            @endif
                            <span>
                                @if ($item['unit_price'] !== null)
                                    {{ number_format((float) $item['unit_price'], 0, ',', '.') }} ₫ / quy cách
                                @else
                                    Chưa có giá
                                @endif
                            </span>
                            @unless ($item['available'])
                                <span class="field-error">Sản phẩm hoặc quy cách hiện không đủ điều kiện đặt hàng.</span>
                            @endunless
                            @if ($item['price_changed'])
                                <span class="field-error">Giá đã thay đổi. Tổng tiền được tính theo giá hiện tại.</span>
                            @endif
                        </div>
                        @if ($item['product'])
                            <form class="inline-order" method="post" action="{{ route('cart.update', $item['product']) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                                <label for="quantity-{{ $item['variant_id'] }}">Số lượng
                                    <input id="quantity-{{ $item['variant_id'] }}" name="quantity" type="number" min="1" max="99" value="{{ $item['quantity'] }}" required>
                                </label>
                                <button class="button button--light" type="submit">Cập nhật</button>
                            </form>
                        @else
                            <span>Số lượng: {{ $item['quantity'] }}</span>
                        @endif
                        <strong>
                            @if ($item['line_total'] !== null)
                                {{ number_format((float) $item['line_total'], 0, ',', '.') }} ₫
                            @else
                                —
                            @endif
                        </strong>
                        <form method="post" action="{{ route('cart.destroy', $item['product_id']) }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                            <button class="button button--light" type="submit">Xóa</button>
                        </form>
                    </article>
                @endforeach
            </div>

            <div class="cart-total">
                @if ($cart['price_changed'])
                    <p class="field-error">Giá của ít nhất một quy cách đã thay đổi. Vui lòng xem lại đơn giá hiện tại trước khi tiếp tục.</p>
                @endif
                <strong>
                    Tổng cộng:
                    @if ($cart['subtotal'] !== null)
                        {{ number_format((float) $cart['subtotal'], 0, ',', '.') }} ₫
                    @else
                        Cần kiểm tra giá và tình trạng sản phẩm
                    @endif
                </strong>
                <a class="button button--primary" href="{{ route('checkout') }}">Tiến hành đặt hàng</a>
            </div>
        @endif
    </section>
@endsection
