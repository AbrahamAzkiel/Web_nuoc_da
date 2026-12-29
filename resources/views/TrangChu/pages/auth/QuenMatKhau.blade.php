@extends('TrangChu.layouts.BoCuc')

@section('title', 'Quên mật khẩu')

@section('content')
    {{-- Nhận email để gửi liên kết đặt lại mật khẩu. --}}
    <section class="container section auth-wrap">
        <form class="form-card" method="post" action="{{ route('password.email') }}">
            @csrf
            <h1>Quên mật khẩu</h1>
            <p>Nhập địa chỉ email để nhận liên kết đặt lại mật khẩu.</p>
            <label>Địa chỉ email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button button--primary" type="submit">Gửi liên kết đặt lại mật khẩu</button>
        </form>
    </section>
@endsection
