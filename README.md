# FEA Learning

Nền tảng học trực tuyến dùng Laravel, Blade, Alpine.js và MySQL. Học viên có thể tìm khóa học, đăng ký, làm quiz và nhận chứng chỉ. Giảng viên có thể biên soạn bài học và gửi bản cập nhật để duyệt. Quản trị viên quản lý người dùng, nội dung, hỗ trợ và doanh thu.

## Bắt đầu

Cần PHP 8.3 trở lên, Composer 2, MySQL 8, Node.js 22 và npm. Để xử lý video cần thêm FFmpeg và FFprobe. Phiên bản kiểm thử được ghi trong [báo cáo](docs/HANDOVER.md).

1. Tạo một cơ sở dữ liệu MySQL trống tên `onlinefea`. Dùng tài khoản có quyền trên cơ sở dữ liệu này.
2. Chạy các lệnh sau từ thư mục chứa `artisan`. Chỉ sao chép mẫu và tạo khóa khi cài mới.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

3. Điền `DB_USERNAME`, `DB_PASSWORD` và các biến kết nối trong `.env`. Chạy `php artisan key:generate` **chỉ khi APP_KEY đang trống**. Xem [cài đặt và vận hành](docs/SETUP_GUIDE.md) trước khi cập nhật một hệ thống có dữ liệu.
4. Trên cơ sở dữ liệu mới, chạy các lệnh sau.

```powershell
php artisan migrate
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Mở [trang chủ local](http://127.0.0.1:8000/home). Để thử giao diện với tài khoản mẫu, xem [dữ liệu demo](docs/TEST_ACCOUNTS.md). Dùng `php artisan admin:create <email> "<họ tên>"` để tạo quản trị viên riêng. Chạy worker nếu sử dụng hàng đợi.

## Chức năng

| Nhóm | Chức năng |
| --- | --- |
| Công khai | Tìm kiếm và lọc khóa học, danh mục, giảng viên, lộ trình, bảng xếp hạng, FAQ, tra cứu chứng chỉ |
| Tài khoản | Đăng ký, xác minh email, đăng nhập, đặt lại mật khẩu, Google và Facebook khi có cấu hình, xác thực hai lớp |
| Học viên | Giỏ hàng, mã giảm giá, thanh toán, đơn hàng, hoàn tiền, học video và tài liệu, ghi chú, quiz, bài tập, nhóm học, đánh giá, hỗ trợ |
| Giảng viên | Hồ sơ và ngành giảng dạy, chương trình, nhập nội dung, HLS, duyệt cập nhật, xử lý yêu cầu cấp thêm lượt, doanh thu, rút tiền |
| Quản trị | Người dùng, quyền, phê duyệt giảng viên và khóa học, phiên bản nội dung, chiết khấu, giao dịch, thông báo, ticket, FAQ và cấu hình trang chủ |

## Kiểm thử

Dùng riêng MySQL `web_onlinefea_test`. PHPUnit có thể tạo lại toàn bộ bảng tại đây. Không trỏ kết nối thử nghiệm vào dữ liệu sử dụng thật. Cần FFmpeg trên PATH để chạy đủ nhóm video.

```powershell
php vendor/bin/phpunit
node --test (Get-ChildItem tests/js -File).FullName
npm run build
```

## Tài liệu bàn giao

- [Cài đặt, biến môi trường, dữ liệu và production](docs/SETUP_GUIDE.md)
- [Kiến trúc và phân quyền](docs/architecture-overview.md)
- [API và tham số](docs/api-specifications.md) · [Tất cả route](docs/ROUTES.md)
- [Từ điển dữ liệu](docs/database-data-dictionary.md) · [Quy trình khóa học](docs/COURSE_WORKFLOW.md)
- [Thay đổi, kiểm thử và giới hạn](docs/HANDOVER.md) · [Nguồn gốc và ghi nhận đóng góp](docs/ORIGIN.md)

## Nguồn gốc

Dự án kế thừa đồ án nhóm [DATN_OnlineFea_WD14](https://github.com/Tainguyencode/DATN_OnlineFea_WD14), từ bản `45b62359535562f72870091ec0a65e49e09f5970` của [Website_Learn_FEA](https://github.com/Hoangtuantu1234/Website_Learn_FEA). Hoàng Tuấn Tú quản lý bản cá nhân. Commit nhập mã ghi nhận việc nhập bản nguồn của cả nhóm. Danh sách tác giả gốc được lưu trong [ORIGIN.md](docs/ORIGIN.md).

`composer.json` khai báo MIT cho gói dự án Laravel. Bản nguồn chưa có tệp LICENSE riêng của nhóm. Giữ nguyên ghi nhận tác giả và kiểm tra quyền phân phối mã, hình ảnh, font, video và tài liệu với chủ sở hữu trước khi công bố.
