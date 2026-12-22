# Kế hoạch tích hợp chính thức: Frontend Laravel 12 vào Backend Laravel 13

**Trạng thái:** Storefront Blade, cart/favorites, guest/account checkout, order history, auth/profile và Filament Admin đang được giữ trong Backend. Migration `2026_12_22_230700_add_checkout_details_to_orders_table.php` và migration Prompt 12 về quy cách/availability đang Pending trên MySQL; không migration nào được chạy trong Prompt 12. Checkout mới yêu cầu biến thể có giá từ database; các giá legacy ở `products` được giữ nguyên nhưng không còn dùng để tính giá. Test PHPUnit hiện chạy trên SQLite; không thay thế xác minh MySQL.
**Cập nhật:** 2026-12-23  
**Backend chính:** `C:\Users\Admin\Desktop\Web_nuoc_da\CongTy168`
**Frontend chỉ đọc:** `C:\Users\Admin\Desktop\Web_nuoc_da\fitness-shop-laravel-master\fitness-shop-laravel-master`

Kế hoạch này dựa trên [FRONTEND_BACKEND_AUDIT.md](./FRONTEND_BACKEND_AUDIT.md). Frontend chỉ là nguồn tham khảo; mọi thay đổi chỉ nằm trong Backend. Guest checkout hiện tạo đơn trong database test; Vite assets đã build. Cần duyệt migration metadata và bổ sung dữ liệu thương mại trước khi nghiệm thu checkout trên MySQL.

## 1. Mục tiêu và nguyên tắc

- Giữ Laravel 13, PHP 8.3+, MySQL và cấu trúc khởi động/config hiện có của Backend.
- Không chép đè project, `bootstrap`, config, auth foundation hoặc dependency manifests của Laravel 12.
- Giữ nguyên trang công ty, `CompanyProfile`, các trang sản phẩm và 11 sản phẩm mẫu của Backend.
- Chỉ thêm schema và chức năng có căn cứ từ Frontend hoặc được người dùng chọn rõ ràng. Frontend quick-order nguyên bản vẫn chỉ gửi email; checkout persisted là luồng riêng đã được chọn từ cart.
- Ưu tiên Eloquent/MySQL. Elasticsearch không bắt buộc; nếu không dùng thì phải thay hẳn repository tìm kiếm/facets đang phụ thuộc Elasticsearch.
- Chỉ chọn package sau khi cần thiết, kiểm tra ràng buộc Laravel 13/PHP 8.3 và thử giải dependency trên Backend.
- Không sửa `.env`, không dùng `migrate:fresh`/`db:wipe`, không chạy lệnh destructive trên database có dữ liệu. Mọi xác minh migration phải dùng database tạm/disposable hoặc bản sao đã backup.
- Không sửa, format, cài package, chạy Artisan hay tạo file trong Frontend.

## 2. Hiện trạng và phạm vi chức năng

| Thành phần | Backend hiện có | Frontend đã xác minh | Kế hoạch |
| --- | --- | --- | --- |
| Company/about/contact | `CompanyProfile`, home/about/contact routes và views | Không có `CompanyProfile` hoặc routes about/contact riêng | Bảo toàn và tích hợp giao diện storefront vào trang chủ hiện có; không thay dữ liệu công ty bằng text tĩnh. |
| Product | Product table/model, public HTML routes và 11 sample products; nullable catalog fields | Catalog fields, active status, categories/brand/media | Eloquent API tìm kiếm/lọc/phân trang/featured/detail đã thêm; không backfill giá/tồn/SKU. |
| Category | Category, parent/children, product-category pivot và catalog API | Category tree, listing/pagination, product-category relation | Trang danh mục, breadcrumb, lọc và phân trang dùng dữ liệu Eloquent đã tích hợp. |
| Cart / favorites | Cookie APIs (`cart`, `favoriteProducts`), không lưu DB/không gắn User | Hai cookie riêng, không lưu DB/không gắn User | Blade CRUD dùng chung Actions/Repositories; không nhân đôi nghiệp vụ và không chuyển persistence sang DB. |
| Đặt hàng | Orders/order_items schema, guest/account checkout, history | Frontend quick-order gửi email, không tạo Order record | Checkout từ cart lưu snapshot/kiểm tồn/giá máy chủ; khách có thể đặt không cần tài khoản. Khu vực/ghi chú và idempotency dùng migration mới đang chờ duyệt MySQL. |
| Auth / profile | User/auth foundation và session-based API routes | Breeze-style register/login/logout/reset/verify và profile name/email/password | Auth/profile views được style lại bằng layout storefront, dùng session và User hiện có. |
| Admin | Filament 3.3.62 tại `/admin`; Product/Category/Brand CRUD và quản lý trạng thái Orders | Frontend có thêm Attribute/Label/Permission/Role/Slider/User resources | Orders có luồng trạng thái thủ công giới hạn bước; quyền dùng `users.is_admin`, cấp/thu hồi qua Artisan. |
| Search | Eloquent API search/category/price/sort, featured and pagination | Elasticsearch search/category/price/sort/attribute facets | MySQL/Eloquent path implemented; attribute facets remain out of scope, no Elasticsearch package added. |
| Ngôn ngữ | Chưa xác minh cấu hình đang chạy | Locale route prefix; Product/Category có nội dung translatable; config có `vi`, `en`, `ru`, `uk` | Gate bắt buộc: xác nhận locale phải hỗ trợ. Không tự dịch hoặc tạo nội dung dịch. |

### Các quyết định/gates còn lại

1. Locale matrix (`vi/en/ru/uk`) chưa được chọn; hiện không triển khai localization/translatable.
2. Filament Admin có Product/Category/Brand CRUD, xem chi tiết đơn và chuyển trạng thái theo luồng hợp lệ; resource khác chưa được chọn.
3. Brand dùng trong admin và chỉ hiển thị trên sản phẩm khi có quan hệ; Frontend không có trang public brand riêng. Attribute facets, labels, nhiều ảnh/media chưa được xác nhận.
4. SKU mapping cho dữ liệu cũ chưa có; `products.sku` giữ nullable và không backfill.
5. Backend lưu tiền theo `DECIMAL(12,2)`; giá hiện tại không được backfill từ Frontend accessor x100 hay dữ liệu suy đoán.
6. Recipient email đã xác minh trong Frontend là `config('ice_shop.order_email')`, lấy từ `ICE_ORDER_EMAIL`; Backend dùng cùng config key nhưng không đọc/sửa `.env`.
7. Cart/favorites persistence đã xác minh: Frontend chỉ dùng cookie; Backend giữ cơ chế cookie, không đồng bộ vào tài khoản.

Không có câu trả lời cho các mục trên thì áp dụng nhánh tối thiểu, đánh dấu phần tương ứng là chưa triển khai; không tự suy diễn.

## 3. Thiết kế Database đề xuất

### 3.1 Nguyên tắc giữ dữ liệu

- Không sửa lại các migrations đã chạy. Tạo migration mới, theo hướng additive.
- Không thay/drop `users`, `company_profiles`, `products.name`, `products.description`, `image_path`, `is_featured`, `is_active` hoặc `sort_order` trong migration đầu.
- Dùng `is_active` hiện có làm trạng thái hiển thị tương ứng Frontend `active`; không tạo thêm cột `active`.
- Không thêm `featured` chỉ vì ProductResource Frontend có checkbox đó: audit thấy field không tồn tại trong Frontend Product migration/model.
- Không backfill SKU, category assignments, brand, translations hoặc giá bằng dữ liệu tự nghĩ ra. Lập mapping có nguồn trước migration/data update.
- Kiểm tra slug trùng, dữ liệu NULL, foreign keys hiện có và row counts trên bản sao trước khi thêm unique/FK.
- Mọi migration rollback phải được rà soát; không sao chép điều kiện `down()` chỉ rollback ở local từ Frontend.

### 3.2 Baseline catalog

**Bảng mới `categories`**

Đề xuất cho nhánh một locale:

| Cột | Kiểu / null / default | Index / quan hệ |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED`, PK, auto-increment | Primary key |
| `parent_id` | `BIGINT UNSIGNED NULL` | Index; FK tự tham chiếu `categories.id`, `ON DELETE SET NULL`, `ON UPDATE CASCADE`; chỉ dùng nếu giữ category hierarchy |
| `name` | `VARCHAR(255) NOT NULL` | Không tự đặt giá trị mặc định |
| `slug` | `VARCHAR(70) NOT NULL` | Unique sau kiểm tra collision; nếu không thể bảo đảm uniqueness, dừng migration để xử lý dữ liệu |
| `image_path` | `VARCHAR(255) NULL` | URL/file key; không copy đường dẫn vật lý từ Frontend một cách mù quáng |
| `sort_order` | `INT UNSIGNED NOT NULL DEFAULT 1` | Index nếu query/order volume cần; ánh xạ từ Frontend `order` |
| `deleted_at` | `TIMESTAMP NULL` | Soft delete nếu admin cần khôi phục danh mục |
| `created_at`, `updated_at` | timestamps nullable theo Laravel | — |

Frontend dùng tree package và có cột tree do package tạo động. Thiết kế trên là phương án Laravel/Eloquent thay thế; chỉ cần `parent_id` cho parent/children. Nếu UI hoặc nghiệp vụ cần nested-set/ordering semantics đặc biệt, phải kiểm tra package/schema riêng trước khi chọn.

**Bảng mới `product_category`**

| Cột | Kiểu / null / default | Index / quan hệ |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED`, PK, auto-increment | Primary key |
| `product_id` | `BIGINT UNSIGNED NOT NULL` | FK `products.id`, `ON DELETE CASCADE`, `ON UPDATE CASCADE`, index |
| `category_id` | `BIGINT UNSIGNED NOT NULL` | FK `categories.id`, `ON DELETE CASCADE`, `ON UPDATE CASCADE`, index |
| `created_at`, `updated_at` | timestamps nullable theo Laravel | — |
| Composite unique | `(product_id, category_id)` | Ngăn gắn lặp cùng sản phẩm/danh mục |

Migration Frontend có pivot nhiều-nhiều nhưng không khai báo composite unique; Backend nên bảo đảm không phát sinh pivot trùng.

**Bổ sung `products` theo hướng staged**

Không thay cột hiện hữu. Các cột dự kiến cho catalog:

| Cột | Kiểu / null / default | Index / quan hệ | Trạng thái |
| --- | --- | --- | --- |
| `sku` | `VARCHAR(100) NULL` | Nullable unique index; MySQL allows multiple NULL values. | Implemented nullable unique; no SKU mapping/backfill was inferred for existing products. |
| `quantity` | `INT UNSIGNED NULL` | Legacy field retained for compatibility; it is not inventory or order availability. | Preserved but not read for purchase checks and never decremented. |
| `price` | `DECIMAL(12,2) NULL` | Legacy product-level price retained; storefront/checkout do not use it. | Existing values remain unchanged; new online orders require a priced specification. |
| `sale_price` | `DECIMAL(12,2) NULL` | Legacy product-level sale price retained; storefront/checkout do not use it. | Existing values remain unchanged; no implicit mapping to a specification. |
| `availability_status` | `VARCHAR(24) NOT NULL DEFAULT 'available'` | Product-level status shared by its specifications; not a quantity. | Added by the Prompt 12 pending migration; default reflects the supplied "Sẵn hàng (Sản xuất 24/7)" status. |
| `brand_id` | `BIGINT UNSIGNED NULL` | FK đến `brands.id`, `ON DELETE SET NULL`, `ON UPDATE CASCADE` | Chỉ tạo nếu Brand admin/catalog được xác nhận; Brand không xuất hiện trong public product Blade. |
| `deleted_at` | `TIMESTAMP NULL` | Index tùy query | Chỉ thêm nếu Product admin cần soft-delete giống Frontend. |

Các cột Backend hiện tại được giữ nguyên: `name` (string), `slug` (unique), `summary`, `description` (longText), `image_path`, `is_featured`, `is_active`, `sort_order`. Không thêm `active` hoặc `featured` trùng nghĩa. Không bắt buộc Spatie Media Library: trước mắt có thể dùng `image_path` + Laravel filesystem; nhiều ảnh/conversions là một scope riêng.

**Bảng mới `product_variants` (Prompt 12, migration additive đang Pending)**

| Cột | Kiểu / null / default | Index / quan hệ |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED`, PK | Primary key |
| `product_id` | `BIGINT UNSIGNED NOT NULL` | FK `products.id`, cascade on delete/update |
| `name` | `VARCHAR(255) NOT NULL` | Unique cùng `product_id` |
| `measure_value` | `DECIMAL(10,3) NULL` | Ví dụ trọng lượng; không suy luận từ tên |
| `measure_unit` | `VARCHAR(24) NULL` | Ví dụ `kg` |
| `price`, `sale_price` | `DECIMAL(12,2) NULL` | Giá riêng; `sale_price <= price`; NULL nghĩa là cần báo giá |
| `is_active` | `BOOLEAN NOT NULL DEFAULT false` | Admin chủ động bật |
| `sort_order` | `INT UNSIGNED NOT NULL DEFAULT 0` | Thứ tự hiển thị |
| `created_at`, `updated_at` | timestamps | — |

`order_items` nhận `product_variant_id` nullable với `RESTRICT ON DELETE`, cùng các snapshot `variant_name`, `variant_measure_value` và `variant_measure_unit`. Giá và tổng dòng tiếp tục được snapshot trong `unit_price`/`line_total`. Không có variant nào được backfill hoặc tự tạo; các giá và ghi chú hiện có được giữ nguyên.

**Giá trị và data migration**

- `sku`: không tự sinh nếu chưa thống nhất quy tắc; cột giữ nullable và unique.
- `quantity`: giữ nguyên nhưng không dùng để biểu thị tồn kho, chặn đặt hàng hoặc giảm số lượng. Không backfill hay cập nhật dữ liệu cũ.
- `products.price`/`sale_price`: giữ nguyên như dữ liệu legacy; không dùng làm giá của một quy cách và không tự chuyển sang biến thể.
- `product_variants.price`/`sale_price`: chỉ nhập khi chủ dữ liệu xác nhận đúng tên/đơn vị quy cách; giá chưa xác nhận để NULL và không cho checkout.
- Availability: lưu ở cấp Product (`available` hoặc `paused`), độc lập với quantity. Từng specification có thêm `is_active`.
- `product_category`: mapping sản phẩm -> danh mục do chủ dữ liệu duyệt. Không gán tự động theo tên/slug nếu chưa có mapping chính thức.
- `name` và `description`: giữ nguyên để các view/tests hiện tại tiếp tục chạy.

### 3.3 Đa ngôn ngữ (conditional schema)

Locale prefix và translated models là hành vi đã xác minh, nhưng yêu cầu hỗ trợ tất cả locale cần được xác nhận. Nếu chỉ dùng tiếng Việt, giữ Product `name`/`description` hiện tại và Category `name` dạng string; không cài Translatable chỉ để tương thích hình thức.

Nếu cần nhiều locale, đề xuất schema additive thay vì đổi trực tiếp cột đang có:

| Bảng | Cột | Ràng buộc |
| --- | --- | --- |
| `product_translations` | `id BIGINT UNSIGNED PK`, `product_id BIGINT UNSIGNED NOT NULL`, `locale VARCHAR(5) NOT NULL`, `name VARCHAR(255) NOT NULL`, `description LONGTEXT NULL`, timestamps | FK product `ON DELETE CASCADE`; unique `(product_id, locale)`; index locale |
| `category_translations` | `id BIGINT UNSIGNED PK`, `category_id BIGINT UNSIGNED NOT NULL`, `locale VARCHAR(5) NOT NULL`, `name VARCHAR(255) NOT NULL`, timestamps | FK category `ON DELETE CASCADE`; unique `(category_id, locale)`; index locale |

Backfill chỉ tạo translation cho locale mặc định từ text đang có; không tạo bản dịch giả. Models/views phải dùng accessor rõ ràng (`nameForLocale`/`displayName`) với fallback có kiểm thử. Nếu chọn Spatie Translatable thay cho translation tables, phải có quyết định riêng về staged JSON conversion và giải quyết locked release không hỗ trợ Laravel 13 trước khi viết migration.

### 3.4 Các bảng tùy chọn theo phạm vi đã duyệt

| Bảng / package schema | Khi nào cần | Kế hoạch |
| --- | --- | --- |
| `brands` | Nếu cần Product brand relation hoặc BrandResource | Frontend fields: `name VARCHAR(30)`, `slug VARCHAR(30)`, `logo VARCHAR(100) NULL`, `order INT DEFAULT 1`, timestamps, soft delete. Backend nên dùng naming thống nhất (`logo_path`, `sort_order`) nếu quyết định schema mới; unique slug chỉ sau collision check. |
| `attributes`, `attribute_values`, `attribute_value_product` | Chỉ khi giữ attribute facets/admin filters | Triển khai sau khi chốt các field/type được lọc; giữ FK/integrity và unique code/attribute-product mapping. Không cần để render current public product detail. |
| `labels`, `label_product`, `sliders` | Chỉ nếu resource/use case được chọn | Không thuộc baseline public Blade; không migrate chỉ vì resource có trong Filament. |
| `user_addresses` | Chỉ khi profile phải lưu địa chỉ | Frontend schema: `user_id` FK cascade; `country_iso VARCHAR(2)`, `city VARCHAR(60)`, `street VARCHAR(60)`, `house_number VARCHAR(10)`, `zip_code VARCHAR(15)`, timestamps. Không dùng cho guest quick-order hiện chỉ gửi email. |
| Spatie permission tables | Nếu Filament role-gated admin được chọn | Sinh schema bằng migration/package đã tương thích; không tự tạo hoặc copy user migrations. Bảo toàn guard/key type. |
| Spatie `media` | Nếu cần nhiều ảnh, conversions hoặc upload resource tương tự Frontend | Chỉ dùng schema chính thức và thử storage/extensions; nếu chỉ một ảnh, giữ `image_path`. |
| Cart/favorite tables | Không cần cho behavior hiện tại | Cart và favorites đang dùng cookie; không tạo bảng trừ khi yêu cầu đồng bộ qua tài khoản được duyệt. |
| `orders`, `order_items` | Không có trong Frontend | Đã được chọn cho authenticated cart checkout; schema additive, snapshot order/customer and product pricing. |

Không thay đổi `users`, `company_profiles`, Laravel session/password reset/cache/queue tables. Không duplicate base migrations.

**Order schema đã chọn cho cart checkout**

| Bảng | Cột và ràng buộc |
| --- | --- |
| `orders` | `id BIGINT UNSIGNED PK`; `user_id BIGINT UNSIGNED NULL` FK `users.id ON DELETE SET NULL`; `customer_name VARCHAR(255)`, `customer_email VARCHAR(255)`, `phone VARCHAR(30)`, `address VARCHAR(500)` required snapshots; `status VARCHAR(32) DEFAULT 'pending'` indexed; `total DECIMAL(12,2)`; timestamps. |
| `order_items` | Existing product/SKU/price/quantity/line-total snapshots, plus nullable `product_variant_id` FK with `RESTRICT ON DELETE` and nullable `variant_name`, `variant_measure_value`, `variant_measure_unit` snapshots. Existing historical items may leave variant fields NULL. |

`phone` and `address` are required on checkout; customer name/email come from the authenticated User when present. Checkout locks Product and ProductVariant rows, validates the selected variant belongs to the selected product and remains active, reads the current variant price server-side, and saves immutable snapshots in a transaction. It never uses or decrements `products.quantity`. A price change since cart insertion is shown to the customer and requires explicit confirmation. No tax, shipping fee, discount, payment, or stock reservation was added.

## 4. Models và data contract

### Models cần tạo hoặc sửa

| Model | Kế hoạch |
| --- | --- |
| `Product` (sửa) | Giữ schema/legacy commercial data; thêm `availability_status` và `variants(): hasMany(ProductVariant::class)`. `is_active` tiếp tục điều khiển public visibility; `availability_status` điều khiển nhận đơn; không sử dụng `quantity` cho inventory. |
| `ProductVariant` (mới) | Một Product có nhiều specifications; lưu name, optional measurement/unit, regular/sale price, active state và sort order. Không tạo variant mặc định hoặc dữ liệu kinh doanh suy đoán. |
| `Category` (mới) | Fillable `parent_id,name,slug,image_path,sort_order`; casts sort order int; `parent()`/`children()` self relations; `products(): belongsToMany(Product::class, 'product_category')`; slug generation theo helper/framework hoặc package tương thích. Localization accessor chỉ nếu locale gate bật. |
| `Brand` (mới, optional) | Tạo khi Brand admin/relation được chấp thuận; fillable/casts + `products(): hasMany(Product::class)`; unique slug policy phải kiểm tra trước. |
| `Attribute`, `AttributeValue`, `Label`, `Slider` (optional) | Không tạo trong baseline. Chỉ khi admin/facet requirement được chốt; khai báo đúng relationships/pivot, không thêm model không có chức năng dùng. |
| `User` (sửa có điều kiện) | Giữ fillable/hidden/password casts/auth behavior. Thêm `HasRoles` chỉ khi permission package/admin được duyệt; `addresses(): hasMany(UserAddress::class)` chỉ nếu addresses được duyệt. Không thêm phone/address columns vào `users` theo suy đoán. |
| `UserAddress` (optional) | Tạo khi profile address UI được đưa vào; `belongsTo(User::class)`. |
| `Order`, `OrderItem` | Implemented for the approved cart checkout; snapshot order/user and line-item fields, with User/Product/Order relationships. |

### Methods/accessors cần port/adapt

- Product image URL: Backend dùng `image_path`; tạo helper/view-model/accessor thống nhất để render local public/storage paths. Không bắt buộc chuyển `getFirstImgUrl()`/MediaLibrary nếu giữ một ảnh.
- Category/Product translated display name: chỉ khi locale gate bật; fallback locale phải deterministic và có test.
- Price/discount: storefront and checkout use only `ProductVariant.price`/`sale_price`; parent Product prices remain legacy. Checkout uses integer minor units, and a changed price requires customer confirmation.
- Availability: display Product `availability_status` and Variant `is_active`; ignore `products.quantity` without changing its stored values.
- Slug: giữ slug hiện có và unique constraint; không tự regenerate slug làm thay URL của sản phẩm đang tồn tại.

## 5. Backend HTTP architecture

### Controllers / Form Requests

| Thành phần | Việc dự kiến |
| --- | --- |
| `HomeController` hiện có | Bổ sung category menu/featured product datasets và storefront homepage sections; giữ `companyProfile` query/contract hiện có. Không thay bằng Frontend `IndexController` nguyên trạng. |
| `ProductController` hiện có | Giữ `products.index` và `products.show`; bổ sung category/filter/pagination/search theo MySQL sau khi UI filters được chốt. Detail vẫn lọc sản phẩm active và giữ route hiện có. |
| `CatalogController` (mới) | Category page, siblings/children, breadcrumbs, products paginator; có thể nhập logic vào controller hiện hữu nếu nhỏ. |
| `CartController` (mới) | Cookie cart index/store/update/destroy; parse product IDs có kiểm soát, tính lại display values từ DB, không tin price trong cookie. |
| `FavoriteProductController` (mới) | Cookie favorites index/toggle; chỉ IDs trong cookie, hydrate products từ DB. |
| `OrderController` (mới) | Guest/account checkout; authenticated list/show own orders with server-side ownership check. |
| Auth/Profile controllers (mới/adapt) | API register/login/logout/password reset/verification/profile/password update/account deletion; reuse Backend User/Auth configuration; no duplicate auth tables. |
| Filament Panel/resources (optional) | Chỉ sau dependency gate; bắt buộc server-side authorization/role gates, không dựa vào việc ẩn link. Port Product/Category trước; các resource khác cần duyệt. |

Form Requests hiện có: catalog filters, cart create/update, checkout, login/register/profile/password reset/password change. Checkout xác thực thông tin khách, email, điện thoại, địa chỉ, khu vực tùy chọn, ghi chú và idempotency token.

### Repositories / Actions / Services

- `ProductCatalogRepository` hoặc query object dùng Eloquent/MySQL cho filter, sort, category, price; abstraction chỉ thêm nếu cần thay đổi driver/test seam.
- `CategoryRepository` chỉ nếu tree/breadcrumb query phức tạp; tránh copy Fitness-only query helpers.
- Cart/Favorite cookie Actions/Repositories validate payloads; cart lines store both Product and Variant IDs. Prices and orderability are reloaded from DB.
- `OrderService` creates order/lines and snapshots current variant data in a transaction, without stock deductions; optional notification is sent after persistence and cannot roll back the order.
- Không bắt buộc giữ Repository interface chỉ để giống Frontend. Controller dùng Eloquent trực tiếp vẫn phù hợp cho truy vấn đơn giản.
- Không tạo Elasticsearch service/reindex command trong nhánh MySQL-only.

### Middleware / Providers / Routes

- Giữ `bootstrap/app.php`, `bootstrap/providers.php` và middleware stack hiện có. Chỉ đăng ký custom alias/middleware khi feature được chọn.
- Localization middleware/routes chỉ bật khi locale gate được duyệt; route name/path cần plan tương thích với Backend URLs.
- Authentication/authorization: dùng `auth`, `guest`, signed URL/verification middleware, CSRF và rate-limit framework; admin routes phải có middleware + policy/gate.
- `AppServiceProvider`: thêm bindings/view composers chỉ khi cần; không gắn Elasticsearch. Filament Panel provider chỉ đăng ký khi Filament phase đã pass.
- Giữ routes Backend: `home`, `about`, `contact`, `products.index`, `products.show`.
- API route names bổ sung hiện có: `api.products.*`, `api.categories.index`, `api.catalog.*`, `api.cart.*`, `api.favorites.*`, `api.checkout`, `api.orders.*`, `api.register/login/logout`, `api.profile.*`, plus framework-compatible password/email-verification names. Existing `home/about/contact/products.*` routes remain.
- Nếu chọn localized URLs, route names/locales được kiểm tra bằng `route:list`; auth routes hiện Frontend nằm ngoài localized group, không sao chép cấu trúc mà chưa chốt UX.

## 6. Giao diện, assets và dữ liệu truyền vào Blade

### Templates dự kiến

**Tạo/adapt trong Backend, không copy nguyên project:**

- Storefront partials/components: header navigation, footer, product card, breadcrumbs, notices/validation errors.
- `resources/views/categories/index.blade.php` (mới) cho category/pagination.
- `resources/views/cart/index.blade.php`, `resources/views/favorites/index.blade.php` (mới).
- `resources/views/orders/checkout.blade.php`, `orders/confirmation.blade.php`, `orders/index.blade.php`, `orders/show.blade.php` cho guest/account checkout và order history.
- `resources/views/products/prices.blade.php`, `pages/process.blade.php` và `pages/delivery-areas.blade.php` cho bảng giá, quy trình và thông tin vùng giao hàng chưa được xác nhận.
- Auth/profile views cần thiết (register/login/forgot/reset/verification/profile) theo Backend layout.

**Sửa/adapt hiện có:**

- `resources/views/layouts/site.blade.php`: hợp nhất navigation/footer/styles, giữ công ty links.
- `resources/views/pages/home.blade.php`: thêm storefront sections vào `CompanyProfile`/sản phẩm Backend hiện tại.
- `resources/views/products/index.blade.php`, `products/show.blade.php`: dùng Product contract Backend và route names Backend, không xóa route.
- Giữ `pages/about.blade.php`/`pages/contact.blade.php`; cập nhật giao diện chỉ khi cần, không đổi nội dung/binding.

### View data và forms

| View | Data tối thiểu dự kiến |
| --- | --- |
| Home | `companyProfile`, root/child `categories`, `featuredProducts`, cookie `favoriteIds`. |
| Catalog | `category`, `breadcrumbs`, `categoryOptions`, `products` paginator và query filters. |
| Product detail | Backend `product` fields/relationships, `favoriteIds`, validation status. |
| Cart | `cart` summary từ Repository: product records, quantities, server-side prices, availability và subtotal; empty state. |
| Favorites | products hydrated từ Product và validated cookie `favoriteIds`; empty state. |
| Checkout/history | server-side `cart` summary; order list/detail scoped bằng authenticated `user_id`. |
| Profile | authenticated User `name/email`, verification state/status; address list không được thêm. |
| Shared header | CompanyProfile, root categories, auth state and server-checked admin visibility. Cart/favorite counts omitted to avoid parsing untrusted cookies on unrelated pages. |

Forms: cart POST/PATCH/DELETE; favorite POST; guest/account checkout; auth/profile forms use CSRF, server validation, errors and old input. Checkout stores a server-generated token to prevent duplicate order creation. Link navigation dùng route helpers của Backend; giữ `about/contact` và current product URLs. Confirm empty, unavailable and validation states.

### CSS, JavaScript và Vite

- Chuyển `public/css/da-sach.css` vào Backend `resources/css/storefront.css`, import cùng overrides từ `resources/css/app.css` và dùng Vite đã cấu hình trong Backend.
- Chỉ copy `da-vien.png` và `ice-cubes.svg`, hai asset đang được giao diện Backend tham chiếu; không chuyển fitness imagery, generated Filament assets hoặc font riêng.
- Frontend không có `package.json`, lockfile, `vite.config.js`, `resources/js`, `resources/css` hoặc storefront script tags. Các tương tác chính dùng HTML forms/details; Backend có một handler nhỏ khóa nút gửi checkout sau lần submit đầu.
- Vite build cần được chạy trên môi trường có Node.js/npm trước khi phục vụ production.
- Không chép generated Filament assets từ `public` hoặc `vendor`; để package/version được duyệt publish assets theo đúng Laravel 13 workflow.

## 7. Dependencies

Không copy `composer.json`, `composer.lock`, `package.json` hoặc lockfile Frontend sang Backend. Backend manifest hiện là Laravel `^13.17`, PHP `^8.3`, Tinker `^3.0`.

| Package | Locked Frontend version / assessment | Kế hoạch |
| --- | --- | --- |
| Laravel framework | Frontend `v12.77.0`, requirement `^12.0` | Giữ Backend Laravel 13; không cài framework từ Frontend. |
| Tinker | `v2.11.1`, Illuminate constraints đến 12 | Không chuyển; Backend đã dùng Tinker 3.x. |
| `spatie/laravel-translatable` | `6.11.4`, locked constraints đến Laravel 12 | Blocker nếu giữ package ở đúng lock. Trước tiên xác nhận đa ngôn ngữ; nếu cần package, resolve phiên bản hỗ trợ Laravel 13 và PHP runtime cụ thể. Không ghi version mới khi chưa xác minh solver/extension. |
| `spatie/eloquent-sortable` | `4.5.2`, Illuminate constraints đến 12 | Không cần trong baseline; dùng `sort_order` + Eloquent orderBy. Chỉ chọn bản compatible nếu sau này tree/admin thực sự cần behavior package. |
| Filament | `3.3.62`; Backend Composer resolved it with Laravel 13 after dependency updates | Core only; no Spatie Translatable, Permission or Frontend plugins. Requires `ext-intl`; PHP CLI ini must enable it. Symfony Console resolves to 7.4 and several Symfony 8 components to 8.1.15 under current Laravel 13 constraints. |
| Media Library | `spatie/laravel-medialibrary 11.25.1` + Filament plugin `3.3.62`, constraints cho Laravel 13/PHP 8.3 | Optional; mặc định dùng `image_path` + Laravel filesystem. Chỉ thêm nếu upload/multiple media/conversions cần thiết. |
| Permission | `spatie/laravel-permission 6.25.0`, constraints cho Laravel 13 | Optional nếu Filament roles được dùng; không tạo RBAC trước khi scope/roles được duyệt. |
| Localization | `mcamara/laravel-localization 2.4.2`, constraints cho Laravel 13/PHP 8.3 | Optional, package lock cho phép 13. Chỉ thêm khi locale-prefixed URLs được xác nhận; nếu locale đơn, Laravel built-in config/translations đủ. |
| Trees | `efureev/laravel-trees 5.6.0`, constraints cho Laravel 13/PHP 8.3 | Không bắt buộc; đề xuất self-referencing `parent_id` nếu chỉ cần root/children. |
| Sluggable | `spatie/laravel-sluggable 3.8.1`, constraints cho Laravel 13 | Optional; Laravel/Eloquent helper tự quản lý slug có thể đủ. Không regenerate các slug đã public. |
| Elasticsearch client | `8.19.1`, PHP compatible nhưng cần external Elasticsearch service; repository đang dùng thật | Không thêm trong nhánh MySQL. Thay implementation tìm kiếm, filter, sort và facets trong app. |
| Breeze | `2.4.3` dev package, constraints cho Laravel 13 | Scaffolding, không phải runtime requirement. Có thể dùng sau khi duyệt nếu cần scaffold; không chạy installer/Composer hooks trong giai đoạn này. |
| Sanctum / Inertia / Ziggy | Compatible constraints, nhưng code use không được xác minh trong storefront | Không thêm: Blade/session storefront không cần API auth, SPA hoặc Ziggy theo audit. |
| Debugbar | `3.16.5` locked Illuminate constraints đến Laravel 12 | Không port; dev-only và incompatible ở locked release. |
| PHP test/dev tools | Frontend dùng PHPUnit 11.5.58/Panther và tools khác | Dùng test stack hiện có của Backend; không mang dev dependencies chưa cần. |

Composer scripts Frontend có `artisan:package:discover`, `filament:upgrade`, `vendor:publish --force` và post-create migration/key generation. Không copy/chạy scripts này trên Backend. Chỉ cập nhật Backend dependency manifests sau khi lựa chọn package được duyệt; xem `composer update --dry-run`/`composer prohibits` trước khi thực sự cập nhật lock.

## 8. Các giai đoạn triển khai đề xuất

Các giai đoạn dưới đây chỉ được bắt đầu sau khi người dùng xác nhận kế hoạch. Không có giai đoạn nào cho phép sửa Frontend.

### Giai đoạn 0 — Chốt phạm vi và hợp đồng dữ liệu

- **Mục tiêu:** Chốt locale, admin/resources, category hierarchy, attribute filters, image strategy, SKU, price unit, cart persistence và quick-order email.
- **Files:** Không sửa source; cập nhật yêu cầu/kế hoạch nếu cần.
- **Phụ thuộc:** Hoàn thành audit; cần ý kiến người dùng với các câu hỏi ở mục 2.
- **Rủi ro:** Nếu không chốt price/SKU/locale, migration sẽ tạo dữ liệu sai hoặc phải chuyển đổi lại.
- **Nghiệm thu:** Có quyết định rõ cho từng optional feature; có mapping 11 sản phẩm và danh mục nếu cần gán dữ liệu.
- **Kiểm tra/lệnh:** Không chạy lệnh thay đổi. Lập data mapping từ bản sao/read-only export được duyệt; không đọc/sửa `.env`.

### Giai đoạn 1 — Dependency resolution và thiết kế schema cuối

- **Mục tiêu:** Xác minh package graph tương thích PHP 8.3+/Laravel 13; khóa naming/nullability/FK/index/rollback.
- **Files có thể sửa sau phê duyệt:** `composer.json`, `composer.lock` của Backend, chỉ khi package thực sự cần; không đụng manifests Frontend. Có thể thêm schema design/tests sau bước này.
- **Thay đổi:** Ưu tiên native Laravel/Eloquent. Tách quyết định Filament, Media Library, Localization, Translatable và Permission.
- **Phụ thuộc:** Giai đoạn 0; Composer resolver/package docs.
- **Rủi ro:** Locked Translatable, Sortable và Debugbar constraints không hỗ trợ Laravel 13; composer scripts có side effects.
- **Nghiệm thu:** Composer graph không có conflict với PHP target; packages có lý do sử dụng; không copy scripts/hooks.
- **Lệnh xác minh dự kiến (chưa chạy):** `composer validate`; `composer prohibits laravel/framework ^13`; `composer update --dry-run --no-scripts <packages-da-chon>` trên Backend. Chạy riêng sau xác nhận, không cài trong planning.

### Giai đoạn 2 — Additive migrations và Eloquent data layer

- **Trạng thái hiện tại:** Read-only `migrate:status` reports 13 migrations Ran and two Pending: checkout metadata plus Prompt 12 product variants/availability. Neither pending migration has been run on MySQL. The existing 11 products and commercial fields were not changed during Prompt 12.
- **Mục tiêu:** Thêm Category, product fields/pivot đã duyệt và mappings; bảo toàn existing products/company/users.
- **Files tạo:** migrations mới dưới `database/migrations/`; `app/Models/Category.php`, `Order.php`, `OrderItem.php`; optional `Brand`, `Attribute`, `AttributeValue`, `UserAddress`, translation models theo scope.
- **Files sửa:** `app/Models/Product.php`; optional `app/Models/User.php`; optional seeder chỉ cho catalog test/dev, không thay thế seeders hiện có.
- **Thay đổi cụ thể:** Nullable staged columns; FK/index/unique; mapping `active -> is_active`; seed/backfill chỉ từ approved mapping. Giữ tên/description hiện có đến khi locale strategy được chốt.
- **Phụ thuộc:** Giai đoạn 0-1; migration data map SKU/price/category.
- **Rủi ro:** Slug/SKU collisions, MySQL JSON behavior, FK mismatch, live data nullability, rollback behavior.
- **Nghiệm thu:** Migration chạy trên disposable MySQL; row count CompanyProfile/products/users giữ nguyên; unique/FK integrity; rollback strategy đã được review. Không dùng `migrate:fresh` hay `db:wipe`.
- **Lệnh xác minh dự kiến (chưa chạy):** Trên DB tạm: `php artisan migrate --pretend`, sau đó `php artisan migrate`; `php artisan migrate:status`; chạy migration tests. Không trỏ các lệnh tới database chứa dữ liệu thật.

### Giai đoạn 3 — Catalog, routes và storefront Blade

- **Trạng thái hiện tại:** Đã tích hợp trang chủ, danh sách sản phẩm, category browse, product detail, tìm kiếm/lọc giá/sắp xếp/phân trang, menu, breadcrumbs và dữ liệu ảnh fallback.
- **Mục tiêu:** Category browse/pagination, product list/detail, image handling, menu/breadcrumbs, search/filter trên MySQL.
- **Files tạo:** `resources/views/categories/index.blade.php`, `resources/views/partials/{header,footer,product-card,catalog-filters,flash}.blade.php`, `resources/css/storefront.css`, `resources/css/storefront-overrides.css`; copy có chọn lọc `public/img/da-vien.png` và `public/img/ice-cubes.svg`.
- **Files sửa:** `routes/web.php`, `HomeController`, `ProductController`, `CategoryController`, `AppServiceProvider`, `CatalogFilterRequest`, `ProductCatalogQuery`, `resources/css/app.css`, layout và các trang home/about/contact/products.
- **Thay đổi cụ thể:** Giữ route names hiện hữu, lọc sản phẩm active, API response shape và MySQL/Eloquent; thêm `min_price`/`max_price` cho bộ lọc UI. Không tạo trang public Brand vì Frontend không có route/page đó.
- **Phụ thuộc:** Giai đoạn 2; locale routing phụ thuộc giai đoạn 0.
- **Rủi ro:** URL/name collisions, category tree semantics, image fallback, translated names, pagination state.
- **Nghiệm thu:** Home/about/contact/product routes giữ nguyên; category/product views, empty/404/inactive states và lọc được kiểm thử.
- **Lệnh xác minh:** PHPUnit pass; sau khi build Vite, browser smoke test cho home và product detail render thành công. Checkout thực tế trên MySQL vẫn bị chặn bởi migration metadata và dữ liệu sản phẩm thiếu giá.

### Giai đoạn 4 — Cookie cart, favorites và guest/account checkout

- **Trạng thái hiện tại:** Cookie cart/favorites có Blade CRUD; variant-aware checkout snapshots Product/Variant and price in a transaction, requires confirmation when the current price changed, and uses an idempotency token. Legacy quantity is preserved but not read or decremented. Cart is cleared only after successful order persistence.
- **Phạm vi đã chọn:** Lưu đơn `pending`; không yêu cầu đăng nhập. Thông tin email thông báo cho cửa hàng là tùy chọn, không điều kiện để lưu đơn. Không đặt giá cho sản phẩm chưa có giá trong database.
- **Mục tiêu:** Cookie cart/favorite CRUD và checkout khách/tài khoản; cart/favorites không lưu trong DB, orders được lưu.
- **Files tạo:** `CartController`, `FavoriteProductsController`, `OrderController`; Requests; cart/favorite Actions/Repositories, `OrderService`; migrations/models Order; API routes; feature tests.
- **Files sửa:** `routes/web.php`, Cart/Favorite/Order controllers để hỗ trợ HTML và JSON, shared layout/header/product card, product detail, home view và `AppServiceProvider` view composer.
- **Thay đổi cụ thể:** Cart cookie stores both Product and Variant IDs plus a comparison-only price snapshot; current price/orderability comes from DB. Legacy product-only cookies receive an explicit re-add message. Checkout saves order/line snapshots transactionally without stock deductions; optional email remains post-commit.
- **Phụ thuộc:** Giai đoạn 3; mail recipient/config được duyệt.
- **Rủi ro:** Old cart cookie payloads require re-adding specifications; real MySQL migrations/checkout remain unverified, and order email delivery is unverified.
- **Nghiệm thu:** Add/update/remove, favorite toggle, empty state, guest/account checkout, validation, server-side totals, order snapshot/history/privacy và duplicate submission được kiểm thử.
- **Lệnh xác minh:** PHPUnit pass on SQLite `:memory:`. No MySQL migration or checkout was run; both require separate review/approval.

### Giai đoạn 5 — Auth/profile

- **Trạng thái hiện tại:** Hoàn tất Blade login/register/logout/reset/verification/profile/dashboard/confirm-password, dùng session, User table, password reset tokens và email verification hiện có; các API endpoints vẫn được giữ.
- **Mục tiêu:** Tích hợp login/register/logout/reset/verify và profile đúng với Backend User table.
- **Files tạo:** `routes/auth.php`, `app/Http/Controllers/Auth/WebAuthController.php`, `WebProfileController.php`, `resources/views/auth/*`, Feature tests.
- **Files sửa:** `routes/web.php` (API auth routes được đặt tên `api.*` để tránh xung đột với Breeze-style web routes), layout site và `User.php`.
- **Thay đổi cụ thể:** Session authentication, password hashing, verification, rate limiting, unique email; address profile chỉ với xác nhận và migration riêng.
- **Phụ thuộc:** User/schema audit; không tạo lại users/password-reset/session tables.
- **Rủi ro:** Email reset/verification cần mail transport được cấu hình; production cần build Vite assets.
- **Nghiệm thu:** Web/API auth, profile, reset và signed verification test pass; không sửa dữ liệu người dùng hiện có.
- **Lệnh xác minh:** Auth tests pass trên SQLite; login/register/forgot-password GET render trên browser. Không gửi form auth hoặc email thật; account CRUD runtime còn chưa xác minh.

### Giai đoạn 6 — Admin (đã triển khai)

- **Mục tiêu:** Cung cấp panel quản trị cần thiết mà không port toàn bộ Frontend roles/plugins.
- **Files tạo:** Panel provider, Product/Category/Brand/Order resources, resource pages, Brand model/migrations, admin access migration và access/CRUD tests.
- **Files sửa:** Backend `composer.json`/`composer.lock`, `bootstrap/providers.php`, User/Product models, route console, product image view.
- **Thay đổi cụ thể:** Filament core `3.3.62`; public-disk uploads cho product/category/brand; Orders có trạng thái mới → xác nhận → chuẩn bị giao → đã giao, hoặc hủy theo bước hợp lệ; Product deletion bị chặn khi có order item; không có UserResource/role editor. `admin:grant {email}` và `admin:revoke {email}` cấp quyền qua CLI.
- **Phụ thuộc:** `ext-intl` phải bật trong cả CLI và PHP phục vụ ứng dụng. Dependency graph cập nhật Symfony packages trong các constraints Laravel 13; `league/commonmark` được nâng lên bản vá `2.11.1`.
- **Rủi ro:** Migration DDL chưa được xác minh trên disposable MySQL và chưa chạy trên database hiện tại; cần cấp ít nhất một admin sau khi schema được áp dụng.
- **Nghiệm thu:** Guest bị chuyển đến login Admin; user thường bị từ chối; admin truy cập panel; Product/Category/Brand CRUD, chặn xóa Product có OrderItem và chuyển trạng thái Order hợp lệ được kiểm thử.
- **Lệnh xác minh:** `php artisan route:list --path=admin`; test Filament/Auth; `composer validate`; `composer audit`. Filament assets được publish ở Backend và public storage link đã tạo.

### Giai đoạn 7 — Styling/assets/localization

- **Trạng thái hiện tại:** Đã đưa `da-sach.css` vào `resources/css/storefront.css`, import qua `resources/css/app.css`/Vite, thêm responsive overrides, checkout submit guard và copy 2 asset nước đá được dùng. Node.js/npm đã cài; `npm ci` và Vite 8.4.5 build thành công, manifest được tạo. Browser xác nhận 16 route GET và 6 trang ở viewport 375px render/redirect đúng, không tràn ngang hoặc request lỗi. Chưa nghiệm thu checkout trên MySQL.
- **Mục tiêu:** Hoàn thiện responsive UI; locale behavior vẫn chưa được duyệt.
- **Files tạo/sửa:** Backend Vite CSS source, selected `public/img` assets, Blade templates; không chỉnh Frontend.
- **Thay đổi cụ thể:** Không copy fitness art, package hay generated Filament assets. Localization/translations chưa triển khai.
- **Phụ thuộc:** Giai đoạn 3; giai đoạn 0 locale decision; giai đoạn 6 nếu admin assets.
- **Rủi ro:** Broken asset paths, CSP/cache, Vite manifest thiếu, missing translations.
- **Nghiệm thu:** Responsive styles và data-backed controls được tích hợp; Vite build và mobile smoke check đã pass ở các viewport/routes đã nêu, chưa thay thế kiểm thử giao diện toàn diện. Checkout MySQL còn pending.
- **Lệnh xác minh:** `npm ci` cài 56 packages, npm audit 0 vulnerabilities; `npm run build` pass và tạo `public/build/manifest.json`. Build có cảnh báo optional `fontaine` cho font fallbacks; không ảnh hưởng kết quả.

### Giai đoạn 8 — Regression và bàn giao

- **Mục tiêu:** Chứng minh cả chức năng mới và dữ liệu/UX Backend cũ được bảo toàn.
- **Files:** Tests được thêm/sửa trong `tests/Feature`, `tests/Unit`; chỉ sửa ứng dụng nếu test phát hiện lỗi thuộc scope.
- **Kiểm tra:** Feature/unit, MySQL disposable migration, route/auth/admin permission, responsive browser, asset paths, seeded data invariants và dependency audit.
- **Phụ thuộc:** Các giai đoạn đã chọn hoàn tất.
- **Rủi ro:** SQLite test pass nhưng MySQL fail; data count không phản ánh đúng dữ liệu production; package scripts side-effect.
- **Nghiệm thu:** Tất cả targeted tests pass; home/about/contact và 11 sample products còn nguyên; không có unintended DB rows/schema; Feature checklist được người dùng chấp thuận.
- **Lệnh xác minh dự kiến (chưa chạy):** `php artisan test`; `composer validate`; `php artisan route:list`; `php artisan migrate:status` trên target phù hợp; build command chỉ khi asset toolchain tồn tại. Không chạy destructive DB commands.

## 9. Kiểm thử và tiêu chí chất lượng

### Feature tests

- Backend routes hiện có: home/about/contact/product index/show, active filtering, missing slug 404 và current view data.
- Catalog: root/child category, many-to-many products, pagination/sorting/filter (nếu được duyệt), slug 404, inactive product/category behavior.
- Cart: cookie create/read/update/delete, invalid IDs/quantities, product removed/inactive, server-side price use, empty cart.
- Favorites: toggle idempotency, invalid/stale IDs, empty list.
- Guest checkout: contact validation, no-price rejection, server-side totals, order snapshot, idempotency, confirmation and privacy.
- Auth/profile: guest/auth route gates, registration/login/logout/reset/verification, email uniqueness, profile update/deletion protections.
- Admin: unauthorized user denied; authorized role can access only permitted resources/actions.

### Unit tests

- Price formatting and conversion after unit decision.
- Cookie payload normalization/quantity bounds.
- MySQL repository filtering/order behavior where isolated query logic exists.
- Locale fallback/display-name accessor only if multilingual support is enabled.

### Database tests

- Additive migration on disposable MySQL; columns/types/defaults/FKs/indexes/unique constraints.
- Preserve `CompanyProfile`, 11 sample products, current slugs and existing User rows; do not make test depend on destructive refresh of a user database.
- Collision preflight before unique slug/SKU; FK behavior on delete/update.
- Verify JSON/translations only if selected; test MySQL, not SQLite alone.

### UI and security checks

- Responsive screenshots/browser smoke for home, catalog, product, cart, favorites, checkout, orders, auth and optional admin.
- Check Blade data variables, CSRF, form errors, old input, route helpers, locale persistence and broken assets.
- Verify cookie values are untrusted; prices are fetched server-side.
- Verify auth/role policies and rate-limits are enforced server-side.

## 10. Các file Backend dự kiến

Danh sách dưới đây phân biệt phần đã tạo/sửa và những file còn lại cho UI; Frontend không được sửa.

### Có khả năng tạo

- `database/migrations/*_create_categories_table.php`, `*_create_product_category_table.php`, `*_add_catalog_fields_to_products_table.php` (created)
- `database/migrations/*_create_orders_table.php`, `*_create_order_items_table.php` (created)
- Brand table, product `brand_id`, and user `is_admin` migrations (created); attribute filters, translations and `user_addresses` remain optional.
- `app/Models/Category.php`, `Order.php`, `OrderItem.php`, `Brand.php` (created); `Attribute`, `AttributeValue`, `UserAddress` and translation models remain out of scope.
- Catalog/cart/favorites/checkout/auth controllers, requests, actions/services/repositories (API portions created).
- Auth/profile views, Filament panel/resources/pages and server-side access tests (created).
- `resources/views/categories/*`, `cart/*`, `favorites/*`, `orders/*`, shared partials and product pages (storefront UI integrated).
- `resources/css/storefront.css`, `storefront-overrides.css`, selected images in `public/img` (integrated; Vite build completed; generated output ignored).
- `tests/Feature/StorefrontUiTest.php`; `tests/TestCase.php` disables Vite rendering during PHPUnit runs when no build manifest exists.

### Có khả năng sửa

- `app/Models/Product.php`, `User.php`.
- `app/Http/Controllers/HomeController.php`, `ProductController.php`; add scoped controllers.
- `routes/web.php`, `routes/auth.php`, `routes/console.php`.
- Existing site layout and about/contact/product views; adapted to Frontend styling while retaining Backend CompanyProfile and Product data.
- `app/Providers/AppServiceProvider.php` only for necessary bindings/view composers.
- `bootstrap/app.php`/`bootstrap/providers.php` only if Laravel 13 route/middleware/panel registration requires it.
- `composer.json` and `composer.lock` only for dependencies proven necessary and compatible.
- `database/seeders/DatabaseSeeder.php` only if an approved additive development seeder must be registered; preserve existing CompanyProfile/Product seeders and 11-product expectation.

### Explicitly không sửa

Frontend files, `.env`, existing company-profile/product seed content, and manual edits inside `vendor`. Filament assets are generated only in Backend by its supported asset command; do not overwrite them manually.

## 11. Điều kiện dừng / nghiệm thu chung

Dừng và xin xác nhận nếu: cần đổi giá/slug của dữ liệu cũ; cần suy đoán SKU/category mapping; package graph không giải được trên target PHP/Laravel; có migration phá hủy/không rollback an toàn; hoặc phát sinh payment/shipping-fee/status lifecycle mới.

Kế hoạch chỉ được coi là hoàn thành sau khi:

1. Existing Backend routes, CompanyProfile, and 11 sample products vẫn hoạt động.
2. Chỉ những feature được xác nhận mới được triển khai.
3. Additive migrations và data mapping chạy được trên MySQL test database.
4. Tests/UI/access-control đạt checklist của những phases đã chọn.
5. Không thay đổi Frontend.

## Trạng thái hiện tại

Schema catalog/orders/Brand/admin access, API storefront/auth, Filament, Blade storefront and variant-aware checkout are implemented in source. MySQL has 13 Ran and two Pending migrations; neither pending migration was run in Prompt 12. Parent Product price fields and the 11 current product records remain unchanged; no variants or commercial values were inserted. Product variants must be explicitly configured/activated with confirmed pricing in Admin before online checkout. Tests and Vite build status are tracked in `BACKEND_TEST_REPORT.md`; SQLite is not evidence of MySQL runtime. `.env` and Frontend were not changed. Localization and official delivery-area data remain unconfirmed.
