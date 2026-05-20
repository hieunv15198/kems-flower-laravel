# Checklist thực thi dự án Kem's Flower

Checklist này dùng để bám tiến độ hằng ngày. Mỗi mục chỉ nên tick khi thật sự đạt Definition of Done tương ứng.

## 1. Foundation

- [ ] Xác nhận project chạy local với MySQL thật, không dùng tạm SQLite nếu mục tiêu chính là MySQL.
- [ ] Kiểm tra `.env` đầy đủ: `APP_URL`, `DB_*`, `QUEUE_CONNECTION`, `MAIL_*`.
- [ ] Chạy được `php artisan test`.
- [ ] Chạy được `composer run dev`.
- [ ] Chốt cấu trúc thư mục cho `Services`, `Repositories`, `DTOs`, `Enums`.
- [ ] Chốt naming conventions cho model, migration, service, repository, request.
- [ ] Bổ sung quy ước code style và dùng `laravel/pint`.

Definition of Done:

- Local environment ổn định.
- Không còn mơ hồ về cách tổ chức source code.

## 2. Catalog schema

- [ ] Tạo migration `categories`.
- [ ] Tạo migration `products`.
- [ ] Tạo migration `product_images`.
- [ ] Thêm index cho các field quan trọng như `slug`, `status`, `category_id`.
- [ ] Tạo model `Category`.
- [ ] Tạo model `Product`.
- [ ] Tạo model `ProductImage`.
- [ ] Khai báo relationships đầy đủ.
- [ ] Tạo factories cho `Category`, `Product`, `ProductImage`.
- [ ] Tạo seeder dữ liệu mẫu.

Definition of Done:

- Chạy `php artisan migrate:fresh --seed` thành công.
- Có dữ liệu mẫu đủ để dựng giao diện catalog.

## 3. Catalog public

- [ ] Tạo `ProductRepositoryInterface`.
- [ ] Tạo `EloquentProductRepository`.
- [ ] Tạo `ProductService`.
- [ ] Tạo `ProductController`.
- [ ] Tạo `CategoryController` nếu cần route riêng.
- [ ] Tạo route danh sách sản phẩm.
- [ ] Tạo route chi tiết sản phẩm theo `slug`.
- [ ] Làm giao diện trang chủ.
- [ ] Làm giao diện trang danh sách sản phẩm.
- [ ] Làm giao diện trang chi tiết sản phẩm.
- [ ] Hỗ trợ filter theo category.
- [ ] Hỗ trợ search theo tên.
- [ ] Hỗ trợ sort cơ bản.

Definition of Done:

- User xem được catalog public.
- Query filter/search không nằm trong Blade hoặc controller.

## 4. Admin CRUD sản phẩm

- [ ] Tạo `Admin\ProductController`.
- [ ] Tạo `StoreProductRequest`.
- [ ] Tạo `UpdateProductRequest`.
- [ ] Tạo form create/update sản phẩm.
- [ ] Tích hợp upload ảnh qua `Storage`.
- [ ] Tạo `ProductPolicy`.
- [ ] Bảo vệ route admin bằng middleware/auth.
- [ ] Tạo trang list sản phẩm trong admin.
- [ ] Tạo chức năng xóa sản phẩm an toàn.

Definition of Done:

- Admin tạo, sửa, xóa sản phẩm được.
- Validation nằm trong Form Request, không nằm inline trong controller.

## 5. Cart

- [ ] Chốt chiến lược cart: session trước, merge user sau khi login.
- [ ] Tạo `CartService`.
- [ ] Tạo `CartCalculator`.
- [ ] Tạo route thêm vào giỏ.
- [ ] Tạo route cập nhật số lượng.
- [ ] Tạo route xóa item.
- [ ] Tạo giao diện giỏ hàng.
- [ ] Validate tồn kho trước khi add/update.
- [ ] Tính tổng tiền ở backend.

Definition of Done:

- User thêm, sửa, xóa giỏ hàng ổn định.
- Không có logic cộng tiền nằm trong view.

## 6. Checkout và Order

- [ ] Tạo migration `orders`.
- [ ] Tạo migration `order_items`.
- [ ] Tạo migration `payments`.
- [ ] Tạo model `Order`.
- [ ] Tạo model `OrderItem`.
- [ ] Tạo model `Payment`.
- [ ] Tạo `CheckoutData`.
- [ ] Tạo `OrderService`.
- [ ] Tạo `CheckoutService`.
- [ ] Tạo `CheckoutRequest`.
- [ ] Tạo giao diện checkout.
- [ ] Tạo flow đặt hàng trong transaction.
- [ ] Snapshot thông tin giá vào `order_items`.
- [ ] Clear cart sau khi tạo order thành công.

Definition of Done:

- Checkout tạo được đơn hàng hợp lệ.
- Dữ liệu tổng tiền và item được lưu đúng.

## 7. Payment strategy

- [ ] Tạo `PaymentGatewayInterface`.
- [ ] Tạo `CashOnDeliveryGateway`.
- [ ] Tạo `StripePaymentGateway` giả lập.
- [ ] Tạo `PaymentGatewayManager`.
- [ ] Map payment method sang gateway cụ thể.
- [ ] Tích hợp payment selection vào checkout.

Definition of Done:

- `CheckoutService` không chứa `if/else` lớn cho từng cổng thanh toán.

## 8. Auth và Authorization

- [ ] Thêm login/register.
- [ ] Thêm cơ chế phân biệt admin và customer.
- [ ] Tạo `OrderPolicy`.
- [ ] Chặn user xem order của người khác.
- [ ] Chặn non-admin truy cập admin routes.
- [ ] Tạo trang order history cho customer.
- [ ] Tạo trang quản lý đơn hàng cho admin.

Definition of Done:

- Quyền truy cập đúng theo vai trò.
- Không có route nhạy cảm bị mở công khai.

## 9. Event, Listener, Queue

- [ ] Tạo event `OrderPlaced`.
- [ ] Tạo listener gửi email xác nhận.
- [ ] Tạo listener cập nhật tồn kho.
- [ ] Đưa listener nặng vào queue.
- [ ] Kiểm tra queue worker chạy ổn local.

Definition of Done:

- Side effects sau đặt hàng không nhồi hết vào service chính.

## 10. Testing

- [ ] Viết unit test cho `ProductService`.
- [ ] Viết unit test cho `CartCalculator`.
- [ ] Viết unit test cho `CheckoutService`.
- [ ] Viết unit test cho `PaymentGatewayManager`.
- [ ] Viết feature test browse catalog.
- [ ] Viết feature test admin CRUD product.
- [ ] Viết feature test checkout flow.
- [ ] Viết feature test authorization cho order.
- [ ] Chạy `php artisan test` pass.

Definition of Done:

- Các flow cốt lõi có test bảo vệ.
- Không chỉ test happy path; có ít nhất một vài case invalid/unauthorized.

## 11. AWS-ready

- [ ] Chuẩn hóa toàn bộ upload qua `Storage`.
- [ ] Cấu hình disk `s3` trong `config/filesystems.php`.
- [ ] Thêm biến môi trường AWS vào `.env.example`.
- [ ] Chuẩn bị bucket S3 cho ảnh.
- [ ] Chốt phương án deploy: EC2 hay Elastic Beanstalk.
- [ ] Chốt database production dùng RDS MySQL.
- [ ] Cấu hình mail qua SES hoặc SMTP khác.
- [ ] Tạo pipeline GitHub Actions.
- [ ] Thêm bước chạy test trước deploy.
- [ ] Chuẩn bị lệnh cache production:
  - `php artisan config:cache`
  - `php artisan route:cache`
  - `php artisan view:cache`

Definition of Done:

- App không phụ thuộc lưu file local.
- Có thể mô tả rõ cách deploy production từ đầu đến cuối.

## 12. Checklist trước khi gọi là version 1 hoàn chỉnh

- [ ] Catalog public hoàn chỉnh.
- [ ] Admin CRUD sản phẩm hoạt động.
- [ ] Cart và checkout hoạt động.
- [ ] Tạo order thành công, dữ liệu đúng.
- [ ] Có ít nhất một payment strategy.
- [ ] Có auth và policy cơ bản.
- [ ] Có event/listener cho order flow.
- [ ] Có unit test và feature test cốt lõi.
- [ ] Có cấu hình AWS-ready cho storage và deploy.

## 13. Checklist review code trước khi merge

- [ ] Controller có mỏng không.
- [ ] Validation đã tách sang Form Request chưa.
- [ ] Business logic có nằm trong service chưa.
- [ ] Query phức tạp có nằm trong repository hoặc scope rõ ràng chưa.
- [ ] Có transaction cho flow ghi nhiều bảng chưa.
- [ ] Có xử lý lỗi và edge case chưa.
- [ ] Tên method/class có mô tả đúng nghiệp vụ không.
- [ ] Code có test bao phủ phần thay đổi không.
