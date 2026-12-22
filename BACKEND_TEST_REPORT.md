# Báo cáo kiểm thử Backend

Cập nhật: 2026-12-23

## Trạng thái tổng thể

**Source storefront and variant-aware checkout are implemented; production MySQL checkout remains blocked pending migration approval and variant setup.** The checkout metadata and Prompt 12 variant/availability migrations are pending and were not applied. The existing 11 products, categories, brand, legacy prices, SKU, quantity, and descriptions were not changed during Prompt 12.

## Kết quả kiểm thử và môi trường

| Hạng mục | Kết quả |
|---|---|
| PHP CLI | **PASS** — PHP 8.6.0 tại `C:\xampp\php\php.exe`; nạp `C:\xampp\php\php.ini` |
| `ext-intl` | **PASS** — có trong `php -m`; `C:\xampp\php\ext\php_intl.dll` tồn tại |
| Composer platform requirements | **PASS** — mọi yêu cầu trong vendor, bao gồm `ext-intl`, đáp ứng |
| Composer validate | **PASS** |
| Composer audit | **PASS** — không tìm thấy advisory đã biết trong lockfile |
| PHPUnit | **PASS, SQLite** — `php artisan test`: 52 tests, 492 assertions |
| PHP syntax | **PASS** — 107 PHP files trong `app`, `routes`, `config`, `database`, `tests`, `bootstrap` |
| Laravel Pint | **PASS** — `vendor/bin/pint --test` |
| Routes | **PASS** — 77 application routes, 74 named; no duplicate route names |
| MySQL và migration | **PARTIAL/BLOCKED** — read-only `migrate:status`: 13 migrations Ran, 2 Pending; no migration was run |
| Dữ liệu sản phẩm | **PASS** — vẫn có 11 sản phẩm; truy vấn sản phẩm cùng quan hệ danh mục/brand chạy được |
| Node.js/npm | **PASS** — Node.js v26.15.1, npm 11.21.3; cài qua winget, shell cũ có thể cần mở lại để nhận PATH |
| NPM dependencies | **PASS** — cài 56 packages; npm audit báo 0 vulnerabilities. `@laravel/multiplex` là optional và không được cài |
| Vite build | **PASS** — Vite 8.4.5 tạo manifest và assets; có cảnh báo optional `fontaine` cho tối ưu font fallback, không chặn build |
| HTTP storefront | **Prior smoke PASS before Prompt 12** — no separate browser run after the variant changes; updated Blade routes are covered by SQLite feature tests |
| Email bên ngoài | **BLOCKED** — mailer runtime là `log`, chưa cấu hình order recipient; SMTP host/port có cấu hình nhưng chưa xác minh gửi bên ngoài |

`php artisan test`, read-only `php artisan migrate:status`, read-only MySQL schema/count inspection, route listing, Composer, Pint, PHP syntax and Vite build were run. The full suite uses SQLite `:memory:`; it does not prove a MySQL migration or checkout. No account/order form was submitted to MySQL.

## Prompt 9.1 — quy tắc đặt hàng

- Bổ sung kiểm tra test giá gửi giả/0, sản phẩm không hợp lệ hoặc ngừng bán, số lượng sai, dữ liệu người nhận sai, rollback khi SQLite từ chối ghi order item, chống duplicate token và order từ checkout hiển thị trong Filament.
- Existing Prompt 9.1 tests exercised server-side totals, rollback, contact validation, idempotency, privacy, and Admin visibility. Prompt 12 replaces product-level pricing/stock behavior with specification-level pricing and no quantity inventory; see the Prompt 12 results below.
- Rollback tests assert no order or order-item remains after an item insert failure. `products.quantity` is retained unchanged and is not read/decremented.
- Checkout locks Product and ProductVariant rows for current state/pricing. No MySQL concurrency test or real checkout was run.
- Phát hiện ProductResource cho nhập `sale_price` cao hơn giá gốc; đã thêm ràng buộc `sale_price <= price` và test Filament tương ứng.
- MySQL checkout remains **BLOCKED**: two migrations are pending, and no active priced variants have been inserted. Parent-level prices are retained as legacy values but are not used by checkout. SQLite tests do not establish MySQL PASS.

## Database hiện tại và migration

Database hiện có:

- `products`: **11 bản ghi**, không mất sản phẩm. Bốn sản phẩm có giá/sale cố định; sản phẩm có giá theo quy cách, khoảng giá hoặc giá liên hệ giữ `price`/`sale_price` là `NULL`. `sku` và `quantity` vẫn `NULL`.
- `company_profiles`: **1 bản ghi**.
- `users`: **0 bản ghi**.
- `categories`: **4 bản ghi**; `product_category`: **11 liên kết**; `brands`: **1 bản ghi Sài Gòn ICE**.
- `orders` và `order_items` hiện chưa có dữ liệu.
- Cột `users.is_admin` đã được thêm với mặc định `false`.
- `orders.delivery_area`, `orders.notes`, `orders.checkout_token` chưa có trong MySQL.

13 migrations are applied according to read-only status. Migration [2026_12_22_230700_add_checkout_details_to_orders_table.php](database/migrations/2026_12_22_230700_add_checkout_details_to_orders_table.php) remains Pending and adds delivery area, notes, checkout token, and a unique index. Prompt 12 migration [2026_12_23_000000_add_product_variants_and_availability.php](database/migrations/2026_12_23_000000_add_product_variants_and_availability.php) also remains Pending; the MySQL database has no `product_variants` table or variant rows until it is approved and applied. Neither pending migration was run. SQLite test migrations ran only in the isolated in-memory test database.

Đã cập nhật dữ liệu MySQL theo bảng giá người dùng cung cấp ở bước trước. Các bốn cặp giá cố định hiện là legacy Product-level values: Prompt 12 không thay đổi chúng, nhưng storefront/checkout hiện không sử dụng chúng. Variant pricing must be explicitly configured after migration approval. Nước Đá Tám Tinh Khiết and Nước Đá Bi retain their variable-price notes; no package price was inferred. The supplied availability note remains in descriptions, quantity and SKU were not changed, and no variant data was inserted. [ProductSeeder.php](database/seeders/ProductSeeder.php) does not manage these commercial values; do not rerun it on a populated database without review.

Schema đọc được trên InnoDB: Product→Brand `SET NULL`; Category parent `SET NULL`; product-category có unique `(product_id, category_id)` và cascade; Order→User `SET NULL`; OrderItem→Order cascade; OrderItem→Product `SET NULL`. `orders` hiện chưa có ba cột metadata checkout. Guest checkout mới vẫn cần migration đó trước khi chạy trên MySQL.

Kiểm kê hiện tại: `products=11`, `company_profiles=1`, `users=0`, `categories=4`, `brands=1`, `product_category=11`, `orders=0`, `order_items=0`. Cả 11 sản phẩm đang `is_active=1`, gắn thương hiệu và đúng một danh mục theo yêu cầu. SKU và số lượng đều NULL; chỉ bốn sản phẩm có giá số.

[product_commercial_data_template.csv](database/templates/product_commercial_data_template.csv) phản ánh dữ liệu đã lưu, gồm giá số, ghi chú giá dao động/giá liên hệ và ghi chú cung ứng; file không được import để cập nhật database.

## Vite và giao diện

[package.json](package.json) khai báo script `build` và Vite/Tailwind. Node.js v26.15.1, npm 11.21.3 và `package-lock.json` hiện có; no package was installed or changed in Prompt 12. `npm run build` với Vite 8.4.5 tạo `public/build/manifest.json`, including the variant-selection JavaScript. Build có cảnh báo optional `fontaine` cho font fallbacks nhưng không bị lỗi; `@laravel/multiplex` là optional và không được cài. Node is installed at `C:\Program Files\nodejs`; the current PowerShell session did not resolve `npm` from PATH, so the build used a temporary per-process PATH prefix. No persistent PATH or `.env` change was made.

Cài đặt có thể tái lập:

```powershell
node --version
npm --version
npm ci
npm run build
```

Nếu `node` hoặc `npm` chưa được nhận trong terminal đang mở, khởi động lại VS Code để cập nhật PATH. CLI dùng XAMPP PHP; cấu hình PHP của Apache chưa được xác minh riêng qua HTTP.

## Email và Admin

- Cấu hình runtime hiện tại dùng mailer `log`; chưa đặt `ICE_ORDER_EMAIL`. SMTP host/port và sender có cấu hình, nhưng không xác minh chúng là cấu hình vận hành. Giá trị nhạy cảm không được đọc hoặc hiển thị.
- [OrderService.php](app/Services/OrderService.php) chỉ gửi thông báo nếu có `ICE_ORDER_EMAIL`; cấu hình hiện chưa đặt recipient. Lỗi transport sau khi lưu đơn không rollback order. Chưa xác minh gửi email ra ngoài và không gửi email thật.
- [OrderResource.php](app/Filament/Resources/OrderResource.php) hỗ trợ xem đơn và chuyển trạng thái theo luồng hợp lệ: mới tiếp nhận → đã liên hệ/xác nhận → đang chuẩn bị giao → đã giao; có thể hủy trước khi giao. Luồng này đã test trên SQLite; MySQL hiện chưa có đơn hàng hoặc user Admin để kiểm tra runtime.

## Prompt 9 — hiện trạng nghiệm thu

- Thêm guest/account checkout với server-side total, order/item snapshots, contact validation, session confirmation code và chống gửi lặp qua UUID. Email cửa hàng là tùy chọn; lỗi transport sau khi lưu đơn không rollback order.
- Thêm pages bảng giá, quy trình 5 bước và thông tin vùng giao hàng không bịa địa danh; thêm cập nhật trạng thái thủ công trong Filament.
- Các kiểm thử pass trên SQLite; MySQL không có giá dữ liệu và migration metadata mới chưa chạy. Không thể nghiệm thu checkout runtime trên MySQL.
- Vite build đã chạy; browser xác nhận 16 route GET và 6 trang mobile smoke render/redirect phù hợp; Admin chỉ dừng ở trang login do database chưa có user.

## Prompt 12 — quy cách, availability và checkout

### Thiết kế triển khai

- Migration additive [2026_12_23_000000_add_product_variants_and_availability.php](database/migrations/2026_12_23_000000_add_product_variants_and_availability.php) tạo `product_variants`, thêm `products.availability_status` và các trường tham chiếu/snapshot quy cách vào `order_items`. Cùng với checkout metadata migration, file này đang Pending trên MySQL; không migration nào được chạy trong Prompt 12.
- Product có thể có nhiều variant với tên, trọng lượng/đơn vị tùy chọn, giá/giá khuyến mãi, trạng thái hoạt động và thứ tự hiển thị. Availability được chọn ở cấp Product (`available`/`paused`); variant `is_active` điều khiển việc bán từng quy cách.
- `products.price`, `sale_price` và `quantity` được giữ nguyên nhưng storefront/checkout không dùng chúng. Không suy diễn quy cách, không tạo variant mặc định, không ghi dữ liệu giá hoặc tồn kho. Khi migration được duyệt, product mới có trạng thái mặc định `available`; bảng variant không có dữ liệu seed.
- Checkout kiểm tra variant thuộc đúng Product, trạng thái bán, số lượng, giá variant và thông tin nhận hàng; khóa Product/Variant trong transaction, snapshot tên/quy cách/giá và tạo đủ order items. Không trừ hoặc kiểm tra `products.quantity`. Giá thay đổi từ lúc thêm vào giỏ được tính lại theo DB và cần khách xác nhận trước khi lưu.
- Admin quản lý variant từ Product relation manager; giá khuyến mãi phải không lớn hơn giá gốc. Xóa variant có order-item reference bị chặn bởi Admin và foreign key `RESTRICT`.

### Test cases và trạng thái

| Quy tắc | Bằng chứng triển khai | Test tương ứng | Trạng thái |
|---|---|---|---|
| Đối chiếu giá từ máy chủ | `OrderService` truy vấn/khóa `ProductVariant`; client price/total không tham gia tính toán | `test_checkout_uses_database_variant_price_and_ignores_client_totals` | PASS — SQLite |
| Kiểm tra Product, variant và số lượng | Cookie có Product ID + Variant ID; kiểm tra relation, active state và quantity 1–99 | `test_checkout_rejects_empty_invalid_unavailable_and_unpriced_cart_lines`; `test_cart_rejects_a_variant_from_another_product_and_inactive_variants` | PASS — SQLite |
| Kiểm tra người nhận | `CheckoutRequest` validation cho tên, email, phone, address và notes | `test_guest_checkout_rejects_invalid_contact_data` | PASS — SQLite |
| Transaction khi ghi đơn | Order và tất cả order items nằm trong cùng transaction | `test_checkout_rolls_back_order_when_an_order_item_cannot_be_written` | PASS — SQLite |
| Snapshot/đồng bộ đơn | Snapshot Product/Variant/giá; DB assertions kiểm tra `orders` và `order_items` | `test_checkout_uses_database_variant_price_and_ignores_client_totals`; rollback test | PASS — SQLite |
| Hạn chế tạo đơn trùng | Unique checkout token và lookup idempotency | `test_guest_checkout_is_idempotent_when_notification_delivery_fails`; `test_guest_checkout_records_order_and_duplicate_submission_is_idempotent` | PASS — SQLite |
| Đơn xuất hiện trong Admin | OrderResource hiển thị thông tin nhận hàng và snapshot quy cách | `test_checkout_order_is_visible_to_admin_with_customer_and_item_details` | PASS — SQLite |
| Phân quyền xem đơn | Lịch sử chỉ truy cập bởi chủ đơn; Filament vẫn yêu cầu Admin | `test_authenticated_checkout_creates_order_and_history_is_private`; `test_only_users_explicitly_granted_admin_access_can_open_the_panel` | PASS — SQLite |
| Giá đổi sau khi thêm giỏ | Cart summary hiển thị giá hiện hành; checkout yêu cầu xác nhận rõ ràng | `test_checkout_requires_confirmation_for_changed_price_and_uses_latest_value` | PASS — SQLite |
| Không dùng legacy quantity | Không truy vấn/trừ `products.quantity` trong giỏ/checkout | `test_checkout_does_not_use_or_decrement_legacy_quantity` | PASS — SQLite |
| Quản lý/xóa variant đã dùng | Relation manager CRUD; FK restrict giữ lịch sử đơn | `test_admin_can_manage_variants_and_referenced_variants_cannot_be_deleted` | PASS — SQLite |

SQLite tests chỉ chứng minh hành vi trong test database. Migration, lock concurrency, Filament và checkout trên MySQL thật chưa được xác minh. Không có migration hoặc checkout nào được chạy trên MySQL trong Prompt 12; 11 Product hiện tại và dữ liệu thật không bị thay đổi. Frontend và `.env` thật không bị chỉnh sửa.

## Thay đổi trong lượt 7.1

- Điều chỉnh giới hạn `Brand.order` về tối đa `2147483647`, khớp cột MySQL `INT` có dấu; thêm test biên — [BrandResource.php](app/Filament/Resources/BrandResource.php), [AdminAccessTest.php](tests/Feature/AdminAccessTest.php).
- Sửa import trong [bootstrap/providers.php](bootstrap/providers.php) để toàn dự án đạt Pint.
- `.env` thực tế, database và Frontend không bị chỉnh sửa.

## Cleanup Prompt 8

- Không tìm thấy comment đánh dấu AI, câu hội thoại AI, lệnh debug hoặc placeholder link trong mã nguồn PHP/Blade/CSS/JavaScript thuộc ứng dụng. Giữ các PHPDoc có ích và comment CSS dùng làm chỉ mục bố cục.
- Xóa view Laravel scaffold `resources/views/welcome.blade.php` sau khi xác nhận không route/controller/test nào tham chiếu; trang chủ vẫn dùng `pages.home`.
- Xóa các file cấu hình/instruction cho Laravel Boost không hoạt động: `AGENTS.md`, `.mcp.json`, `boost.json`, `CLAUDE.md` và 35 file skill chung trong `.claude/`. Không có tham chiếu từ code ứng dụng; Composer không khai báo Laravel Boost và Artisan không có lệnh `boost:mcp`.
- Xóa `.phpunit.result.cache` sau kiểm thử; giữ log và compiled view trong `storage/` để không xóa dữ liệu runtime.
- Sửa tài liệu [README.md](README.md), [BACKEND_NOTE.md](BACKEND_NOTE.md) và trạng thái môi trường trong [INTEGRATION_PLAN.md](INTEGRATION_PLAN.md). Giữ [FRONTEND_BACKEND_AUDIT.md](FRONTEND_BACKEND_AUDIT.md) và kế hoạch vì chúng là tài liệu bàn giao/historical scope.
- Dọn comment/import thừa trong `User`, `AppServiceProvider`, `DatabaseSeeder` và hai example tests. Không xóa test hay thay đổi nghiệp vụ.
- Trong lần rà soát, thử bỏ callback `withMiddleware` rỗng làm Laravel mất nhóm middleware `web`; callback đã được giữ lại và chỉ comment rỗng bị bỏ. Sau khi khôi phục, toàn bộ test pass.

Trong cleanup, không đổi dependency, `.env`, schema/dữ liệu, routes, giao diện CSS/JS, migrations hoặc seeders. Không sửa Frontend và không thay đổi lịch sử Git.

## Việc cần người dùng thực hiện

1. Xem xét backup và xác nhận trước khi áp dụng migration metadata checkout còn pending; chưa chạy trên MySQL.
2. Nếu muốn đặt trực tuyến Nước Đá Tám Tinh Khiết, cung cấp giá tương ứng từng quy cách 10–20 kg; giá dao động của Nước Đá Bi và các sản phẩm báo giá liên hệ vẫn được giữ dưới dạng ghi chú, không thành giá cố định.
3. Cung cấp danh sách khu vực giao hàng chính thức nếu muốn hiển thị vùng cụ thể.
4. Xác nhận order recipient và cấu hình SMTP vận hành nếu cần thông báo email; không gửi email thử trong lượt này.
5. Tạo/đăng ký tài khoản Admin được chỉ định và cấp quyền; database hiện chưa có user.
