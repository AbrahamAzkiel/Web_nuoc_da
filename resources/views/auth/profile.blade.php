@extends('layouts.site')

@section('title', 'Tài khoản')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Tài khoản</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Hồ sơ cá nhân</p>
        <h1 class="page-title">Thông tin tài khoản</h1>
        <p><a class="text-link" href="{{ route('orders.index') }}">Xem lịch sử đơn hàng</a></p>

        @if (! auth()->user()->hasVerifiedEmail())
            <div class="notice notice--error">
                <p>Email của bạn chưa được xác minh.</p>
                <form method="post" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="button button--light" type="submit">Gửi lại email xác minh</button>
                </form>
            </div>
        @endif

        <div class="profile-grid">
            <form class="form-card" method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <h2>Thông tin cá nhân</h2>
                <label for="name">Họ và tên
                    <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="email">Địa chỉ email
                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="username" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <button class="button button--primary" type="submit">Lưu thông tin</button>
            </form>

            <form class="form-card" method="post" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <h2>Đổi mật khẩu</h2>
                <label for="current_password">Mật khẩu hiện tại
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                    @error('current_password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="new_password">Mật khẩu mới
                    <input id="new_password" type="password" name="password" autocomplete="new-password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label for="password_confirmation">Xác nhận mật khẩu mới
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </label>
                <button class="button button--primary" type="submit">Cập nhật mật khẩu</button>
            </form>

            <form class="form-card" method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <h2>Xóa tài khoản</h2>
                <p>Thông tin đơn hàng đã lưu vẫn được giữ lại sau khi xóa tài khoản.</p>
                <label for="delete_password">Nhập mật khẩu để xác nhận
                    <input id="delete_password" type="password" name="password" autocomplete="current-password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <button class="button button--danger" type="submit">Xóa tài khoản</button>
            </form>
        </div>
    </section>
@endsection
