@extends('TrangChu.layouts.BoCuc')

@section('title', 'Xác minh email')

@section('content')
    {{-- Hướng dẫn xác minh email và cho phép gửi lại thư xác minh. --}}
    <section class="container section auth-wrap">
        <div class="form-card">
            <h1>Xác minh email</h1>
            <p>Cảm ơn bạn đã đăng ký. Hãy xác minh địa chỉ email bằng liên kết chúng tôi đã gửi.</p>
            <form method="post" action="{{ route('verification.send') }}">
                @csrf
                <button class="button button--primary" type="submit">Gửi lại email xác minh</button>
            </form>
            <form method="post" action="{{ route('logout') }}" class="form-spaced">
                @csrf
                <button class="button button--light" type="submit">Đăng xuất</button>
            </form>
        </div>
    </section>
@endsection
