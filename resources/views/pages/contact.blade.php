@extends('layouts.site')

@section('title', 'Liên hệ')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Liên hệ</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Liên hệ</p>
        <h1 class="page-title">{{ $companyProfile->name }}</h1>
        <div class="contact-card">
            @if ($companyProfile->address)
                <address>{{ $companyProfile->address }}</address>
            @endif
            @if ($companyProfile->phone)
                <p>Điện thoại: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $companyProfile->phone) }}">{{ $companyProfile->phone }}</a></p>
            @endif
            @if ($companyProfile->email)
                <p>Email: <a href="mailto:{{ $companyProfile->email }}">{{ $companyProfile->email }}</a></p>
            @endif
            @if ($companyProfile->website)
                <p>Website: <a href="{{ $companyProfile->website }}" rel="noopener noreferrer">{{ $companyProfile->website }}</a></p>
            @endif
        </div>
    </section>
@endsection
