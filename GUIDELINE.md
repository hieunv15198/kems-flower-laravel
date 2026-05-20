# Guideline phát triển dự án Kem's Flower

## 1. Mục tiêu của tài liệu này

Tài liệu này không chỉ nói "cần làm gì", mà còn trả lời rõ:

- Làm theo thứ tự nào để project phát triển có kiểm soát.
- Vì sao cần tách lớp theo MVC + Service + Repository.
- Khi nào dùng Dependency Injection, Strategy Pattern, Event/Listener, Policy.
- Cách thiết kế method/function để code sạch, dễ test, dễ mở rộng.
- Cách chuẩn bị project ngay từ đầu để sau này lên AWS không phải đập đi làm lại.

Project này phù hợp với mục tiêu học nâng cao vì nó có đủ:

- CRUD
- query logic
- business flow
- giao dịch đơn hàng
- background jobs
- authorization
- storage
- deployment

## 2. Đánh giá hiện trạng repository

Hiện tại codebase đang ở trạng thái skeleton:

- Có Laravel 13 cơ bản
- `routes/web.php` mới chỉ có route `/`
- `app/` mới chỉ có `Controller`, `User`, `AppServiceProvider`
- Chưa có domain classes cho `Product`, `Category`, `Order`, `Cart`

Điều này là tốt, vì bạn đang ở điểm rất sạch để dựng kiến trúc chuẩn từ đầu.

## 3. Cách chia vai trò tài liệu cho chuyên nghiệp

Hiện bạn đã tạo 4 file là đúng hướng, nhưng nên phân vai rõ hơn:

- `README.md`
  - giới thiệu project
  - cách setup
  - tech stack
  - bản đồ tài liệu
- `GUIDELINE.md`
  - kiến trúc
  - tiêu chuẩn code
  - cách triển khai từng module
  - giải thích pattern và design decisions
- `ROADMAP.md`
  - timeline theo phase/tuần
  - milestone, output, risk
- `CHECKLIST.md`
  - các việc có thể tick
  - Definition of Done
  - checklist trước khi merge hoặc deploy

Vấn đề của version cũ là:

- `README`, `GUIDELINE`, `ROADMAP` đang trùng nội dung khá nhiều
- phần giải thích "vì sao dùng pattern" còn ngắn
- chưa bám sát trạng thái thực tế của repo
- thiếu tiêu chí hoàn thành cho từng bước
- chưa chỉ ra trade-off giữa "Laravel way" và "enterprise style"

## 4. Nguyên tắc kiến trúc cho project này

### 4.1. Dùng MVC nhưng không nhồi business logic vào Controller

Mục tiêu:

- Controller mỏng
- Business logic tập trung ở Service
- Query phức tạp tập trung ở Repository
- Validation tách qua Form Request

Luồng chuẩn:

1. Request vào route
2. Controller nhận request
3. Form Request validate dữ liệu
4. Controller gọi service
5. Service dùng repository/model để xử lý nghiệp vụ
6. Controller trả về view hoặc redirect

### 4.2. Khi nào nên dùng Service Layer

Nên dùng Service khi:

- Có nhiều bước xử lý nghiệp vụ trong một use case
- Một flow chạm nhiều model
- Cần transaction
- Cần tái sử dụng logic ở nhiều controller
- Cần test riêng logic nghiệp vụ

Ví dụ nên đặt trong service:

- thêm sản phẩm vào giỏ
- tính tổng đơn hàng
- áp coupon
- tạo order từ cart
- chọn payment gateway
- cập nhật trạng thái đơn hàng

Ví dụ không cần đưa vào service:

- lấy danh sách category đơn giản cho dropdown
- query quá nhỏ, chỉ dùng một lần và rất rõ nghĩa

### 4.3. Khi nào nên dùng Repository Pattern

Repository trong Laravel là chủ đề dễ bị lạm dụng, nên dùng có chủ đích.

Nên dùng khi:

- Có query phức tạp cần gom về một chỗ
- Muốn ẩn chi tiết Eloquent khỏi service
- Muốn mock dependency dễ hơn trong unit test
- Có khả năng đổi data source hoặc query strategy sau này

Không nhất thiết dùng repository cho mọi model. Với project học tập nâng cao, bạn có thể áp dụng trước cho:

- `ProductRepositoryInterface`
- `OrderRepositoryInterface`
- `CouponRepositoryInterface`

### 4.4. Dependency Injection

Dependency Injection nên được dùng ở các lớp sau:

- Controller inject Service
- Service inject Repository Interface
- Service inject các collaborators như `PaymentGatewayFactory`, `CartCalculator`, `Dispatcher`

Ví dụ:

```php
final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }
}
```

Lợi ích:

- giảm coupling
- dễ thay thế implementation
- dễ test
- rõ dependency của class

### 4.5. Strategy Pattern

Pattern này rất hợp cho bài toán thanh toán.

Interface:

```php
interface PaymentGatewayInterface
{
    public function charge(Order $order, array $payload): PaymentResult;
}
```

Implementations dự kiến:

- `CashOnDeliveryGateway`
- `StripePaymentGateway`
- `BankTransferGateway`

Không để `if/else` lớn trong `CheckoutService` kiểu:

```php
if ($method === 'cod') { ... }
if ($method === 'stripe') { ... }
```

Thay vào đó:

- map payment method -> gateway class
- resolve gateway tại runtime

### 4.6. Event, Listener, Queue

Khi đơn hàng được tạo thành công, có nhiều việc xảy ra sau đó:

- gửi email xác nhận
- trừ tồn kho
- ghi log
- thông báo admin

Không nên đặt hết trong `OrderService::placeOrder()`.

Nên:

- service chỉ đảm bảo nghiệp vụ cốt lõi
- phát `OrderPlaced`
- listener xử lý hậu kỳ
- các tác vụ chậm cho vào queue

### 4.7. Policy và Authorization

Áp dụng khi có:

- admin CRUD sản phẩm
- user xem đơn của chính họ
- admin đổi trạng thái đơn hàng

Ví dụ:

- `OrderPolicy@view`
- `OrderPolicy@updateStatus`
- `ProductPolicy@create`
- `ProductPolicy@delete`

## 5. Định nghĩa domain cho Kem's Flower

### 5.1. Module cốt lõi

1. Catalog
   - category
   - product
   - product image
   - product variant nếu muốn nâng cấp sau
2. Cart
   - cart
   - cart item
3. Checkout
   - địa chỉ giao hàng
   - phương thức thanh toán
   - tạo order
4. Order
   - order
   - order item
   - payment
5. Customer
   - profile
   - address
   - order history
6. Admin
   - product management
   - category management
   - order management

### 5.2. Scope nên làm ở version 1

Nên giữ scope vừa đủ để học sâu:

- sản phẩm
- danh mục
- giỏ hàng
- checkout
- đặt hàng
- admin cơ bản
- upload ảnh
- auth
- policy
- queue
- test
- deploy AWS

Tạm thời chưa cần:

- đa kho
- đa ngôn ngữ
- flash sale phức tạp
- payment thực chiến nhiều cổng
- microservice

## 6. Thiết kế database đề xuất

### 6.1. Các bảng chính

- `users`
- `categories`
- `products`
- `product_images`
- `carts`
- `cart_items`
- `orders`
- `order_items`
- `payments`
- `addresses`
- `coupons`
- `coupon_usages`
- `reviews`

### 6.2. Một số field nên có

`products`

- `id`
- `name`
- `slug`
- `sku`
- `short_description`
- `description`
- `price`
- `sale_price`
- `stock`
- `status`
- `featured_image`
- `published_at`

`orders`

- `id`
- `user_id`
- `code`
- `status`
- `subtotal`
- `discount_amount`
- `shipping_fee`
- `grand_total`
- `payment_method`
- `payment_status`
- `customer_name`
- `customer_phone`
- `customer_email`
- `shipping_address`
- `notes`

### 6.3. Quy tắc migration

- dùng `foreignId()->constrained()->cascadeOnDelete()` khi phù hợp
- dùng `decimal(12, 2)` cho tiền
- dùng `string('slug')->unique()`
- index cho:
  - `slug`
  - `status`
  - `user_id`
  - `code`
  - `payment_status`
- tránh `enum` cứng quá sớm nếu bạn muốn linh hoạt; có thể dùng `string` + constants/enum PHP

### 6.4. Gợi ý dùng enum trong PHP thay vì enum DB

Ví dụ:

```php
enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Processing = 'processing';
    case Shipping = 'shipping';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
```

Lợi ích:

- type-safe hơn trong code
- dễ dùng với cast của Laravel
- dễ mở rộng

## 7. Cấu trúc thư mục đề xuất

```text
app/
  Actions/
  DTOs/
  Enums/
  Events/
  Exceptions/
  Http/
    Controllers/
    Requests/
  Listeners/
  Models/
  Policies/
  Repositories/
    Contracts/
    Eloquent/
  Services/
  Support/
    Payments/
    Cart/
    Money/
```

Giải thích:

- `DTOs`: đóng gói input cho service, tránh truyền raw array quá nhiều
- `Enums`: quản lý trạng thái như order/payment/status
- `Repositories/Contracts`: chứa interfaces
- `Repositories/Eloquent`: chứa implementation dùng Eloquent
- `Support/Payments`: các class Strategy cho payment
- `Actions`: có thể dùng sau này cho use case nhỏ, nhưng chưa bắt buộc ở phase đầu

## 8. Kế hoạch triển khai từng bước

## Bước 0. Chốt nền tảng trước khi code nghiệp vụ

Mục tiêu:

- thống nhất conventions
- chuẩn hóa môi trường local
- tránh sửa đi sửa lại nền móng

Việc cần làm:

1. Kiểm tra `.env`, kết nối MySQL, timezone, locale.
2. Chạy thử `php artisan test`.
3. Cấu hình `pint`.
4. Quy ước namespace cho `Services`, `Repositories`, `Enums`.
5. Chốt naming:
   - bảng số nhiều
   - model số ít
   - service theo domain
   - repository interface hậu tố `Interface` hoặc đặt trong `Contracts`

Output:

- project boot local ổn
- coding standard rõ ràng
- tài liệu định hướng thống nhất

## Bước 1. Thiết kế schema và model cho Catalog

Mục tiêu:

- dựng domain sản phẩm trước
- có dữ liệu để phát triển UI, cart và order

Việc cần làm:

1. Tạo migration cho:
   - `categories`
   - `products`
   - `product_images`
2. Tạo model:
   - `Category`
   - `Product`
   - `ProductImage`
3. Khai báo quan hệ:
   - `Category hasMany Product`
   - `Product belongsTo Category`
   - `Product hasMany ProductImage`
4. Tạo factory + seeder dữ liệu mẫu.

Method nên có trong `Product`:

```php
public function isInStock(): bool
{
    return $this->stock > 0 && $this->status === ProductStatus::Active;
}

public function getDisplayPrice(): float
{
    return $this->sale_price ?? $this->price;
}
```

Lý do:

- behavior nhỏ, sát model, không cần kéo sang service

## Bước 2. Xây Catalog theo MVC chuẩn

Mục tiêu:

- hoàn thiện luồng xem danh sách và chi tiết sản phẩm

Thành phần:

- `ProductController`
- `CategoryController`
- `ProductService`
- `ProductRepositoryInterface`
- `EloquentProductRepository`
- `ListProductsRequest` nếu có filter phức tạp

Method quan trọng trong repository:

```php
public function paginatePublished(array $filters, int $perPage = 12): LengthAwarePaginator;
```

Repository chịu trách nhiệm:

- filter theo category
- filter theo khoảng giá
- search theo tên
- sort theo giá hoặc mới nhất

Method quan trọng trong service:

```php
public function getCatalogPageData(array $filters): LengthAwarePaginator;

public function getProductDetail(string $slug): Product;
```

Service chịu trách nhiệm:

- normalize filters
- phối hợp repository
- đảm bảo chỉ lấy sản phẩm đang active/published

Controller chỉ nên làm:

```php
public function index(ListProductsRequest $request): View
{
    $products = $this->productService->getCatalogPageData($request->validated());

    return view('products.index', compact('products'));
}
```

## Bước 3. Tạo Admin CRUD cho sản phẩm

Mục tiêu:

- vừa có giao diện quản trị
- vừa luyện validation, file upload, authorization

Thành phần:

- `Admin\ProductController`
- `StoreProductRequest`
- `UpdateProductRequest`
- `ProductPolicy`

Method nên có trong service:

```php
public function create(ProductData $data): Product;

public function update(Product $product, ProductData $data): Product;

public function delete(Product $product): void;
```

Lý do dùng DTO `ProductData`:

- service không lệ thuộc trực tiếp vào HTTP layer
- dễ test hơn
- tránh truyền array không có cấu trúc

## Bước 4. Xây Cart

Quyết định thiết kế nên chốt sớm:

- guest cart theo session
- user cart theo database

Để học sâu hơn, nên chọn:

- guest cart trong session ở phase đầu
- khi user đăng nhập thì merge session cart vào database cart

`CartService` nên có:

```php
public function add(int $productId, int $quantity = 1): void;

public function update(int $productId, int $quantity): void;

public function remove(int $productId): void;

public function clear(): void;

public function getSummary(): CartSummaryData;
```

Kỹ thuật nên áp dụng:

- validate stock trước khi add
- dùng class riêng tính toán tiền như `CartCalculator`
- không để controller tự cộng tổng tiền

## Bước 5. Xây Checkout và Order

Đây là phần quan trọng nhất của backend.

`CheckoutService` có thể là orchestrator:

```php
public function placeOrder(CheckoutData $data): Order;
```

Bên trong `placeOrder()` nên:

1. Lấy cart hiện tại
2. Validate cart không rỗng
3. Validate tồn kho
4. Tính subtotal
5. Áp coupon nếu có
6. Tính shipping fee
7. Tạo order
8. Tạo order items
9. Tạo payment record ban đầu
10. Clear cart
11. Dispatch event `OrderPlaced`

Các điểm bắt buộc:

- dùng `DB::transaction()`
- không tin dữ liệu giá từ client
- snapshot thông tin sản phẩm vào `order_items`

Ví dụ:

```php
public function placeOrder(CheckoutData $data): Order
{
    return DB::transaction(function () use ($data) {
        $cart = $this->cartService->getCurrentCart();

        $summary = $this->cartCalculator->calculate($cart);

        $order = $this->orderRepository->createFromCheckout($data, $summary);

        $this->orderRepository->attachItems($order, $cart->items);

        event(new OrderPlaced($order));

        $this->cartService->clear();

        return $order;
    });
}
```

## Bước 6. Áp dụng Strategy Pattern cho Payment

Thiết kế đề xuất:

- `PaymentGatewayInterface`
- `PaymentGatewayManager`
- các gateway implementation

`PaymentGatewayManager` có thể có method:

```php
public function driver(string $method): PaymentGatewayInterface;
```

Lợi ích:

- `CheckoutService` không biết chi tiết từng gateway
- thêm cổng mới không phá code cũ

## Bước 7. Event, Listener và Queue

Sau khi có `OrderPlaced`, tách tiếp:

- `SendOrderConfirmationEmail`
- `UpdateInventoryAfterOrderPlaced`
- `NotifyAdminAboutNewOrder`

Những listener tốn thời gian nên implement `ShouldQueue`.

Mục tiêu học tập ở đây:

- hiểu async workflow trong Laravel
- biết tách side effects khỏi core transaction

## Bước 8. Auth, Policy, Authorization

Nên thêm:

- login/register
- admin role
- middleware bảo vệ route admin
- policy cho order/product

Ví dụ rule:

- user chỉ xem order của họ
- admin mới đổi trạng thái đơn
- admin mới CRUD sản phẩm

## Bước 9. Testing bài bản

### 9.1. Unit test

Test vào:

- `CartCalculator`
- `OrderService`
- `CheckoutService`
- `PaymentGatewayManager`

Mục tiêu:

- test business rule
- mock repository/gateway khi cần

### 9.2. Feature test

Test luồng:

- guest xem catalog
- admin tạo sản phẩm
- user thêm vào giỏ
- user checkout thành công
- user không xem được order của người khác

### 9.3. Điều quan trọng khi test project này

- luôn dùng factory
- viết seed tối thiểu
- test hành vi, không test chi tiết implementation quá mức

## 10. AWS roadmap ở góc nhìn kiến trúc

## 10.1. Mục tiêu deploy đầu tiên

Không cần lao ngay vào kiến trúc quá lớn. Phiên bản production đầu tiên nên đủ ổn định:

- app chạy trên EC2 hoặc Elastic Beanstalk
- DB trên RDS MySQL
- ảnh trên S3
- mail qua SES
- CDN qua CloudFront nếu có nhiều ảnh

## 10.2. Kiến trúc đề xuất theo mức độ trưởng thành

Giai đoạn đầu:

- 1 app server
- 1 RDS MySQL
- 1 S3 bucket

Giai đoạn nâng cấp:

- ALB + nhiều EC2
- Redis cho cache/queue
- CloudFront
- CloudWatch alarms

## 10.3. Những thứ nên làm ngay từ local để đỡ đau sau này

- không lưu ảnh kiểu hard-code local path
- dùng Laravel Storage abstraction từ đầu
- tách config theo env
- không commit secrets
- không phụ thuộc session/file storage theo cách khó scale

## 10.4. Những biến môi trường dự kiến

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

## 10.5. CI/CD tối thiểu nên có

- chạy `composer install --no-interaction --prefer-dist`
- chạy test
- chạy `./vendor/bin/pint --test`
- build assets
- deploy
- sau deploy chạy:
  - `php artisan migrate --force`
  - `php artisan config:cache`
  - `php artisan route:cache`
  - `php artisan view:cache`

## 11. Tiêu chuẩn code cho project

- Controller mỏng
- Tên method mô tả đúng use case
- Hạn chế truyền `array` tự do qua nhiều tầng
- Ưu tiên DTO hoặc value object cho input quan trọng
- Không để query Eloquent rải rác nhiều nơi
- Không nhồi business logic vào Blade
- Dùng transaction cho các flow ghi nhiều bảng
- Dùng queue cho tác vụ chậm

## 12. Trình tự triển khai tối ưu cho bạn

Nếu mục tiêu là vừa học vừa làm chuyên nghiệp, mình khuyên thứ tự này:

1. Catalog schema + model + seeder
2. Catalog frontend + admin CRUD
3. Product service + repository chuẩn
4. Cart
5. Checkout + order + transaction
6. Payment strategy
7. Auth + policy
8. Event + listener + queue
9. Feature test + unit test
10. AWS storage + deploy + CI/CD

## 13. Kết luận

Bộ tài liệu cũ của bạn là đúng hướng, nhưng để "xịn" và hữu ích hơn cho việc nâng level thì cần:

- bớt trùng lặp giữa các file
- bám sát repo hiện tại
- tăng chiều sâu kỹ thuật
- nêu rõ output của từng bước
- giải thích rõ khi nào dùng pattern nào
- bổ sung tư duy production/AWS ngay từ đầu

Từ thời điểm này, `GUIDELINE.md` nên được xem là tài liệu kiến trúc trung tâm của project.
