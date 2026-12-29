@extends('TrangChu.layouts.BoCuc')

@section('title', 'Lỗi máy chủ')

@section('content')
    {{-- Thông báo lỗi máy chủ thân thiện, không hiển thị chi tiết nội bộ. --}}
    <section class="container section empty-state">
        <p class="error-code">500</p>
        <h1>Đã xảy ra lỗi máy chủ</h1>
        <p>Vui lòng thử lại sau.</p>
        <a class="button button--primary" href="{{ route('home') }}">Quay lại trang chủ</a>
    </section>
@endsection
