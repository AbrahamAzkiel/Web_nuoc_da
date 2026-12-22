@extends('layouts.site')

@section('title', 'Khu vực giao hàng')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Khu vực giao hàng</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Thông tin giao hàng</p>
        <h1 class="page-title">Khu vực giao hàng</h1>
        <p class="description">Website hiện chưa có danh sách khu vực giao hàng chính thức. Vui lòng liên hệ cửa hàng để xác nhận khả năng giao đến địa chỉ của bạn trước khi đặt.</p>
        @if ($companyProfile->address)
            <p>Địa chỉ cơ sở: {{ $companyProfile->address }}</p>
        @endif
        @if ($companyProfile->phone)
            <p>Điện thoại xác nhận: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $companyProfile->phone) }}">{{ $companyProfile->phone }}</a></p>
        @endif
        <a class="button button--primary" href="{{ route('contact') }}">Thông tin liên hệ</a>
    </section>
@endsection
