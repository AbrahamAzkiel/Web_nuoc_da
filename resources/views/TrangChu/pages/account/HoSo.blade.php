@extends('TrangChu.layouts.BoCuc')

@section('title', 'Tài khoản')

@section('content')
    {{-- Các biểu mẫu tài khoản: cập nhật hồ sơ, đổi mật khẩu và xóa tài khoản. --}}
    <section class="container section profile-grid">
        <form class="form-card" method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <h1>Thông tin tài khoản</h1>
            <label>Họ và tên
                <input name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Địa chỉ email
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="username" required>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button button--primary" type="submit">Lưu thông tin</button>
        </form>

        <form class="form-card" method="post" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')
            <h2>Đổi mật khẩu</h2>
            <label>Mật khẩu hiện tại
                <input type="password" name="current_password" autocomplete="current-password" required>
                @error('current_password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Mật khẩu mới
                <input type="password" name="password" autocomplete="new-password" required>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>Xác nhận mật khẩu mới
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <button class="button button--primary" type="submit">Cập nhật mật khẩu</button>
        </form>

        <form class="form-card" method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')
            <h2>Xóa tài khoản</h2>
            <p>Thao tác này sẽ xóa vĩnh viễn tài khoản và dữ liệu liên quan.</p>
            <label>Nhập mật khẩu để xác nhận
                <input type="password" name="password" autocomplete="current-password" required>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button button--danger" type="submit">Xóa tài khoản</button>
        </form>
    </section>
@endsection
