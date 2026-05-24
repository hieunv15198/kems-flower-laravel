# Kem's Flower
#
> Cập nhật hiện trạng: backend hiện chạy theo hướng `API-only`, không còn dùng `routes/web.php`.
> Frontend storefront/admin hiện là các static page trong `public/` và gọi dữ liệu qua API JSON.

Website bán hoa xây dựng bằng Laravel 13, PHP 8.3, MySQL và mô hình MVC. Project được định hướng như một case study backend thực chiến để củng cố nền tảng Laravel, clean architecture ở mức vừa phải, testing, queue, authorization và quy trình triển khai lên AWS.

## Mục tiêu học tập

- Xây dựng một ứng dụng thương mại điện tử quy mô nhỏ nhưng có kiến trúc rõ ràng.
- Rèn tư duy tách lớp: Controller -> Service -> Repository -> Model.
- Thực hành các kỹ thuật quan trọng trong Laravel:
  - Dependency Injection
  - Form Request Validation
  - Service Pattern
  - Repository Pattern
  - Strategy Pattern cho thanh toán
  - Event, Listener, Queue
  - Policy và Authorization
  - Feature Test, Unit Test
- Chuẩn bị kiến thức triển khai production trên AWS.

## Trạng thái hiện tại

Hiện tại repository đang ở trạng thái Laravel skeleton:

- Laravel `^13.8`
- PHP `^8.3`
- Route mặc định mới chỉ có trang `welcome`
- Chưa xây domain cho sản phẩm, giỏ hàng, đơn hàng
- Tài liệu định hướng đã có:
  - [GUIDELINE.md](GUIDELINE.md)
  - [ROADMAP.md](ROADMAP.md)
  - [CHECKLIST.md](CHECKLIST.md)

## Cấu trúc tài liệu

- [README.md](README.md): điểm vào của project, mô tả mục tiêu, stack, cách setup và bản đồ tài liệu.
- [ARCHITECTURE.md](ARCHITECTURE.md): chuẩn kiến trúc và coding standards nội bộ của dự án.
- [GUIDELINE.md](GUIDELINE.md): tài liệu kiến trúc và hướng dẫn thực hiện chi tiết theo từng bước.
- [ROADMAP.md](ROADMAP.md): lộ trình triển khai theo phase/milestone.
- [CHECKLIST.md](CHECKLIST.md): checklist execution và Definition of Done cho từng hạng mục.

## Stack kỹ thuật

- Backend: PHP 8.3, Laravel 13
- Database: MySQL
- View: Blade + Vite
- Testing: PHPUnit
- Code style: Laravel Pint, PSR-12
- Runtime services dự kiến:
  - Queue
  - Mail
  - Storage
  - Cache
- AWS dự kiến:
  - EC2 hoặc Elastic Beanstalk
  - RDS MySQL
  - S3
  - CloudFront
  - Route 53
  - ACM
  - SES
  - CloudWatch

## Quy ước kiến trúc dự kiến

Project sẽ đi theo hướng:

- `Controller` chỉ điều phối request/response.
- `Form Request` xử lý validation và authorization ở mức request.
- `Service` chứa business logic.
- `Repository` chứa query logic phức tạp hoặc cần mock khi test.
- `Model` quản lý quan hệ dữ liệu và một phần domain behavior đơn giản.
- `Event/Listener` xử lý tác vụ hậu kỳ như gửi mail, cập nhật tồn kho.

Lưu ý:

- Không cố gắng over-engineer từ ngày đầu.
- Chỉ tách interface/repository cho các domain thực sự có lợi ích rõ ràng như `Product`, `Order`, `Payment`.
- Ưu tiên code dễ đọc, dễ test, dễ mở rộng hơn là “pattern cho đủ bộ”.

## Cài đặt local

### 1. Cài dependencies

```bash
composer install
npm install
```

### 2. Thiết lập môi trường

```bash
copy .env.example .env
php artisan key:generate
```

Cập nhật `.env`:

```env
APP_NAME="Kem's Flower"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kems_flower
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Chạy migration

```bash
php artisan migrate
```

### 4. Chạy ứng dụng

```bash
composer run dev
```

Script `composer run dev` hiện đã cấu hình để chạy đồng thời:

- web server
- queue listener
- vite dev server

## Định hướng module chính

Các module nghiệp vụ dự kiến:

1. Catalog
   - Danh mục hoa
   - Sản phẩm
   - Tìm kiếm, filter, sorting
2. Cart
   - Giỏ hàng session hoặc database
   - Cập nhật số lượng
3. Checkout
   - Địa chỉ giao hàng
   - Phương thức thanh toán
   - Tạo đơn hàng
4. Order
   - Lịch sử mua hàng
   - Trạng thái đơn
5. Admin
   - Quản lý sản phẩm
   - Quản lý danh mục
   - Quản lý đơn hàng

## Gợi ý thứ tự triển khai

1. Chốt schema và domain model.
2. Xây Catalog trước, chưa đụng checkout.
3. Tách `ProductService` và `OrderService` từ sớm.
4. Làm Cart/Checkout sau khi CRUD sản phẩm ổn định.
5. Bổ sung auth, policy, event, queue.
6. Viết test trước khi chuyển sang AWS/deploy.

## Ghi chú chuyên nghiệp nên bổ sung dần

- Thêm `docs/architecture` nếu sau này muốn ghi lại decision records.
- Thêm CI chạy `php artisan test` và `./vendor/bin/pint --test`.
- Chuẩn hóa commit message theo Conventional Commits nếu bạn muốn rèn quy trình team.

## Tài liệu nên đọc tiếp

- [GUIDELINE.md](GUIDELINE.md): nếu muốn đi từng bước và hiểu vì sao dùng pattern nào.
- [ARCHITECTURE.md](ARCHITECTURE.md): nếu muốn bám chuẩn code, base classes, SOLID, DI, query optimization.
- [ROADMAP.md](ROADMAP.md): nếu muốn biết thứ tự triển khai theo tuần/phase.
- [CHECKLIST.md](CHECKLIST.md): nếu muốn bắt tay làm và tick tiến độ mỗi ngày.
