@extends('layouts.site')

@section('title', 'Lịch sử đơn hàng')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Đơn hàng</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Tài khoản</p>
        <h1 class="page-title">Lịch sử đơn hàng</h1>
        @if ($orders->isEmpty())
            <div class="empty-state">
                <p>Bạn chưa có đơn hàng.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Xem sản phẩm</a>
            </div>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    <article class="order-card">
                        <div>
                            <h2><a href="{{ route('orders.show', $order) }}">Đơn hàng {{ $order->order_code }}</a></h2>
                            <p>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p>Trạng thái: {{ $order->statusLabel() }}</p>
                        </div>
                        <strong>{{ number_format((float) $order->total, 0, ',', '.') }} ₫</strong>
                        <a class="button button--light" href="{{ route('orders.show', $order) }}">Xem chi tiết</a>
                    </article>
                @endforeach
            </div>
            <div class="pagination">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
