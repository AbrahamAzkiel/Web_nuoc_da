@extends('layouts.site')

@section('title', 'Đăng nhập')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Tài khoản</p>
            <h1>Đăng nhập</h1>
            <form method="post" action="{{ route('login') }}">
                @csrf
                <label for="email">Địa chỉ email
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password">Mật khẩu
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label class="checkbox-label" for="remember">
                    <input id="remember" type="checkbox" name="remember" value="1">
                    Ghi nhớ đăng nhập
                </label>
                <button class="button button--primary" type="submit">Đăng nhập</button>
            </form>
            <p><a class="text-link" href="{{ route('password.request') }}">Quên mật khẩu?</a></p>
            <p>Chưa có tài khoản? <a class="text-link" href="{{ route('register') }}">Đăng ký</a></p>
        </div>
    </section>
@endsection
