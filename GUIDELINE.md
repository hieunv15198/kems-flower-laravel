# Hướng dẫn hoàn thiện dự án Kem's Flower

## Mục tiêu
Xây dựng website bán hoa `Kem's Flower` bằng Laravel và mô hình MVC, sử dụng MySQL làm database. Hướng dẫn này tập trung vào:
- Thiết kế hệ thống chuẩn
- Áp dụng Dependency Injection, Service/Repository Pattern, Strategy Pattern
- Tách bạch trách nhiệm (Separation of Concerns)
- Chuẩn bị cho triển khai AWS


## 1. Chuẩn bị và xác định phạm vi

### 1.1. Khung chức năng chính
- Trang chủ hiển thị hoa nổi bật, danh mục, không gian bài viết
- Trang danh mục sản phẩm và trang chi tiết sản phẩm
- Giỏ hàng và thanh toán
- Quản lý đơn hàng và lịch sử mua hàng
- Quản trị sản phẩm, đơn hàng, danh mục
- Đăng ký/đăng nhập, tài khoản người dùng, yêu thích

### 1.2. Kiến trúc tổng quan
- Model: lưu trữ logic dữ liệu và mối quan hệ
- View: Blade templates để hiển thị giao diện
- Controller: điều phối request, gọi service và trả về response
- Service Layer: xử lý business logic
- Repository Layer: cất logic truy vấn dữ liệu

### 1.3. Nguyên tắc chuyên nghiệp
- SOLID: nhất quán với trách nhiệm đơn, mở rộng dễ dàng
- DRY: tránh lặp code
- KISS: giữ kiến trúc đơn giản và vệ sinh
- TDD/Testing: viết test cho logic cốt lõi


## 2. Thiết kế cơ sở dữ liệu MySQL

### 2.1. Các bảng dữ liệu chính
- `users`
- `products`
- `categories`
- `product_category` (nếu cần nhiều danh mục cho sản phẩm)
- `orders`
- `order_items`
- `carts` / `cart_items`
- `reviews`
- `payments`
- `addresses`
- `coupons`

### 2.2. Mục tiêu migration
- Dùng `foreignId` + `constrained()` để đảm bảo ràng buộc khóa ngoại
- Dùng `timestamps()` để lưu ngày tạo/sửa
- Dùng `decimal(10, 2)` cho giá cả sản phẩm
- Dùng `enum` hoặc string cho trạng thái đơn hàng
- Index những trường tìm kiếm thường xuyên như `slug`, `user_id`, `category_id`

### 2.3. Seeder và Factory
- Sinh dữ liệu mẫu với `Factory` kết hợp `faker`
- Tạo dữ liệu demo cho sản phẩm, danh mục, người dùng, đơn hàng
- Dùng `DatabaseSeeder` để khởi tạo nhanh khi setup local


## 3. Tổ chức code Laravel theo MVC và service

### 3.1. Routes
- `routes/web.php`: routes cho website
- `routes/api.php`: nếu cần API cho SPA hoặc mobile
- Dùng resource controller khi phù hợp:
  - `ProductController`
  - `CategoryController`
  - `CartController`
  - `CheckoutController`
  - `OrderController`
  - `Admin\ProductController`

### 3.2. Controllers chỉ điều phối
- Controller nhận request, gọi request validation và service
- Không đặt business logic phức tạp trong controller
- Ví dụ phương thức:
```php
public function index()
{
    $products = $this->productService->getActiveProducts();
    return view('products.index', compact('products'));
}
```

### 3.3. Request Validation
- Tạo class request riêng với `php artisan make:request`
- Viết rules rõ ràng như:
  - `name` => `required|string|max:255`
  - `price` => `required|numeric|min:0`
  - `image` => `nullable|image|max:2048`
- Dùng `Form Request` để tách validation khỏi controller

### 3.4. Models và Relationship
- `Product`:
  - `belongsToMany(Category::class)`
  - `hasMany(Review::class)`
- `Category`:
  - `belongsToMany(Product::class)`
- `Order`:
  - `belongsTo(User::class)`
  - `hasMany(OrderItem::class)`
- `User`:
  - `hasMany(Order::class)`
- Khai báo `$fillable` hoặc `$guarded` rõ ràng

### 3.5. Service Layer
- Tạo thư mục `app/Services`
- Mỗi dịch vụ chịu trách nhiệm một vùng business logic:
  - `ProductService`
  - `CartService`
  - `OrderService`
  - `CheckoutService`
- Service dùng repository để truy vấn dữ liệu và xử lý nghiệp vụ

### 3.6. Repository Layer
- Tạo thư mục `app/Repositories`
- Mỗi repository xử lý truy vấn Eloquent/DB:
  - `ProductRepository`
  - `CategoryRepository`
  - `OrderRepository`
- Lợi ích:
  - Tách biệt query logic với business logic
  - Dễ mock khi test

### 3.7. Dependency Injection
- Inject service/repository vào controller qua constructor
- Laravel tự resolve dependencies từ container
- Ví dụ:
```php
public function __construct(ProductService $productService)
{
    $this->productService = $productService;
}
```
- Trong `AppServiceProvider`, bind interface vào implementation nếu cần


## 4. Áp dụng các design pattern chuyên nghiệp

### 4.1. Repository Pattern
- Interface:
  - `ProductRepositoryInterface`
- Implementation:
  - `EloquentProductRepository`
- Controller/service chỉ thao tác qua interface
- Lợi ích:
  - Dễ thay đổi data source
  - Dễ viết unit test

### 4.2. Service Pattern
- Dùng service cho business logic như tính tổng đơn, áp mã giảm giá, tính phí vận chuyển
- `OrderService` có thể chứa:
  - `createOrder()`
  - `calculateTotal()`
  - `applyCoupon()`
  - `processPayment()`

### 4.3. Strategy Pattern cho thanh toán
- Tạo interface `PaymentGatewayInterface`
- Có các class cụ thể:
  - `StripePaymentGateway`
  - `PaypalPaymentGateway`
  - `CashOnDeliveryGateway`
- Tại runtime, chọn gateway phù hợp
- Bind interface vào implementation trong `AppServiceProvider`

Ví dụ interface:
```php
interface PaymentGatewayInterface
{
    public function charge(array $data): PaymentResult;
}
```

### 4.4. Dependency Inversion + Interface
- Controller/service chỉ phụ thuộc vào abstraction, không phụ thuộc vào class cụ thể
- Dễ mở rộng và test

### 4.5. Event / Listener / Queue
- Tạo event `OrderPlaced`
- Tạo listener `SendOrderConfirmationEmail`
- Tạo listener `UpdateInventory`
- Dùng queue để xử lý gửi mail, webhook, thông báo
- Lợi ích:
  - Tăng hiệu năng
  - Giảm coupling

### 4.6. Policy và Authorization
- Tạo policy cho `Product`, `Order`
- Xác định ai được thêm/sửa/xóa sản phẩm, quản lý order
- Dùng `authorize()` trong controller và `@can` trong Blade


## 5. Giao diện và trải nghiệm người dùng

### 5.1. Blade templates
- Layout chính: `resources/views/layouts/app.blade.php`
- Sử dụng component và slot để tái sử dụng
- Tách phần header, footer, sidebar

### 5.2. Tối ưu UX
- Danh sách sản phẩm rõ ràng, bộ lọc theo giá, danh mục, dịp
- Trang chi tiết sản phẩm hiển thị ảnh, thông tin, lựa chọn số lượng
- Giỏ hàng cập nhật realtime
- Form thanh toán đơn giản, rõ ràng

### 5.3. Frontend
- Dùng `resources/js/app.js` và `resources/css/app.css`
- Nếu cần, dùng Vue hoặc React cho trải nghiệm SPA
- Có thể tích hợp AJAX cho giỏ hàng, tìm kiếm, pagination


## 6. Testing và chất lượng mã

### 6.1. Unit tests
- Kiểm tra mỗi service/repository riêng biệt
- Mock dependency bằng mock object
- Ví dụ:
  - `ProductServiceTest`
  - `OrderServiceTest`

### 6.2. Feature tests
- Test flow người dùng thực tế:
  - `GuestCanBrowseProductsTest`
  - `CustomerCanCheckoutTest`

### 6.3. Test dữ liệu
- Dùng `RefreshDatabase`
- Dùng factory để tạo dữ liệu test

### 6.4. Coding standard
- Dùng PSR-12
- Dùng naming rõ ràng cho class, method, biến
- Viết PHPDoc nếu cần


## 7. Triển khai AWS

### 7.1. Kiến trúc AWS đề xuất
- EC2 hoặc Elastic Beanstalk cho ứng dụng Laravel
- RDS MySQL cho database
- S3 để lưu trữ ảnh, tài liệu
- CloudFront làm CDN
- Route 53 + ACM cho domain và SSL
- SES để gửi email
- CodeDeploy/GitHub Actions hoặc CodePipeline cho CI/CD

### 7.2. Cấu hình Laravel cho AWS
- `config/filesystems.php`: thêm disk `s3`
- `.env`:
  - `AWS_ACCESS_KEY_ID`
  - `AWS_SECRET_ACCESS_KEY`
  - `AWS_DEFAULT_REGION`
  - `AWS_BUCKET`
- Dùng `Storage::disk('s3')->put('...', $content)`
- Đảm bảo `APP_URL` trỏ tới domain thực tế

### 7.3. CI/CD
- Dùng GitHub Actions để:
  - build asset
  - chạy test
  - deploy lên EC2/Beanstalk
- Hoặc dùng AWS CodePipeline:
  - source -> build -> deploy
- Commands cần dùng:
  - `php artisan migrate --force`
  - `php artisan config:cache`
  - `php artisan route:cache`

### 7.4. Bảo mật và vận hành
- Dùng IAM roles thay vì key cứng trên máy chủ
- Dùng Secrets Manager/Parameter Store để bảo mật
- Backup RDS định kỳ
- Dùng CloudWatch để giám sát logs
- Tắt debug mode trên production


## 8. Roadmap chi tiết từng tuần

### Tuần 1: Cơ sở hạ tầng và CRUD sản phẩm
- Thiết kế database và migration
- Tạo model, factory, seeder
- Xây sản phẩm, danh mục, trang chủ, trang danh sách
- Tạo chức năng CRUD sản phẩm

### Tuần 2: Giỏ hàng và thanh toán
- Xây cart và checkout cơ bản
- Tạo order model và order item
- Tạo `OrderService`, `CartService`
- Tích hợp payment strategy giả lập `Cash` / `Stripe`

### Tuần 3: Quản trị và UX
- Xây admin panel cơ bản để quản lý sản phẩm, đơn hàng
- Hoàn thiện filter, search, pagination
- Cải thiện giao diện và component Blade
- Thêm chức năng yêu thích, review

### Tuần 4: Nâng cao và AWS
- Thêm event/listener và queue
- Viết policy và authorization
- Viết test cho flow chính
- Deploy lên AWS, cấu hình S3 và CI/CD


## 9. Ví dụ cụ thể các method quan trọng

### 9.1. `OrderService`
```php
public function createOrder(array $data): Order
{
    $order = $this->orderRepository->create([...]);
    $this->attachItems($order, $data['items']);
    $this->applyCoupon($order, $data['coupon_code'] ?? null);
    return $order;
}

public function calculateTotal(array $items): float
{
    return array_reduce($items, fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);
}
```

### 9.2. `PaymentGatewayInterface`
```php
interface PaymentGatewayInterface
{
    public function charge(array $payload): PaymentResult;
}
```

### 9.3. Controller với DI
```php
class ProductController extends Controller
{
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->getActiveProducts();
        return view('products.index', compact('products'));
    }
}
```

### 9.4. Bind interface trong `AppServiceProvider`
```php
public function register()
{
    $this->app->bind(\\App\\Repositories\\ProductRepositoryInterface::class,
        \\App\\Repositories\\EloquentProductRepository::class);

    $this->app->bind(\\App\\Payment\\PaymentGatewayInterface::class,
        \\App\\Payment\\StripePaymentGateway::class);
}
```


## 10. Kết luận

Đây là tài liệu hướng dẫn xây dựng dự án `Kem's Flower` theo cách chuyên nghiệp, giúp bạn củng cố kiến thức Laravel, patterns, dependency injection và deploy AWS. Bắt đầu bằng:
1. Thiết kế database + migration
2. Tổ chức model/controller/service
3. Hoàn thiện chức năng chính
4. Mở rộng với patterns, test, deploy

> Nếu cần, tôi có thể mở rộng thêm phần cấu trúc thư mục chi tiết, nội dung các file mẫu, hoặc hướng dẫn deploy Laravel lên AWS từng bước.
