# Hướng dẫn chi tiết cách hoạt động của cửa hàng

Tài liệu này mô tả luồng hiện có trong mã nguồn: khách duyệt và đặt hàng, hệ thống lưu đơn và gửi email cho cửa hàng, quản trị viên xử lý đơn, rồi khách xem trạng thái mới trên trang giỏ hàng.

## 1. Sơ đồ tổng quát

```text
Khách chọn cách đặt hàng
        |
        +-- Đặt nhanh trên trang chủ
        |       POST quick-order.store
        |
        +-- Đặt sản phẩm trong giỏ
                POST cart.checkout.store
                        |
                        v
          Kiểm tra dữ liệu và sản phẩm
                        |
                        v
        Tạo/cập nhật khách hàng, đơn và dòng hàng
              trong cơ sở dữ liệu (transaction)
                        |
             +----------+-----------+
             |                      |
             v                      v
     Ghi mã đơn vào session    Gửi email tới địa chỉ
     của trình duyệt này       ICE_ORDER_EMAIL
             |
             v
      Chuyển khách về giỏ

Quản trị viên đăng nhập /admin
        |
        +-- Xem đơn đã lưu trong cơ sở dữ liệu
        +-- Sửa trạng thái và lưu
                        |
                        v
        Khách tải lại/mở trang /cart
                        |
                        v
  Server lấy mã đơn từ session, truy vấn trạng thái
  mới nhất trong cơ sở dữ liệu và dựng lại trang
```

Email và trang quản trị là hai cách để cửa hàng nhận biết/xử lý đơn. Email không phải là nơi lưu đơn chính: dữ liệu chính nằm trong cơ sở dữ liệu, và danh sách trong `/admin` đọc từ đó.

## 2. Hai cách khách gửi đơn

### 2.1 Đặt nhanh từ trang chủ

1. Khách điền họ tên, số điện thoại, địa chỉ, loại đá và số lượng tại biểu mẫu trên trang chủ.
2. Biểu mẫu trong `resources/views/TrangChu/pages/storefront/TrangChu.blade.php` gửi HTTP `POST` đến route `quick-order.store`.
3. Route được khai báo trong `routes/web.php` và gọi `QuickOrderController::store()` tại `app/Http/Controllers/QuickOrderController.php`.
4. Controller kiểm tra:
   - Họ tên, số điện thoại, địa chỉ không được để trống.
   - `ice_type` phải khớp slug của một danh mục đang có.
   - Số lượng phải là số nguyên từ 1 đến 999.
5. Controller tìm danh mục tương ứng rồi gọi `IceShopOrderService::createQuickOrder()`.
6. Service tạo bản ghi đơn và dòng sản phẩm trong một transaction:
   - Đơn có `source = quick`, trạng thái mặc định `pending`.
   - Dòng hàng lưu tên loại đá và số lượng.
   - Giá và tổng tiền để `null`, vì giá cần cửa hàng xác nhận.
7. Mã đơn được ghi vào session trình duyệt qua `SessionOrderHistory::remember()`.
8. Controller gửi email thông báo cho cửa hàng rồi chuyển khách về trang giỏ hàng.

### 2.2 Đặt các sản phẩm đang có trong giỏ

1. Khi khách thêm/sửa/xóa hàng, `app/Actions/Cart.php` lưu mã sản phẩm và số lượng trong cookie `cart` của trình duyệt. Cookie có thời hạn 30 ngày; giỏ không phải một bản ghi đơn trong cơ sở dữ liệu.
2. Trang giỏ do `CartController::index()` dựng. `app/Repositories/CartRepository.php` đọc cookie rồi lấy thông tin sản phẩm hiện tại từ cơ sở dữ liệu.
3. Khách bấm nút đặt hàng để mở route `cart.checkout`. `CartCheckoutController::create()` kiểm tra giỏ:
   - Nếu giỏ rỗng, khách được đưa về trang giỏ và thấy lỗi.
   - Nếu có hàng, `resources/views/TrangChu/pages/storefront/DatHangGioHang.blade.php` hiển thị sản phẩm, số lượng, giá và biểu mẫu giao hàng.
4. Khi khách gửi biểu mẫu, route `cart.checkout.store` gọi `CartCheckoutController::store()`.
5. Controller kiểm tra họ tên, số điện thoại và địa chỉ; sau đó đọc lại giỏ và sản phẩm từ cơ sở dữ liệu.
6. Giá dùng để lập đơn là `sale_price` nếu có, nếu không thì dùng `price`. Thành tiền dòng hàng bằng giá nhân số lượng; tổng đơn là tổng các dòng.
7. `IceShopOrderService::createCartOrder()` lưu đơn và các dòng hàng trong transaction. Các dòng hàng lưu bản chụp tên sản phẩm, SKU, số lượng, đơn giá và thành tiền tại thời điểm đặt hàng.
8. Sau khi lưu thành công, hệ thống ghi mã đơn vào session, gửi email cho cửa hàng, xóa cookie giỏ và chuyển khách về trang giỏ.

## 3. Khách hàng, đơn hàng và dòng hàng trong cơ sở dữ liệu

Migration `database/migrations/2026_12_28_000000_create_ice_shop_orders_and_settings_tables.php` tạo các bảng:

| Bảng | Dữ liệu chính |
|---|---|
| `customers` | Tên, số điện thoại, email tùy chọn và địa chỉ gần nhất. Số điện thoại là duy nhất. |
| `orders` | Khách hàng, nguồn đặt (`quick` hoặc `cart`), trạng thái, địa chỉ giao hàng và tổng tiền. |
| `order_items` | Tên sản phẩm tại thời điểm đặt, số lượng, SKU, đơn giá và thành tiền; một đơn có thể có nhiều dòng. |

`IceShopOrderService::customerFor()` tìm khách theo số điện thoại. Nếu đã có số đó, hệ thống dùng lại bản ghi khách hàng và cập nhật tên/địa chỉ gần nhất; mỗi lần đặt vẫn tạo một đơn mới.

Quan hệ chính được khai báo trong `app/Models/Customer.php`, `app/Models/Order.php` và `app/Models/OrderItem.php`. Xóa đơn sẽ xóa các dòng hàng liên quan; xóa sản phẩm không xóa bản chụp tên sản phẩm đã ghi trong dòng hàng.

## 4. Email được gửi đến cửa hàng như thế nào?

1. Địa chỉ nhận được đọc từ cấu hình `config/ice_shop.php`, khóa `order_email`, được lấy từ biến môi trường `ICE_ORDER_EMAIL`.
2. Nếu địa chỉ nhận chưa được cấu hình, controller dừng bằng lỗi cấu hình thay vì giả vờ gửi thành công.
3. Cả hai luồng đặt hàng gọi `Mail::to(...)->send(new DonHangNhanh(...))`.
4. `app/Mail/DonHangNhanh.php` đặt tiêu đề email “Yêu cầu đặt nước đá mới” và chọn view `resources/views/admin/emails/ThongBaoDonHang.blade.php`.
5. Email có mã đơn, thông tin liên hệ và địa chỉ. Đơn từ giỏ có bảng sản phẩm, số lượng, giá và tổng tiền; đơn đặt nhanh có loại đá và số lượng, không có giá vì cần xác nhận.
6. Laravel gửi email theo mail transport được cấu hình cho ứng dụng (các thiết lập `MAIL_*`).

**Lưu ý:** email được gửi sau khi transaction đã lưu đơn và sau khi mã đơn được ghi vào session. Vì vậy, nếu hệ thống email gặp lỗi, đơn có thể đã tồn tại trong quản trị dù email chưa đến. Khi không thấy email, hãy kiểm tra mục **Đơn hàng** trong `/admin`.

Địa chỉ email khách không bắt buộc ở biểu mẫu đặt hàng, và mã nguồn hiện tại không gửi email xác nhận/trạng thái cho khách. Email trên là email thông báo gửi đến cửa hàng.

## 5. Quản trị viên xử lý đơn

### 5.1 Đăng nhập và trang tổng quan

Panel quản trị được cấu hình trong `app/Providers/Filament/AdminPanelProvider.php`, có đường dẫn `/admin` và yêu cầu đăng nhập qua middleware xác thực Filament.

Trang tổng quan có widget tài khoản và các thẻ thống kê do `app/Filament/Widgets/StatsOverviewWidget.php` tạo:

- **Đơn chờ xác nhận:** đếm đơn có trạng thái `pending`.
- **Doanh thu tháng này:** cộng tổng đơn `confirmed` hoặc `completed` có ngày tạo trong tháng hiện tại.
- **Sắp hết hàng:** đếm sản phẩm đang hiển thị còn tối đa 10 đơn vị.
- **Khách hàng:** tổng số bản ghi khách hàng đã lưu.

Các thẻ là số liệu tổng quan; danh sách chi tiết đơn nằm trong mục **Đơn hàng**. Mã nguồn hiện không tạo một thông báo riêng trên dashboard mỗi khi có đơn mới, nên cửa hàng cần theo dõi email nhận đơn hoặc mở mục này.

### 5.2 Xem và cập nhật đơn

1. Quản trị viên mở **Đơn hàng** trong nhóm **Vận hành cửa hàng**. Tài nguyên này được đăng ký bởi `AdminPanelProvider`.
2. `app/Filament/Resources/OrderResource.php` dựng bảng với mã đơn, khách hàng, số điện thoại, nguồn đặt, trạng thái, tổng tiền và ngày đặt; mặc định đơn mới nhất đứng trước.
3. Quản trị viên chọn **Chi tiết** để xem tên/số điện thoại khách, địa chỉ giao hàng, trạng thái và từng mặt hàng.
4. Quản trị viên chọn **Cập nhật trạng thái**, chọn một trong các trạng thái:
   - `pending` — Chờ xác nhận
   - `confirmed` — Đã xác nhận
   - `completed` — Hoàn thành
   - `cancelled` — Đã hủy
5. Khi lưu biểu mẫu, Filament cập nhật trường `orders.status` trong cơ sở dữ liệu. Danh sách và chi tiết quản trị sau đó đọc giá trị đã lưu.

Các trang quản trị chi tiết được khai báo tại `app/Filament/Resources/OrderResource/Pages/`. Nhãn tiếng Việt dùng chung được ánh xạ bằng `Order::labelForStatus()` trong `app/Models/Order.php`.

### 5.3 Những mục quản trị khác

Panel hiện đăng ký các tài nguyên sau:

- **Danh mục:** tạo, xem, sửa, xóa danh mục và danh mục cha; quản lý ảnh/thứ tự hiển thị.
- **Sản phẩm:** tạo, xem, sửa, xóa; quản lý danh mục, mô tả, tồn kho, giá/giá khuyến mãi, trạng thái hiển thị và ảnh.
- **Đơn hàng:** xem thông tin và cập nhật trạng thái như mô tả ở trên.
- **Khách hàng:** xem/tìm khách, số đơn, sửa thông tin hoặc xóa bản ghi.
- **Nội dung trang chủ:** chỉnh tiêu đề/giới thiệu, điện thoại, Zalo, địa chỉ và khu vực giao hàng.
- **Tài khoản quản trị:** quản lý tài khoản, vai trò/quyền và địa chỉ liên quan theo cấu hình tài nguyên.

Các trang tạo/sửa/hiển thị cụ thể được triển khai bên dưới `app/Filament/Resources/`.

## 6. Trạng thái mới đi từ quản trị đến trình duyệt khách ra sao?

Không có kết nối trực tiếp kiểu admin “đẩy” trạng thái sang trình duyệt. Luồng hiện tại là đọc lại dữ liệu khi khách yêu cầu trang:

1. Lúc tạo đơn, `SessionOrderHistory::remember()` thêm ID đơn vào session Laravel của trình duyệt đã đặt.
2. Khi khách mở hoặc tải lại `/cart`, route gọi `CartController::index()`.
3. Controller gọi `SessionOrderHistory::forCurrentSession()`. Hàm này lấy ID từ session rồi truy vấn lại các bản ghi `orders` mới nhất trong cơ sở dữ liệu, kèm `items`.
4. Controller truyền danh sách đó vào view `resources/views/TrangChu/pages/storefront/GioHang.blade.php` dưới tên `trackedOrders`.
5. View in mã đơn, ngày đặt, sản phẩm/số lượng và gọi `Order::labelForStatus()` để hiển thị nhãn tiếng Việt.
6. Vì bước 3 truy vấn cơ sở dữ liệu mỗi lần tải trang, sau khi quản trị viên lưu trạng thái, lần tải trang tiếp theo sẽ hiển thị trạng thái mới. Các nhãn màu và bố cục được định nghĩa trong `public/css/da-sach.css`.

Ví dụ: đơn ban đầu là `pending` nên khách thấy **Chờ xác nhận**. Quản trị viên đổi thành `confirmed` và lưu; khi khách tải lại trang giỏ, backend đọc giá trị `confirmed` mới và view hiển thị **Đã xác nhận**.

### Giới hạn cần biết

- Trang khách **không tự cập nhật theo thời gian thực**. Nếu khách đang để trang mở, họ cần tải lại hoặc mở lại giỏ để thấy trạng thái vừa đổi.
- Trạng thái **không được gửi qua email/SMS cho khách** trong phiên bản hiện tại.
- Lịch sử khách xem trên giỏ phụ thuộc vào session của trình duyệt đã đặt hàng. Mở thiết bị/trình duyệt khác, xóa dữ liệu phiên hoặc hết session có thể làm lịch sử không hiện ở đó; đơn vẫn còn trong cơ sở dữ liệu để quản trị viên tra cứu.
- Trang khách không bắt buộc đăng nhập; việc theo dõi hiện dùng session trình duyệt chứ không dùng tài khoản khách.
- Mã nguồn tạo đơn hiện không tự trừ `products.quantity`. Thẻ “Sắp hết hàng” chỉ đọc tồn kho đã lưu; quản trị viên cần quản lý số lượng tồn kho riêng.
- Đơn đặt nhanh chưa có giá/tổng tiền cho đến khi cửa hàng xác nhận, nên quản trị hiển thị “Cần xác nhận”.

## 7. Các tệp mã nguồn liên quan để tra cứu

| Tệp | Vai trò |
|---|---|
| `routes/web.php` | Định nghĩa route trang chủ, giỏ, checkout, đặt nhanh và quản trị thông qua Filament. |
| `app/Http/Controllers/QuickOrderController.php` | Kiểm tra và nhận biểu mẫu đặt nhanh. |
| `app/Http/Controllers/CartCheckoutController.php` | Hiển thị xác nhận, tạo đơn từ giỏ, gửi email và xóa giỏ sau đặt hàng. |
| `app/Actions/Cart.php` | Thêm/sửa/xóa/clear giỏ trong cookie. |
| `app/Repositories/CartRepository.php` | Đọc cookie và lấy dữ liệu sản phẩm hiện tại. |
| `app/Services/IceShopOrderService.php` | Tạo khách hàng, đơn và dòng hàng trong transaction. |
| `app/Services/SessionOrderHistory.php` | Lưu ID đơn trong session và tải đơn của session hiện tại. |
| `app/Http/Controllers/CartController.php` | Đưa sản phẩm giỏ và lịch sử đơn vào view giỏ. |
| `app/Mail/DonHangNhanh.php` | Định nghĩa tiêu đề và view email đơn hàng. |
| `resources/views/admin/emails/ThongBaoDonHang.blade.php` | Nội dung email gửi cửa hàng. |
| `app/Filament/Resources/OrderResource.php` | Danh sách, chi tiết thao tác và biểu mẫu đổi trạng thái đơn. |
| `app/Models/Order.php` | Các giá trị trạng thái và nhãn tiếng Việt. |
| `resources/views/TrangChu/pages/storefront/GioHang.blade.php` | Hiển thị giỏ và lịch sử/trạng thái đơn cho khách. |
| `tests/Feature/CartCheckoutTest.php` | Kiểm tra đặt từ giỏ, email và trạng thái mới nhất trên trang giỏ. |
| `tests/Feature/QuickOrderTest.php` | Kiểm tra đặt nhanh, email, dữ liệu sai và nhiều đơn trong cùng session. |

