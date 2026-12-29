@extends('TrangChu.layouts.BoCuc')

@section('title', 'Tổng quan')

@section('content')
    {{-- Trang tổng quan tài khoản sau khi người dùng đăng nhập. --}}
    <section class="container section">
        <div class="form-card">
            <h1>Tổng quan tài khoản</h1>
            <p>Bạn đã đăng nhập thành công.</p>
            <a class="button button--primary" href="{{ route('home') }}">Tiếp tục mua hàng</a>
        </div>
    </section>
@endsection
