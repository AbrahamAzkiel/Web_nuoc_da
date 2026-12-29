@extends('TrangChu.layouts.BoCuc')

@section('title', $title)

@section('content')
    {{-- Các sản phẩm khách đã đánh dấu yêu thích trong trình duyệt. --}}
    <section class="container section">
        <nav class="breadcrumbs"><a href="{{ route('home') }}">Trang chủ</a><span>/</span><span>Yêu thích</span></nav>
        <h1 class="page-title">{{ $title }}</h1>
        @if ($favoriteProducts->isEmpty())
            <div class="empty-state">
                <p>Bạn chưa có sản phẩm yêu thích.</p>
                <a class="button button--primary" href="{{ route('home') }}#san-pham">Xem danh mục đá</a>
            </div>
        @else
            <div class="product-grid">
                @foreach ($favoriteProducts as $product)
                    @include('TrangChu.partials.TheSanPham', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>
@endsection
