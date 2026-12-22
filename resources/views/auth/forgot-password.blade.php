@extends('layouts.site')

@section('title', 'Quên mật khẩu')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Tài khoản</p>
            <h1>Quên mật khẩu</h1>
            <p>Nhập địa chỉ email để nhận liên kết đặt lại mật khẩu.</p>
            <form method="post" action="{{ route('password.email') }}">
                @csrf
                <label for="email">Địa chỉ email
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <button class="button button--primary" type="submit">Gửi liên kết đặt lại mật khẩu</button>
            </form>
            <p><a class="text-link" href="{{ route('login') }}">Quay lại đăng nhập</a></p>
        </div>
    </section>
@endsection
