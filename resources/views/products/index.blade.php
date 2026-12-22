@extends('layouts.site')

@section('title', 'Sản phẩm')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Sản phẩm</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Danh mục sản phẩm</p>
        <h1 class="page-title">Sản phẩm</h1>

        @include('partials.catalog-filters', ['action' => route('products.index')])

        @if ($products->isNotEmpty())
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        @else
            <div class="empty-state">
                <p>Hiện chưa có sản phẩm phù hợp với điều kiện tìm kiếm.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Xóa bộ lọc</a>
            </div>
        @endif
    </section>
@endsection
