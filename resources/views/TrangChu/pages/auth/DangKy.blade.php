@extends('TrangChu.layouts.BoCuc')

@section('title', 'Đăng ký')

@section('content')
    {{-- Thu thập thông tin để tạo tài khoản khách hàng mới. --}}
    <section class="container section auth-wrap">
        <form class="form-card" method="post" action="{{ route('register') }}">
            @csrf
            <h1>Tạo tài khoản</h1>
            <label>Họ và tên
                <input name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Địa chỉ email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Mật khẩu
                <input type="password" name="password" autocomplete="new-password" required>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Xác nhận mật khẩu
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <button class="button button--primary" type="submit">Đăng ký</button>
            <a class="text-link" href="{{ route('login') }}">Đã có tài khoản? Đăng nhập</a>
        </form>
    </section>
@endsection
