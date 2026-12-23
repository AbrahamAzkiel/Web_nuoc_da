{{-- Email gửi cửa hàng sau khi khách đặt nhanh; dữ liệu được truyền từ QuickOrderController. --}}
<h1>Yêu cầu đặt nước đá mới</h1>
<p><strong>Họ và tên:</strong> {{ $orderDetails['name'] }}</p>
<p><strong>Số điện thoại:</strong> {{ $orderDetails['phone'] }}</p>
<p><strong>Địa chỉ giao hàng:</strong> {{ $orderDetails['address'] }}</p>
<p><strong>Loại đá:</strong> {{ $orderDetails['ice_name'] }}</p>
<p><strong>Số lượng bao:</strong> {{ $orderDetails['quantity'] }}</p>
