# Prompt 12 — Báo cáo nghiệm thu quy cách sản phẩm

## Phạm vi và quyết định dữ liệu

- Giữ nguyên Laravel 13, MySQL, 11 sản phẩm, dữ liệu thương mại hiện có và các cột `products.price`, `sale_price`, `quantity`.
- Giá ở cấp Product được coi là dữ liệu legacy; giao diện và checkout chỉ sử dụng giá của ProductVariant. Không tự chuyển giá cũ thành giá của một quy cách.
- Availability được lưu ở cấp Product với hai trạng thái `available` và `paused`, dùng chung cho các quy cách. `ProductVariant.is_active` bật/tắt riêng từng quy cách. Không sử dụng `quantity` để biểu thị khả năng đặt hàng, không kiểm tra hoặc giảm số lượng này.
- Không tạo variant, SKU, giá, tồn kho hay dữ liệu kinh doanh mặc định. Bảng variant sẽ trống cho đến khi Admin nhập quy cách và giá đã được xác nhận. Product mới bắt đầu ở trạng thái variant inactive.
- Thêm migration additive `2026_12_23_000000_add_product_variants_and_availability.php`. Migration tạo `product_variants`, thêm trạng thái availability vào `products`, và thêm liên kết/snapshot quy cách vào `order_items`. Product variant được tham chiếu bởi order item không thể bị xóa (`RESTRICT`).
- Cart lưu Product ID, Variant ID, quantity và giá lúc thêm vào để chỉ phát hiện thay đổi. Cookie snapshot không được dùng tính giá; giá hiện tại luôn được đọc từ DB. Nếu giá đổi, UI hiển thị giá mới và yêu cầu khách xác nhận trước khi ghi đơn. Cookie cart cũ chỉ có Product ID bị từ chối với hướng dẫn thêm lại quy cách.

## Quy tắc và bằng chứng nghiệm thu

| Quy tắc | Bằng chứng triển khai | Test tương ứng | Trạng thái |
|---|---|---|---|
| Đối chiếu giá từ máy chủ | `OrderService` khóa Product/Variant, lấy giá từ `product_variants`, bỏ qua giá/tổng tiền client gửi | `test_checkout_uses_database_variant_price_and_ignores_client_totals` | PASS — SQLite |
| Kiểm tra Product, quy cách, trạng thái và số lượng | Cookie có Product ID + Variant ID; kiểm tra quan hệ, trạng thái active và quantity 1–99 | `test_checkout_rejects_empty_invalid_unavailable_and_unpriced_cart_lines`; `test_cart_rejects_a_variant_from_another_product_and_inactive_variants` | PASS — SQLite |
| Kiểm tra thông tin người nhận | `CheckoutRequest` kiểm tra tên, email, phone, địa chỉ và notes | `test_guest_checkout_rejects_invalid_contact_data` | PASS — SQLite |
| Transaction khi ghi đơn | Tạo Order và toàn bộ OrderItem trong cùng transaction; lỗi insert rollback | `test_checkout_rolls_back_order_when_an_order_item_cannot_be_written` | PASS — SQLite |
| Snapshot và đồng bộ chi tiết đơn | Lưu Product/Variant name, measurement, SKU, unit price, line total; xác nhận bản ghi thực trong DB test | `test_checkout_uses_database_variant_price_and_ignores_client_totals`; rollback test | PASS — SQLite |
| Hạn chế tạo đơn trùng | Checkout token unique/idempotent; cart chỉ bị xóa sau khi checkout thành công | `test_guest_checkout_is_idempotent_when_notification_delivery_fails`; `test_guest_checkout_records_order_and_duplicate_submission_is_idempotent` | PASS — SQLite |
| Đơn xuất hiện trong Admin | OrderResource hiển thị khách hàng, ghi chú, thời gian, quy cách và snapshot tiền | `test_checkout_order_is_visible_to_admin_with_customer_and_item_details` | PASS — SQLite |
| Phân quyền xem đơn | Lịch sử chỉ trả về đơn của người dùng đang đăng nhập; Admin có kiểm soát truy cập | `test_authenticated_checkout_creates_order_and_history_is_private`; `test_only_users_explicitly_granted_admin_access_can_open_the_panel` | PASS — SQLite |
| Thông báo thay đổi giá | Cart/checkout hiển thị lại giá DB; checkout bắt buộc xác nhận giá mới | `test_checkout_requires_confirmation_for_changed_price_and_uses_latest_value` | PASS — SQLite |
| Không quản lý tồn kho theo quantity | Không có kiểm tra hoặc decrement `products.quantity` trong giỏ/checkout | `test_checkout_does_not_use_or_decrement_legacy_quantity`; cart API test | PASS — SQLite |
| Quản lý và bảo vệ quy cách đã đặt | Filament relation manager tạo/sửa/active/sắp xếp; ẩn delete và FK ngăn xóa variant có order item | `test_admin_can_manage_variants_and_referenced_variants_cannot_be_deleted` | PASS — SQLite |
| Cookie cart cũ | Từ chối dữ liệu product-only, trả hướng dẫn thêm lại sản phẩm với quy cách | `test_legacy_product_only_cart_cookie_is_rejected_with_recovery_guidance` | PASS — SQLite |

## Kết quả kiểm thử

- `php artisan test`: **52 tests, 492 assertions — PASS**, dùng SQLite `:memory:`.
- `vendor/bin/pint --test`: **PASS**.
- PHP syntax: **PASS**, 107 file trong `app`, `routes`, `config`, `database`, `tests`, `bootstrap`.
- Route listing: **77 route**, 74 route có tên; không phát hiện route name trùng.
- `composer validate --no-check-publish`: **PASS**.
- `composer check-platform-reqs`: **PASS**, PHP 8.6.0 và `ext-intl` đáp ứng.
- `composer audit`: **PASS**, không có advisory đã biết.
- Vite production build: **PASS** với Node.js/npm hiện có; có cảnh báo optional `fontaine` cho font fallbacks. Lệnh build cần thêm Node vào PATH tạm thời trong PowerShell hiện tại; không cài package hay đổi PATH lâu dài.
- Không chạy browser smoke test riêng sau thay đổi Prompt 12. Blade render được kiểm tra trong feature tests.

## Trạng thái MySQL và giới hạn nghiệm thu

- `php artisan migrate:status` ở chế độ chỉ đọc báo **13 migrations Ran, 2 Pending**: migration metadata checkout và migration variant/availability. Không chạy migration trên MySQL.
- MySQL chưa có bảng `product_variants`; không có dữ liệu variant, Order hoặc OrderItem mới được ghi. 11 sản phẩm, giá Product-level, SKU, quantity, danh mục và thương hiệu hiện tại không bị thay đổi.
- Vì migration còn Pending và chưa có variant active kèm giá xác nhận, checkout trên MySQL **BLOCKED / NOT VERIFIED**. Các bài test SQLite không được xem là nghiệm thu MySQL.
- Không chỉnh `.env` thật, không thay đổi dependency manifests/lockfiles, không chỉnh sửa Frontend và không chạy seeder.

## File đã thay đổi

- Schema/models/services: migration Prompt 12; `Product`, `ProductVariant`, `OrderItem`, `PriceCalculator`, `OrderService`, `ProductCatalogQuery`.
- Cart/requests/controllers/repositories: cart payload và summary variant-aware; checkout price-change confirmation; catalog/favorites eager-load variant data.
- Filament: Product availability, ProductVariant relation manager, Order variant snapshots.
- Blade/JS: Product detail selector, product cards, cart, checkout confirmation, order detail, selector state handling.
- Tests: `CheckoutApiTest`, `StorefrontUiTest`, `CartAndFavoritesApiTest`, `CatalogApiTest`, `AdminAccessTest`.
- Tài liệu: `BACKEND_NOTE.md`, `BACKEND_TEST_REPORT.md`, `INTEGRATION_PLAN.md`, `PROMPT_12_ACCEPTANCE_REPORT.md`.

## Cần hoàn tất trước khi nhận đơn online

1. Review/approve hai migration Pending; backup và kiểm thử migration trên MySQL staging trước khi áp dụng production.
2. Qua Admin, tạo từng quy cách có thật, điền đơn vị/trọng lượng và giá được xác nhận; chỉ bật `is_active` sau khi dữ liệu được duyệt.
3. Chưa có mapping quy cách/giá cho các Product còn lại; không dùng giá legacy ở cấp Product để thay thế dữ liệu còn thiếu.
4. Thực hiện kiểm thử MySQL staging và xác nhận quy trình vận hành/email riêng trước khi tuyên bố checkout MySQL sẵn sàng.
