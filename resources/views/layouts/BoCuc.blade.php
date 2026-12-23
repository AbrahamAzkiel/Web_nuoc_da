<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Chọn loại nước đá, xem quy cách và gửi yêu cầu giao hàng trực tuyến.')">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', 'Chọn loại nước đá, xem quy cách và gửi yêu cầu giao hàng trực tuyến.')">
    <meta property="og:type" content="website">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/ice-cubes.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/da-sach.css') }}">
</head>
<body>
    {{-- Thanh điều hướng dùng chung trên các trang storefront. --}}
    @include('partials.ThanhDieuHuong')

    {{-- Hiển thị thông báo thành công hoặc lỗi xác thực sau khi gửi biểu mẫu. --}}
    @if (session('status'))
        <div class="notice notice--success" role="status">{{ session('status') }}</div>
    @endif
    @if (session('success') && !session('status'))
        <div class="notice notice--success" role="status">{{ session('success') }}</div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="notice notice--error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Nội dung riêng của từng trang được chèn tại vị trí này. --}}
    <main>
        @yield('content')
    </main>

    {{-- Chân trang và thông tin liên hệ dùng chung. --}}
    @include('partials.ChanTrang')
</body>
</html>
