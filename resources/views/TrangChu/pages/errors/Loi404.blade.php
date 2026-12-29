@extends('TrangChu.layouts.BoCuc')

@section('title', 'Không tìm thấy trang')

@section('content')
    {{-- Thông báo khi địa chỉ trang không tồn tại. --}}
    <section class="container section empty-state">
        <p class="error-code">404</p>
        <h1>Không tìm thấy trang</h1>
        <p>Rất tiếc, đường dẫn bạn truy cập không tồn tại.</p>
        <a class="button button--primary" href="{{ route('home') }}">Quay lại trang chủ</a>
    </section>
@endsection
