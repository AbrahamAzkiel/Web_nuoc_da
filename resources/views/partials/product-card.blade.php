@php
    $isFavorite = in_array($product->id, $favoriteIds ?? [], true);
@endphp
<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product->slug) }}">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        @else
            <span class="product-image-placeholder" aria-hidden="true">❄</span>
        @endif
    </a>
    <div class="product-info">
        <p class="stock-label">{{ $product->availabilityLabel() }}</p>
        <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
        @if ($product->brand)
            <p class="product-meta">{{ $product->brand->name }}</p>
        @endif
        <p class="price">
            @if ($product->variants->isNotEmpty())
                Giá theo quy cách
            @else
                Liên hệ để cập nhật quy cách và giá
            @endif
        </p>
        <div class="product-actions">
            <a class="button button--primary" href="{{ route('products.show', $product->slug) }}">
                {{ $product->variants->isNotEmpty() ? 'Chọn quy cách' : 'Xem thông tin' }}
            </a>
            <form method="post" action="{{ route('favorites.toggle', $product) }}">
                @csrf
                <button class="button button--light" type="submit">{{ $isFavorite ? 'Bỏ yêu thích' : 'Yêu thích' }}</button>
            </form>
        </div>
    </div>
</article>
