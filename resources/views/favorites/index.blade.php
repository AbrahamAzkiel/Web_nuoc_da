@extends('layouts.site')

@section('title', 'Yêu thích')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Yêu thích</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Danh sách cá nhân</p>
        <h1 class="page-title">Sản phẩm yêu thích</h1>
        @if ($products->isEmpty())
            <div class="empty-state">
                <p>Bạn chưa có sản phẩm yêu thích.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Xem sản phẩm</a>
            </div>
        @else
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
        @endif
    </section>
@endsection
