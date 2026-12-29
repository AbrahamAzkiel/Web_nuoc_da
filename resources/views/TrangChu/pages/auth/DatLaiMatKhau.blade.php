@extends('TrangChu.layouts.BoCuc')

@section('title', 'Đặt lại mật khẩu')

@section('content')
    {{-- Nhập mật khẩu mới từ liên kết có token khôi phục hợp lệ. --}}
    <section class="container section auth-wrap">
        <form class="form-card" method="post" action="{{ route('password.store') }}">
            @csrf
            <h1>Đặt lại mật khẩu</h1>
            <input type="hidden" name="token" value="{{ $token }}">
            <label>Địa chỉ email
                <input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required autofocus>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Mật khẩu mới
                <input type="password" name="password" autocomplete="new-password" required>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Xác nhận mật khẩu
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <button class="button button--primary" type="submit">Lưu mật khẩu mới</button>
        </form>
    </section>
@endsection
