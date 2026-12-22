@extends('layouts.site')

@section('title', $category->name)

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            @foreach ($breadcrumbs as $breadcrumb)
                <span aria-hidden="true">/</span>
                @if ($breadcrumb['url'])
                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                @else
                    <span>{{ $breadcrumb['title'] }}</span>
                @endif
            @endforeach
        </nav>
        <p class="eyebrow eyebrow--blue">Danh mục sản phẩm</p>
        <h1 class="page-title">{{ $category->name }}</h1>

        @if ($categoryOptions->isNotEmpty())
            <div class="category-chips">
                @foreach ($categoryOptions as $option)
                    <a href="{{ route('catalog', $option->slug) }}">{{ $option->name }}</a>
                @endforeach
            </div>
        @endif

        @include('partials.catalog-filters', ['action' => route('catalog', $category->slug)])

        @if ($products->isNotEmpty())
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        @else
            <div class="empty-state">
                <p>Danh mục này hiện chưa có sản phẩm phù hợp.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Xem tất cả sản phẩm</a>
            </div>
        @endif
    </section>
@endsection
