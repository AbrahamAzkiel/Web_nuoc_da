@extends('layouts.site')

@section('title', 'Tổng quan tài khoản')

@section('content')
    <section class="container section">
        <p class="eyebrow eyebrow--blue">Tài khoản</p>
        <h1 class="page-title">Tổng quan tài khoản</h1>
        <p>Bạn đã đăng nhập thành công.</p>
        <p><a class="text-link" href="{{ route('profile.edit') }}">Quản lý tài khoản</a></p>
        <p><a class="text-link" href="{{ route('orders.index') }}">Lịch sử đơn hàng</a></p>
        <p><a class="text-link" href="{{ route('products.index') }}">Tiếp tục mua hàng</a></p>
    </section>
@endsection
