# Roadmap triển khai dự án Kem's Flower

## Mục tiêu của roadmap

Roadmap này tập trung vào thứ tự triển khai, milestone, đầu ra mong đợi và rủi ro chính. Đây là tài liệu để quản lý tiến độ ở level dự án, không thay thế cho `GUIDELINE.md`.

## Tổng quan phase

1. Foundation
2. Catalog
3. Cart và Checkout
4. Admin, Auth, Authorization
5. Quality, Queue, AWS

## Phase 1. Foundation

### Mục tiêu

- Chốt conventions
- Dựng schema nền tảng
- Tạo bộ khung domain đầu tiên

### Việc cần hoàn thành

- Kiểm tra local setup, `.env`, MySQL
- Chốt naming conventions
- Tạo thư mục:
  - `app/Services`
  - `app/Repositories/Contracts`
  - `app/Repositories/Eloquent`
  - `app/DTOs`
  - `app/Enums`
- Tạo migrations cho:
  - `categories`
  - `products`
  - `product_images`
- Tạo models và relationships cơ bản
- Tạo factories và seeders dữ liệu mẫu

### Đầu ra

- Có dữ liệu demo để phát triển
- Có thể seed local và xem catalog giả lập
- Kiến trúc thư mục được chốt

### Rủi ro cần tránh

- Vào code controller quá sớm khi schema chưa rõ
- Tách lớp quá nhiều khi chưa có use case thực tế

## Phase 2. Catalog

### Mục tiêu

- Hoàn thiện module sản phẩm và danh mục
- Có frontend public và admin CRUD cơ bản

### Việc cần hoàn thành

- Tạo `ProductRepositoryInterface`
- Tạo `EloquentProductRepository`
- Tạo `ProductService`
- Tạo:
  - `ProductController`
  - `CategoryController`
  - `Admin\ProductController`
- Tạo `StoreProductRequest`, `UpdateProductRequest`
- Làm các màn:
  - trang chủ
  - danh sách sản phẩm
  - chi tiết sản phẩm
  - admin CRUD sản phẩm
- Làm upload ảnh theo `Storage`

### Đầu ra

- User xem được sản phẩm
- Admin CRUD được sản phẩm
- Query filter/search không nằm rải rác trong controller

### Kỹ thuật trọng tâm

- MVC đúng nghĩa
- Dependency Injection
- Form Request
- Service + Repository
- Policy cho admin

## Phase 3. Cart và Checkout

### Mục tiêu

- Tạo flow mua hàng hoàn chỉnh
- Chốt nghiệp vụ cốt lõi của ứng dụng

### Việc cần hoàn thành

- Thiết kế `carts`, `cart_items`, `orders`, `order_items`, `payments`
- Tạo:
  - `CartService`
  - `CartCalculator`
  - `OrderService`
  - `CheckoutService`
  - `CheckoutData`
- Xây màn:
  - giỏ hàng
  - checkout
  - xác nhận đơn hàng
- Thêm coupon nếu muốn
- Bọc `placeOrder()` trong transaction

### Đầu ra

- User có thể thêm vào giỏ và đặt hàng
- Đơn hàng được lưu đúng cấu trúc
- Tổng tiền được tính ở backend

### Kỹ thuật trọng tâm

- transaction
- DTO
- service orchestration
- domain validations

## Phase 4. Payment, Auth, Authorization, Admin Order

### Mục tiêu

- Tăng độ trưởng thành của nghiệp vụ
- Hoàn thiện phân quyền và quản trị đơn hàng

### Việc cần hoàn thành

- Tạo `PaymentGatewayInterface`
- Tạo:
  - `CashOnDeliveryGateway`
  - `StripePaymentGateway` giả lập
  - `PaymentGatewayManager`
- Tạo auth flow
- Tạo roles cơ bản hoặc cờ `is_admin`
- Tạo policies:
  - `ProductPolicy`
  - `OrderPolicy`
- Tạo admin order management
- Tạo customer order history

### Đầu ra

- Checkout chọn được payment method
- Admin quản lý được đơn hàng
- User chỉ xem được tài nguyên của họ

### Kỹ thuật trọng tâm

- Strategy Pattern
- Authorization
- Policy
- Middleware

## Phase 5. Quality và AWS-ready

### Mục tiêu

- Nâng chất lượng dự án
- Chuẩn bị production deployment

### Việc cần hoàn thành

- Viết unit test cho:
  - `CartCalculator`
  - `ProductService`
  - `CheckoutService`
  - `PaymentGatewayManager`
- Viết feature test cho:
  - browse catalog
  - admin CRUD product
  - checkout flow
  - order authorization
- Tạo event/listener:
  - `OrderPlaced`
  - `SendOrderConfirmationEmail`
  - `UpdateInventoryAfterOrderPlaced`
- Cấu hình queue
- Cấu hình `Storage` sang S3
- Chuẩn bị deploy:
  - EC2 hoặc Elastic Beanstalk
  - RDS
  - S3
  - SES
- Thiết lập GitHub Actions

### Đầu ra

- Project có test cốt lõi
- Ảnh có thể chuyển sang S3
- Sẵn sàng deploy bản đầu tiên lên AWS

### Kỹ thuật trọng tâm

- Event/Listener
- Queue
- Storage abstraction
- CI/CD
- production hardening

## Milestone đề xuất theo 8 tuần

### Tuần 1

- Chốt conventions
- Thiết kế schema catalog
- Tạo models, migrations, seeders

### Tuần 2

- Hoàn thiện catalog public
- Làm filter/search/sort
- Tạo `ProductService` và repository

### Tuần 3

- Làm admin CRUD sản phẩm
- Thêm validation, upload ảnh, policy

### Tuần 4

- Xây cart
- Tạo `CartService`, `CartCalculator`

### Tuần 5

- Xây checkout
- Tạo order, order items, payment record
- Dùng transaction

### Tuần 6

- Thêm payment strategy
- Làm customer order history
- Làm admin order management

### Tuần 7

- Thêm event/listener/queue
- Viết unit test và feature test chính

### Tuần 8

- Cấu hình S3
- Chuẩn bị AWS deploy
- Thiết lập GitHub Actions
- Deploy bản đầu tiên

## Định nghĩa hoàn thành dự án version 1

Project được xem là hoàn thành version 1 khi:

- Có catalog public hoàn chỉnh
- Có admin CRUD sản phẩm và đơn hàng
- Có giỏ hàng và checkout hoạt động
- Có ít nhất 1 payment strategy
- Có auth và policy cơ bản
- Có test cho các flow cốt lõi
- Có thể deploy lên AWS với ảnh lưu trên S3

## Gợi ý ưu tiên nếu thời gian ít

Nếu cần tối ưu công sức mà vẫn học được nhiều:

1. Catalog
2. Admin CRUD product
3. Cart
4. Checkout + order transaction
5. Policy
6. Test
7. AWS S3 + deploy

Queue, email, review, coupon có thể làm sau nếu lịch bị căng.
