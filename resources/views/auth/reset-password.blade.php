@extends('layouts.site')

@section('title', 'Đặt lại mật khẩu')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Tài khoản</p>
            <h1>Đặt lại mật khẩu</h1>
            <form method="post" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <label for="email">Địa chỉ email
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required autofocus>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password">Mật khẩu mới
                    <input id="password" type="password" name="password" autocomplete="new-password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password_confirmation">Xác nhận mật khẩu
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </label>
                <button class="button button--primary" type="submit">Lưu mật khẩu mới</button>
            </form>
        </div>
    </section>
@endsection
