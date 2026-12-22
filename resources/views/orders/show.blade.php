@extends('layouts.site')

@section('title', 'Đơn hàng '.$order->order_code)

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span>
            <a href="{{ route('orders.index') }}">Đơn hàng</a><span aria-hidden="true">/</span>
            <span>{{ $order->order_code }}</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Chi tiết đơn hàng</p>
        <h1 class="page-title">Đơn hàng {{ $order->order_code }}</h1>
        <div class="order-detail-card">
            <p>Trạng thái: <strong>{{ $order->statusLabel() }}</strong></p>
            <p>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p>Người nhận: {{ $order->customer_name }}</p>
            <p>Email: {{ $order->customer_email }}</p>
            <p>Số điện thoại: {{ $order->phone }}</p>
            <p>Địa chỉ: {{ $order->address }}</p>
            @if ($order->delivery_area)
                <p>Khu vực giao hàng: {{ $order->delivery_area }}</p>
            @endif
            @if ($order->notes)
                <p>Ghi chú: {{ $order->notes }}</p>
            @endif
            <h2>Sản phẩm</h2>
            <ul class="checkout-items">
                @foreach ($order->items as $item)
                    <li>
                        <span>
                            {{ $item->product_name }} × {{ $item->quantity }}
                            @if ($item->variant_specification)
                                — {{ $item->variant_specification }}
                            @endif
                            @if ($item->sku)
                                <small>(SKU: {{ $item->sku }})</small>
                            @endif
                        </span>
                        <strong>
                            {{ number_format((float) $item->line_total, 0, ',', '.') }} ₫
                            <small>({{ number_format((float) $item->unit_price, 0, ',', '.') }} ₫ / quy cách)</small>
                        </strong>
                    </li>
                @endforeach
            </ul>
            <p class="checkout-total"><strong>Tổng cộng: {{ number_format((float) $order->total, 0, ',', '.') }} ₫</strong></p>
        </div>
        <p><a class="text-link" href="{{ route('orders.index') }}">Quay lại lịch sử đơn hàng</a></p>
    </section>
@endsection
