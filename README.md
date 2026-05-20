# Kem's Flower

Website thương mại điện tử bán hoa xây dựng bằng Laravel, chạy trên mô hình MVC và dùng MySQL làm database.

## Mục tiêu dự án
- Xây dựng ứng dụng bán hoa chuyên nghiệp, dễ bảo trì, phù hợp để học và thực hành Laravel.
- Áp dụng architecture rõ ràng: MVC + Service Layer + Repository Pattern.
- Thực hành Dependency Injection, Strategy Pattern, Event/Listener, Policies, Queue.
- Chuẩn bị triển khai AWS: S3, RDS, EC2/Beanstalk, CI/CD.

## Công nghệ chính
- PHP 8.x
- Laravel
- MySQL
- Blade Templates
- Vite
- AWS (RDS, S3, EC2/Beanstalk, CloudFront, SES)

## Nội dung file quan trọng
- `README.md`: tài liệu triển khai dự án, cài đặt và cấu trúc.
- `GUIDELINE.md`: roadmap chi tiết, kiến trúc và patterns chuyên nghiệp.
- `app/Models`: model dữ liệu.
- `app/Http/Controllers`: controller xử lý request.
- `app/Services`: business logic (nên tạo thêm).
- `app/Repositories`: repository pattern (nên tạo thêm).
- `app/Payment`: interface và strategy thanh toán (nên tạo thêm).
- `database/migrations`: migration MySQL.
- `database/factories`: factory dữ liệu mẫu.
- `resources/views`: giao diện Blade.
- `routes/web.php`: route chính cho website.

## Tổ chức ứng dụng đề xuất
1. `app/Models`
  - `Product`, `Category`, `Order`, `OrderItem`, `User`, `Review`, `Coupon`, `Address`
2. `app/Repositories`
  - `ProductRepositoryInterface`, `EloquentProductRepository`
  - `OrderRepositoryInterface`, `EloquentOrderRepository`
3. `app/Services`
  - `ProductService`, `CartService`, `OrderService`, `CheckoutService`
4. `app/Payment`
  - `PaymentGatewayInterface`, `StripePaymentGateway`, `PaypalPaymentGateway`, `CashOnDeliveryGateway`
5. `app/Http/Requests`
  - `StoreProductRequest`, `UpdateProductRequest`, `CheckoutRequest`
6. `app/Events`
  - `OrderPlaced`
7. `app/Listeners`
  - `SendOrderConfirmationEmail`, `UpdateInventory`, `NotifyAdmin`

## Cài đặt và chạy dự án

### 1. Clone project
```bash
git clone <repo-url> kems-flower-laravel
cd kems-flower-laravel
```

### 2. Cài dependencies
```bash
composer install
npm install
```

### 3. Thiết lập môi trường
- Copy `.env.example` thành `.env`
- Cập nhật cấu hình MySQL, APP_URL, mail

Ví dụ:
```env
APP_NAME="Kem's Flower"
APP_ENV=local
APP_KEY=base64:YOUR_KEY
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kems_flower
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Tạo key ứng dụng
```bash
php artisan key:generate
```

### 5. Chạy migration và seed
```bash
php artisan migrate --seed
```

### 6. Build asset
```bash
npm run dev
```

### 7. Chạy server
```bash
php artisan serve
```

## Các bước phát triển chính

### 1. Thiết kế database
- Xác định các bảng chính: `products`, `categories`, `orders`, `order_items`, `users`, `cart_items`, `reviews`, `coupons`.
- Viết migration chuẩn, dùng `foreignId`, `constrained`, `timestamps`.
- Tạo factory và seeder để khởi tạo dữ liệu mẫu.

### 2. Tổ chức model và quan hệ
- `Product` kết nối với `Category` và `Review`.
- `Order` kết nối với `User` và `OrderItem`.
- `User` có nhiều `Order`.

### 3. Xây controller và routes
- Dùng resource controller cho CRUD cơ bản.
- Định nghĩa routes web rõ ràng, có middleware auth cho checkout và admin.

### 4. Xây service và repository
- Tách business logic ra khỏi controller.
- Repository xử lý query Eloquent.
- Service xử lý tính toán giá, tạo order, áp mã giảm giá.

### 5. Áp dụng pattern chuyên nghiệp
- Dependency Injection: inject service/repository vào controller.
- Strategy Pattern cho gateway thanh toán.
- Event/Listener cho xử lý bất đồng bộ khi đặt hàng.
- Policy cho phân quyền admin/người dùng.

### 6. Testing
- Viết unit test cho service, repository.
- Viết feature test cho luồng checkout và quản lý sản phẩm.
- Dùng `php artisan test`.

### 7. Triển khai AWS
- Thiết lập S3 để lưu ảnh sản phẩm.
- Dùng RDS MySQL cho database production.
- Triển khai ứng dụng lên EC2/Elastic Beanstalk.
- Dùng CloudFront nếu cần CDN.
- Dùng SES cho gửi email xác nhận.

## Roadmap ngắn hạn
1. Xây chức năng sản phẩm và danh mục
2. Xây giỏ hàng và thanh toán
3. Xây admin panel cơ bản
4. Hoàn thiện policy và event
5. Viết test và deploy AWS

## Lời khuyên kỹ thuật
- Ưu tiên viết code có thể test và dễ mở rộng.
- Dùng interface cho dependency chính.
- Không viết business logic phức tạp trong controller.
- Phân lớp rõ ràng giữa query, nghiệp vụ và hiển thị.

## Tham khảo thêm
- `GUIDELINE.md`: roadmap chi tiết bằng tiếng Việt và giải thích patterns.
- `routes/web.php` và `app/Http/Controllers` để xem cấu trúc hiện tại.
- `config/filesystems.php` để cấu hình AWS S3.

---

Project này là một nền tảng để bạn thực hành cả backend và kiến trúc phần mềm chuyên nghiệp trong Laravel. Nếu bạn muốn, tôi có thể tiếp tục hỗ trợ với mẫu code từng file và cấu trúc `app/Services`, `app/Repositories`, `app/Payment` cụ thể.