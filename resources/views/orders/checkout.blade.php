@extends('layouts.site')

@section('title', 'Đặt hàng')

@section('content')
    <section class="container section">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a><span aria-hidden="true">/</span>
            <a href="{{ route('cart.index') }}">Giỏ hàng</a><span aria-hidden="true">/</span><span>Đặt hàng</span>
        </nav>
        <p class="eyebrow eyebrow--blue">Xác nhận đơn hàng</p>
        <h1 class="page-title">Thông tin đặt hàng</h1>

        @if (count($cart['items']) === 0)
            <div class="empty-state">
                <p>Giỏ hàng đang trống.</p>
                <a class="button button--primary" href="{{ route('products.index') }}">Chọn sản phẩm</a>
            </div>
        @else
            <div class="checkout-grid">
                <section class="checkout-summary" aria-labelledby="checkout-items">
                    <h2 id="checkout-items">Sản phẩm trong đơn</h2>
                    <ul class="checkout-items">
                        @foreach ($cart['items'] as $item)
                            <li>
                                <span>
                                    {{ $item['product']?->name ?? 'Sản phẩm không còn tồn tại' }}
                                    @if ($item['variant'])
                                        — {{ $item['variant']->measurement_label }}
                                    @endif
                                    × {{ $item['quantity'] }}
                                </span>
                                <span>
                                    Đơn giá:
                                    @if ($item['unit_price'] !== null)
                                        {{ number_format((float) $item['unit_price'], 0, ',', '.') }} ₫
                                    @else
                                        Chưa có giá
                                    @endif
                                </span>
                                <strong>
                                    @if ($item['line_total'] !== null)
                                        {{ number_format((float) $item['line_total'], 0, ',', '.') }} ₫
                                    @else
                                        Chưa có giá
                                    @endif
                                </strong>
                            </li>
                        @endforeach
                    </ul>
                    <p class="checkout-total">
                        <strong>Tổng cộng:</strong>
                        @if ($cart['subtotal'] !== null)
                            {{ number_format((float) $cart['subtotal'], 0, ',', '.') }} ₫
                        @else
                            Chưa thể xác định
                        @endif
                    </p>
                    @unless ($cart['pricing_available'] && $cart['all_items_available'])
                        <p class="field-error">Vui lòng cập nhật hoặc xóa sản phẩm chưa có giá, không còn hoạt động hoặc chưa nhận đơn trước khi đặt hàng.</p>
                    @endunless
                    @if ($cart['price_changed'])
                        <p class="field-error">Giá của ít nhất một quy cách đã thay đổi kể từ khi thêm vào giỏ. Tổng tiền bên trên đã được tính lại theo dữ liệu hiện tại.</p>
                    @endif
                </section>

                <form class="order-form form-card" method="post" action="{{ route('checkout.store') }}" data-checkout-form>
                    @csrf
                    <input type="hidden" name="checkout_token" value="{{ old('checkout_token', $checkoutToken) }}">
                    <h2>Thông tin nhận hàng</h2>
                    @auth
                        <p>Thông tin tài khoản được dùng làm mặc định; bạn có thể cập nhật thông tin người nhận cho đơn này.</p>
                    @else
                        <p>Bạn có thể đặt hàng không cần tài khoản. Cơ sở sẽ liên hệ để xác nhận đơn.</p>
                    @endauth
                    <label for="customer_name">Họ tên người nhận
                        <input id="customer_name" name="customer_name" type="text"
                            value="{{ old('customer_name', auth()->user()?->name) }}" autocomplete="name" maxlength="255" required>
                        @error('customer_name') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label for="customer_email">Email liên hệ
                        <input id="customer_email" name="customer_email" type="email"
                            value="{{ old('customer_email', auth()->user()?->email) }}" autocomplete="email" maxlength="255" required>
                        @error('customer_email') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label for="phone">Số điện thoại
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" required>
                        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label for="delivery_area">Khu vực giao hàng (nếu có)
                        <input id="delivery_area" name="delivery_area" type="text" value="{{ old('delivery_area') }}" maxlength="255">
                        @error('delivery_area') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label for="address">Địa chỉ nhận hàng
                        <textarea id="address" name="address" rows="3" maxlength="500" autocomplete="street-address" required>{{ old('address') }}</textarea>
                        @error('address') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label for="notes">Ghi chú
                        <textarea id="notes" name="notes" rows="3" maxlength="2000">{{ old('notes') }}</textarea>
                        @error('notes') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    @if ($cart['price_changed'])
                        <label for="confirm_price_change">
                            <input id="confirm_price_change" name="confirm_price_change" type="checkbox" value="1"
                                @checked(old('confirm_price_change')) required>
                            Tôi xác nhận đặt hàng theo mức giá hiện tại.
                            @error('confirm_price_change') <span class="field-error">{{ $message }}</span> @enderror
                        </label>
                    @endif
                    <button class="button button--primary" type="submit" @disabled(! $cart['pricing_available'] || ! $cart['all_items_available'])>
                        Tạo đơn hàng
                    </button>
                    <a class="text-link" href="{{ route('cart.index') }}">Quay lại giỏ hàng</a>
                </form>
            </div>
        @endif
    </section>
@endsection
