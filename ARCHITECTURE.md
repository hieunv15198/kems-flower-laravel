# Kiến trúc dự án Kem's Flower

## 1. Mục tiêu của tài liệu này

Tài liệu này là chuẩn kiến trúc để toàn bộ project được viết theo cùng một tư duy:

- code như một Laravel developer level cao
- giảm code trùng lặp bằng base class và shared abstractions
- tách rõ responsibility giữa controller, service, repository, resource, request
- giữ backend API-first để sau này dễ chuyển sang Vue, React, Next.js hoặc framework frontend khác
- tối ưu query, hiệu năng database và maintainability dài hạn

Tài liệu này không thay thế cho `GUIDELINE.md`, mà đóng vai trò là “luật kiến trúc” áp dụng xuyên suốt project.

## 2. Triết lý kiến trúc chính

Project được xây theo mô hình:

`Route -> FormRequest -> Controller -> Service -> Repository -> Model`

Trong đó:

- `Route`
  - chỉ định tuyến request
- `FormRequest`
  - validate dữ liệu đầu vào
  - có thể xử lý authorization ở level request
- `Controller`
  - mỏng
  - chỉ điều phối request/response
- `Service`
  - chứa business logic
  - orchestration nhiều bước nghiệp vụ
- `Repository`
  - chứa query logic
  - giảm lặp query giữa nhiều nơi
- `Model`
  - đại diện dữ liệu và relationship
  - chỉ nên chứa behavior nhỏ, sát domain

## 3. Chuẩn code bắt buộc

### 3.1. Viết code theo chuẩn OOP

Mọi class phải có responsibility rõ ràng:

- Controller không xử lý nghiệp vụ
- Service không render response
- Repository không xử lý HTTP concern
- Resource không query database

Mỗi class cần trả lời được:

- nó chịu trách nhiệm cái gì
- nó phụ thuộc vào cái gì
- nó được tái sử dụng ở đâu

### 3.2. Tuân thủ SOLID

#### S - Single Responsibility Principle

Mỗi class chỉ nên có một lý do để thay đổi.

Ví dụ:

- `ProductController` chỉ lo điều phối flow sản phẩm
- `ProductService` chỉ lo nghiệp vụ sản phẩm
- `ProductRepository` chỉ lo query sản phẩm

#### O - Open/Closed Principle

Code nên mở cho việc mở rộng, đóng cho việc sửa trực tiếp logic cũ.

Ví dụ:

- thêm payment gateway mới bằng class mới, không sửa `CheckoutService` bằng chuỗi `if/else` dài

#### L - Liskov Substitution Principle

Các implementation của interface phải thay thế được cho nhau mà không phá hành vi hệ thống.

Ví dụ:

- `EloquentProductRepository` và sau này `CachedProductRepository` phải đều tôn trọng contract của `ProductRepositoryInterface`

#### I - Interface Segregation Principle

Không nên tạo interface quá to, ép class phải implement những method nó không cần.

Ví dụ:

- thay vì một `CrudRepositoryInterface` khổng lồ cho mọi entity, hãy tách contract đúng domain

#### D - Dependency Inversion Principle

High-level modules không phụ thuộc trực tiếp vào concrete class.

Ví dụ:

- `ProductService` phụ thuộc vào `ProductRepositoryInterface`
- không phụ thuộc trực tiếp vào `EloquentProductRepository`

## 4. Base classes cần có trong dự án

Đây là nhóm file nên có để giảm lặp code và đưa project về cùng một framework nội bộ.

## 4.1. BaseRepository

### Vai trò

- gom các thao tác CRUD nền tảng
- tránh lặp các method cơ bản giữa nhiều repository
- tạo chỗ chung cho query helper nếu phù hợp

### Vị trí đề xuất

`app/Repositories/BaseRepository.php`

### Thiết kế đề xuất

```php
<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    public function __construct(
        protected Model $model
    ) {
    }

    public function findOrFail(int $id): Model
    {
        return $this->model->newQuery()->findOrFail($id);
    }

    public function create(array $attributes): Model
    {
        return $this->model->newQuery()->create($attributes);
    }

    public function update(Model $model, array $attributes): Model
    {
        $model->update($attributes);

        return $model->refresh();
    }

    public function delete(Model $model): void
    {
        $model->delete();
    }
}
```

### Lưu ý chuyên nghiệp

- không biến `BaseRepository` thành “god class”
- chỉ đưa vào đây những hành vi CRUD thật sự dùng chung
- query đặc thù domain vẫn phải để ở repository con

## 4.2. BaseController

### Vai trò

- gom các helper response dùng chung
- đặc biệt hữu ích cho API controller

### Vị trí đề xuất

`app/Http/Controllers/BaseController.php`

### Thiết kế đề xuất

```php
<?php

namespace App\Http\Controllers;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

abstract class BaseController extends Controller
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        return ApiResponse::success($data, $message, $status, $meta);
    }

    protected function error(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null
    ): JsonResponse {
        return ApiResponse::error($message, $status, $errors);
    }
}
```

### Lợi ích

- response API đồng nhất
- giảm copy-paste `response()->json([...])`
- dễ chuẩn hóa format response cho cả dự án

## 4.3. ApiResponse

### Vai trò

- chuẩn hóa toàn bộ JSON response của hệ thống
- tạo một response contract nhất quán cho web shell, mobile app, frontend framework sau này

### Vị trí đề xuất

`app/Support/ApiResponse.php`

### Thiết kế đề xuất

```php
<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    public static function error(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
```

### Chuẩn response nên theo

```json
{
  "success": true,
  "message": "Tạo sản phẩm thành công.",
  "data": {},
  "meta": {}
}
```

## 4.4. ExceptionHandler

### Vai trò

- gom cách xử lý exception toàn cục
- chuẩn hóa lỗi validation, model not found, unauthorized, unexpected exception
- tránh để controller/service tự try-catch lung tung

### Laravel 13 note

Laravel mới có thể cấu hình exception trong `bootstrap/app.php`, nhưng vẫn nên có một lớp hoặc một strategy rõ để quản lý response lỗi.

### Vị trí đề xuất

Một trong hai cách:

1. `app/Exceptions/Handler.php` nếu bạn muốn theo style quen thuộc
2. hoặc cấu hình tập trung trong `bootstrap/app.php` nhưng dùng helper class riêng để format response

### Mục tiêu

- `ModelNotFoundException` -> trả `404`
- `ValidationException` -> trả `422`
- `AuthorizationException` -> trả `403`
- `Throwable` chưa xử lý -> trả `500`

### Gợi ý hướng triển khai

- web request:
  - redirect + flash message khi phù hợp
- api request:
  - trả JSON thống nhất theo `ApiResponse::error(...)`

## 5. Strategy Pattern, Dependency Injection, Service Container

## 5.1. Dependency Injection

Mọi dependency quan trọng nên được inject qua constructor.

Ví dụ:

```php
class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {
    }
}
```

Không nên:

- tạo object bằng `new` trong service/controller một cách tùy tiện
- hard-code class cụ thể nếu có thể abstract ra interface

## 5.2. Service Container

Các interface phải được bind rõ ràng trong container:

Ví dụ:

```php
public function register(): void
{
    $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
}
```

Nếu sau này có caching layer:

```php
$this->app->bind(ProductRepositoryInterface::class, CachedProductRepository::class);
```

toàn bộ service/controller phía trên không cần đổi.

## 5.3. Strategy Pattern

Project này đặc biệt phù hợp để dùng Strategy Pattern cho:

- payment gateway
- shipping fee calculator
- coupon/discount rule

Ví dụ payment:

```php
interface PaymentGatewayInterface
{
    public function charge(Order $order, array $payload): PaymentResult;
}
```

Implementations:

- `CashOnDeliveryGateway`
- `StripePaymentGateway`
- `BankTransferGateway`

Controller hoặc service không nên chứa:

```php
if ($method === 'cod') { ... }
if ($method === 'stripe') { ... }
```

Thay vào đó dùng:

- `PaymentGatewayManager`
- hoặc `PaymentStrategyResolver`

## 6. Chuẩn repository và service trong project này

## 6.1. Repository chỉ chứa query logic

Repository nên chịu trách nhiệm:

- eager loading cần thiết
- filter
- sort
- pagination
- lookup theo điều kiện đặc thù

Repository không nên:

- validate request
- xử lý upload file
- phát event
- xử lý transaction phức tạp

## 6.2. Service chứa business logic

Service nên chịu trách nhiệm:

- phối hợp nhiều repository/model
- dùng transaction
- xử lý business rule
- dispatch event
- tích hợp storage/mail/queue khi phù hợp

Ví dụ:

- `createProduct()`
- `updateProduct()`
- `placeOrder()`
- `applyCoupon()`

## 6.3. Service không nên phình thành god class

Khi service quá lớn, hãy tách:

- helper service
- action class
- calculator class
- strategy class

Ví dụ:

- `CartCalculator`
- `ShippingFeeCalculator`
- `ProductSlugGenerator`

## 7. Tối ưu query, database và hiệu năng

## 7.1. Không query trong vòng lặp

Sai:

```php
foreach ($products as $product) {
    echo $product->category->name;
}
```

nếu chưa eager load `category`.

Đúng:

```php
Product::query()->with('category')->get();
```

## 7.2. Luôn nghĩ đến N+1

Mỗi khi render list:

- sản phẩm + category
- order + items
- user + orders

hãy chủ động `with(...)`.

Ví dụ trong repository:

```php
return Product::query()
    ->with(['category', 'primaryImage'])
    ->latest()
    ->paginate(15);
```

## 7.3. Dùng pagination thay vì `get()` cho list admin/public

Không nên load toàn bộ dữ liệu nếu page có thể lớn.

Dùng:

- `paginate()`
- `simplePaginate()` nếu không cần total count
- `cursorPaginate()` nếu dataset rất lớn

## 7.4. Tạo index cho các field hay query

Ví dụ nên index:

- `slug`
- `sku`
- `status`
- `published_at`
- `category_id`
- `user_id`
- `payment_status`

## 7.5. Chỉ select cột cần thiết khi phù hợp

Nếu API list không cần full description:

```php
Product::query()
    ->select(['id', 'category_id', 'name', 'slug', 'price', 'sale_price', 'status'])
```

Nhưng cần cân bằng giữa:

- tối ưu
- readability
- tránh select thiếu cột rồi phá resource/relation

## 7.6. Dùng transaction cho các flow ghi nhiều bảng

Bắt buộc với các flow như:

- tạo order + order items + payment
- cập nhật inventory + ghi log + phát event logic chính
- tạo product + image nếu muốn atomic

Ví dụ:

```php
DB::transaction(function () {
    // multi-table write
});
```

## 7.7. Với upload ảnh

- dùng `Storage`
- không hard-code file path local
- khi thay ảnh chính, phải xóa file cũ nếu business rule yêu cầu

## 7.8. Caching

Sau này có thể cân nhắc cache cho:

- featured products
- category list
- homepage sections

Nhưng chỉ thêm cache khi:

- có read-heavy path rõ ràng
- có invalidation strategy rõ ràng

Không cache bừa.

## 8. Clean code guideline

## 8.1. Naming rõ nghĩa

Ưu tiên:

- `getAdminProductList()`
- `createProduct()`
- `syncPrimaryImage()`
- `normalizePublishedAt()`

Tránh:

- `handleData()`
- `process()`
- `run()`

trừ khi context rất rõ.

## 8.2. Method ngắn, có mục đích

Nếu method dài hơn mức đọc một mạch là hiểu, hãy tách ra.

Ví dụ `createProduct()` có thể tách:

- `buildSlug()`
- `normalizePublishedAt()`
- `syncPrimaryImage()`

## 8.3. Không để magic string tràn lan

Các giá trị như:

- `draft`
- `active`
- `archived`

nên dần chuyển sang:

- enum PHP
- constants

Ví dụ:

```php
enum ProductStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Archived = 'archived';
}
```

## 8.4. Không nhồi HTML string quá nhiều nếu page phức tạp

Hiện tại admin shell đang dùng Axios + JS render, điều này chấp nhận được cho phase đầu.

Nhưng về lâu dài:

- nếu UI phức tạp hơn
- nhiều trạng thái hơn
- nhiều component động hơn

nên cân nhắc chuyển sang frontend framework thực thụ.

## 9. Cấu trúc thư mục đề xuất

Để codebase grow tốt hơn, nên hướng tới cấu trúc sau:

```text
app/
  Exceptions/
  Http/
    Controllers/
      Admin/
      Api/
    Requests/
    Resources/
  Models/
  Providers/
  Repositories/
    Contracts/
    Eloquent/
    BaseRepository.php
  Services/
  Support/
    ApiResponse.php
  Enums/
  DTOs/
```

## 10. Chuẩn cho API-first project

Đây là nguyên tắc quan trọng của `Kem's Flower`:

- public storefront có thể dùng Blade shell
- admin có thể dùng Blade shell
- nhưng CRUD thực tế nên đi qua API

Mục tiêu:

- frontend chỉ là client
- backend giữ business contract ổn định
- sau này đổi frontend không phải viết lại nghiệp vụ

Chuẩn nên theo:

- `web.php`
  - chỉ phục vụ page shell
- `api.php`
  - phục vụ dữ liệu và thao tác CRUD

## 11. Definition of Pro Laravel Code trong project này

Code được xem là “pro Laravel level” khi:

- controller mỏng
- response API thống nhất
- repository không bị lạm dụng nhưng dùng đúng chỗ
- service chứa nghiệp vụ rõ ràng
- query có eager loading, tránh N+1
- dùng transaction đúng lúc
- tuân thủ SOLID
- không copy-paste validation, response, CRUD helper
- test bảo vệ các flow chính

## 12. Việc nên làm tiếp theo trong codebase

Sau tài liệu này, các bước nên triển khai lần lượt là:

1. Tạo `BaseRepository`
2. Tạo `BaseController`
3. Tạo `ApiResponse`
4. Chuẩn hóa exception handling cho API
5. Refactor các API controller hiện có sang dùng `BaseController` + `ApiResponse`
6. Cân nhắc thêm enum cho `ProductStatus`
7. Sau đó mới mở rộng sang auth, policy, cart, checkout

## 13. Kết luận

Nếu giữ đúng các nguyên tắc trong tài liệu này, project sẽ đạt được cả hai mục tiêu:

- học Laravel bài bản như một senior backend
- giữ codebase đủ sạch để nâng cấp thật sự trong tương lai

Tài liệu này nên được xem là chuẩn nền để mọi phase tiếp theo bám theo.
