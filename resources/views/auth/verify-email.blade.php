@extends('layouts.site')

@section('title', 'Xác minh email')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Tài khoản</p>
            <h1>Xác minh email</h1>
            <p>Cảm ơn bạn đã đăng ký. Hãy xác minh địa chỉ email bằng liên kết chúng tôi đã gửi.</p>
            <form method="post" action="{{ route('verification.send') }}">
                @csrf
                <button class="button button--primary" type="submit">Gửi lại email xác minh</button>
            </form>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="button button--light" type="submit">Đăng xuất</button>
            </form>
        </div>
    </section>
@endsection
