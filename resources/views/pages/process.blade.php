@extends('layouts.site')

@section('title', 'Quy trình đặt hàng')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Quy trình</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Quy trình phục vụ</p>
        <h1 class="page-title">Từ lựa chọn đến giao hàng</h1>
        <div class="process-grid">
            <article class="process-card"><span>01</span><h2>Chọn loại đá</h2><p>Xem sản phẩm và thông tin giá đã được cửa hàng cập nhật.</p></article>
            <article class="process-card"><span>02</span><h2>Gửi yêu cầu</h2><p>Chọn số lượng, nhập thông tin nhận hàng và gửi đơn.</p></article>
            <article class="process-card"><span>03</span><h2>Xác nhận qua điện thoại</h2><p>Cơ sở chủ động liên hệ để xác nhận đơn, giá và thời gian giao.</p></article>
            <article class="process-card"><span>04</span><h2>Điều phối giao hàng</h2><p>Nhân sự và phương tiện được sắp xếp thủ công theo đơn đã xác nhận.</p></article>
            <article class="process-card"><span>05</span><h2>Giao hàng</h2><p>Đơn được giao theo thông tin và thời gian đã thống nhất với khách hàng.</p></article>
        </div>
        <p><a class="button button--primary" href="{{ route('products.index') }}">Chọn sản phẩm</a></p>
    </section>
@endsection
