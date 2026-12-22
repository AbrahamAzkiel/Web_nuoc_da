@extends('layouts.site')

@section('title', 'Bảng giá')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Bảng giá</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Giá theo dữ liệu cửa hàng</p>
        <h1 class="page-title">Bảng giá sản phẩm</h1>
        <p class="description">Giá chỉ hiển thị khi đã được cửa hàng cập nhật. Với sản phẩm chưa có giá, vui lòng liên hệ để được báo giá.</p>

        @if ($products->isNotEmpty())
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        @else
            <div class="empty-state">
                <p>Chưa có sản phẩm để hiển thị.</p>
                <a class="button button--primary" href="{{ route('contact') }}">Liên hệ cửa hàng</a>
            </div>
        @endif
    </section>
@endsection
