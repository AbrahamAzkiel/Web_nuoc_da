{{-- Email nội bộ nhận thông tin đơn từ các luồng đặt hàng của cửa hàng. --}}
<h1>Yêu cầu đặt nước đá mới</h1>
@if (!empty($orderDetails['order_id']))
    <p><strong>Mã đơn:</strong> #{{ $orderDetails['order_id'] }}</p>
@endif
<p><strong>Họ và tên:</strong> {{ $orderDetails['name'] }}</p>
<p><strong>Số điện thoại:</strong> {{ $orderDetails['phone'] }}</p>
<p><strong>Địa chỉ giao hàng:</strong> {{ $orderDetails['address'] }}</p>
@if (!empty($orderDetails['items']))
    <h2>Sản phẩm trong đơn hàng</h2>
    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orderDetails['items'] as $item)
                <tr>
                    <td>{{ $item['name'] }} ({{ $item['sku'] }})</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['unit_price'], 0, ',', '.') }} ₫</td>
                    <td>{{ number_format($item['line_total'], 0, ',', '.') }} ₫</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Tổng cộng:</strong> {{ number_format($orderDetails['total'], 0, ',', '.') }} ₫</p>
@else
    <p><strong>Loại đá:</strong> {{ $orderDetails['ice_name'] }}</p>
    <p><strong>Số lượng bao:</strong> {{ $orderDetails['quantity'] }}</p>
@endif
