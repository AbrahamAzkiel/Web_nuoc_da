@extends('layouts.site')

@section('title', 'Đăng ký')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Tài khoản</p>
            <h1>Tạo tài khoản</h1>
            <form method="post" action="{{ route('register') }}">
                @csrf
                <label for="name">Họ và tên
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="email">Địa chỉ email
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password">Mật khẩu
                    <input id="password" type="password" name="password" autocomplete="new-password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password_confirmation">Xác nhận mật khẩu
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </label>
                <button class="button button--primary" type="submit">Đăng ký</button>
            </form>
            <p>Đã có tài khoản? <a class="text-link" href="{{ route('login') }}">Đăng nhập</a></p>
        </div>
    </section>
@endsection
