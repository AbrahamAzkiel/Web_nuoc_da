<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', $companyProfile->introduction ?? 'Danh mục sản phẩm nước đá và thông tin đặt hàng.')">
    <title>@yield('title', config('app.name')) | {{ $companyProfile->name ?? config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/ice-cubes.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.header')

    @include('partials.flash')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
