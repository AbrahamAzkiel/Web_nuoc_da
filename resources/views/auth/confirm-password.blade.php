@extends('layouts.site')

@section('title', 'Xác nhận mật khẩu')

@section('content')
    <section class="container section auth-wrap">
        <div class="form-card">
            <p class="eyebrow eyebrow--blue">Bảo mật</p>
            <h1>Xác nhận mật khẩu</h1>
            <p>Đây là khu vực bảo mật. Vui lòng xác nhận mật khẩu để tiếp tục.</p>
            <form method="post" action="{{ route('password.confirm') }}">
                @csrf
                <label for="password">Mật khẩu
                    <input id="password" type="password" name="password" autocomplete="current-password" required autofocus>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <button class="button button--primary" type="submit">Xác nhận</button>
            </form>
        </div>
    </section>
@endsection
