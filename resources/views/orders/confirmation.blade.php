@extends('layouts.site')

@section('title', 'Đặt hàng thành công')

@section('content')
    <section class="container section">
        <div class="empty-state">
            <p class="eyebrow eyebrow--blue">Đã ghi nhận yêu cầu</p>
            <h1 class="page-title">Cảm ơn bạn đã đặt hàng</h1>
            <p>Mã đơn hàng: <strong>{{ $orderCode }}</strong></p>
            <p>Cơ sở sẽ liên hệ để xác nhận thông tin và thời gian giao hàng.</p>
            <a class="button button--primary" href="{{ route('products.index') }}">Tiếp tục xem sản phẩm</a>
        </div>
    </section>
@endsection
