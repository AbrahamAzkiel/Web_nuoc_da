@extends('TrangChu.layouts.BoCuc')

@section('title', $title)

@section('content')
    {{-- Danh mục hiện tại, các danh mục liên quan và danh sách sản phẩm đã lọc. --}}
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
        <h1 class="page-title">{{ $title }}</h1>

        @if ($categorySiblings->isNotEmpty())
            <div class="category-chips">
                @foreach ($categorySiblings as $sibling)
                    <a href="{{ route('catalog', $sibling->slug) }}">{{ $sibling->name }}</a>
                @endforeach
            </div>
        @endif

        @if ($products->count())
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('TrangChu.partials.TheSanPham', ['product' => $product])
                @endforeach
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        @else
            <div class="empty-state">
                <p>Danh mục này hiện chưa có sản phẩm.</p>
                <a class="button button--primary" href="{{ route('home') }}#dat-hang">Đặt nước đá</a>
            </div>
        @endif
    </section>
@endsection
