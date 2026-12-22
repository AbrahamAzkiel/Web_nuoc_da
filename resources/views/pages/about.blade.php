@extends('layouts.site')

@section('title', 'Giới thiệu')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span><span>Giới thiệu</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Về chúng tôi</p>
        <h1 class="page-title">{{ $companyProfile->name }}</h1>
        @if ($companyProfile->tagline)
            <p class="lead">{{ $companyProfile->tagline }}</p>
        @endif
        @if ($companyProfile->introduction)
            <p class="description">{{ $companyProfile->introduction }}</p>
        @endif
        @if ($companyProfile->about)
            <section class="company-about" aria-label="Thông tin giới thiệu">
                {!! nl2br(e($companyProfile->about)) !!}
            </section>
        @endif

        <section class="company-contact-card" aria-labelledby="company-contact">
            <h2 id="company-contact">Thông tin công ty</h2>
            @if ($companyProfile->address)
                <p>Địa chỉ: {{ $companyProfile->address }}</p>
            @endif
            @if ($companyProfile->phone)
                <p>Hotline: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $companyProfile->phone) }}">{{ $companyProfile->phone }}</a></p>
            @endif
            @if ($companyProfile->tax_code)
                <p>Mã số thuế: {{ $companyProfile->tax_code }}</p>
            @endif
            <a class="button button--primary" href="{{ route('contact') }}">Liên hệ với chúng tôi</a>
        </section>
    </section>
@endsection
