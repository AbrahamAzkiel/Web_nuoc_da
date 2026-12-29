@extends('TrangChu.layouts.BoCuc')

@section('title', 'Đăng nhập')

@section('content')
    {{-- Biểu mẫu đăng nhập; có liên kết sang đăng ký và khôi phục mật khẩu. --}}
    <section class="container section auth-wrap">
        <form class="form-card" method="post" action="{{ route('login') }}">
            @csrf
            <h1>Đăng nhập</h1>
            @if (session('status')) <p class="field-success">{{ session('status') }}</p> @endif
            <label>Địa chỉ email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Mật khẩu
                <input type="password" name="password" autocomplete="current-password" required>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label>
            <button class="button button--primary" type="submit">Đăng nhập</button>
            <a class="text-link" href="{{ route('password.request') }}">Quên mật khẩu?</a>
            @if (Route::has('register'))
                <a class="text-link" href="{{ route('register') }}">Tạo tài khoản mới</a>
            @endif
        </form>
    </section>
@endsection
