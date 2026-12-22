@if (session('status'))
    @php
        $statusMessage = match (session('status')) {
            'profile-updated' => 'Thông tin tài khoản đã được cập nhật.',
            'password-updated' => 'Mật khẩu đã được cập nhật.',
            'verification-link-sent' => 'Đã gửi lại liên kết xác minh email.',
            default => session('status'),
        };
    @endphp
    <div class="notice notice--success" role="status">{{ $statusMessage }}</div>
@endif

@if (session('success'))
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
