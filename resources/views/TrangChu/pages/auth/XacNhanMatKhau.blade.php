@extends('TrangChu.layouts.BoCuc')

@section('title', 'Xác nhận mật khẩu')

@section('content')
    {{-- Xác nhận mật khẩu hiện tại trước khi tiếp tục thao tác cần bảo vệ. --}}
    <section class="container section auth-wrap">
        <form class="form-card" method="post" action="{{ route('password.confirm') }}">
            @csrf
            <h1>Xác nhận mật khẩu</h1>
            <p>Đây là khu vực bảo mật. Vui lòng xác nhận mật khẩu để tiếp tục.</p>
            <label>Mật khẩu
                <input type="password" name="password" autocomplete="current-password" required autofocus>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button button--primary" type="submit">Xác nhận</button>
        </form>
    </section>
@endsection
