@php
    $favoriteIds = json_decode(request()->cookie('favoriteProducts', '[]'), true) ?: [];
    $isFavorite = in_array($product->id, $favoriteIds);
    $price = $product->sale_price ?? $product->price;
@endphp
{{-- Thẻ sản phẩm dùng lại trong danh mục, giỏ hàng và danh sách yêu thích. --}}
<article class="product-card">
    <a class="product-image" href="{{ route('product', $product->slug) }}">
        <img src="{{ $product->getFirstImgUrl() }}" alt="{{ $product->name }}">
    </a>
    <div class="product-info">
        <p class="stock-label">{{ $product->quantity > 0 ? 'Còn hàng' : 'Tạm hết hàng' }}</p>
        <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
        <p class="price">{{ number_format((float) $price, 0, ',', '.') }} ₫</p>
        <div class="product-actions">
            @if ($product->quantity > 0)
                <form method="post" action="{{ route('cart.products.store') }}">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $product->slug }}">
                    <input type="hidden" name="quantity" value="1">
                    <button class="button button--primary" type="submit">Thêm vào giỏ</button>
                </form>
            @endif
            <form method="post" action="{{ route('favorites.toggle', $product) }}">
                @csrf
                <button class="button button--light" type="submit">{{ $isFavorite ? 'Bỏ yêu thích' : 'Yêu thích' }}</button>
            </form>
        </div>
    </div>
</article>
