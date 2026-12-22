# Cài đặt và vận hành FEA Learning

## Môi trường

Đã chạy với PHP 8.3.6, Laravel 13.29.0, MySQL 8.0.30, Node.js 22.20.0 và Vite 7.3.6. Composer và npm dùng phiên bản trong hai tệp lock. Chọn đúng PHP cho cả CLI và web server. Cần PDO MySQL, GD, mbstring, fileinfo, intl, XML, cURL, OpenSSL, ZIP và PDO SQLite cho một số test.

```powershell
Get-Command php -All
php -v
node -v
composer install
composer check-platform-reqs
npm ci
```

Máy Laragon có nhiều PHP có thể chọn tạm trong cửa sổ PowerShell hiện tại.

```powershell
$env:Path = 'D:\laragon\bin\php\php-8.3.6-Win32-vs16-x64;' + $env:Path
```

## Cài mới

Tạo schema trống bằng tài khoản quản trị MySQL. Cấp cho ứng dụng quyền trên schema local. Dùng tài khoản riêng cho kiểm thử nếu có thể.

```sql
CREATE DATABASE onlinefea CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE web_onlinefea_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sao chép `.env.example` thành `.env` khi chưa có tệp này. Điền giá trị dành cho máy đang chạy. Tạo khóa một lần cho lần cài mới bằng `php artisan key:generate`. Giữ nguyên khóa khi nâng cấp.

| Nhóm | Cấu hình |
| --- | --- |
| Web | `APP_URL`, `APP_ENV`, `APP_DEBUG`, `APP_KEY`, `TRUSTED_PROXIES`. Đặt URL trùng tên miền dùng trong trình duyệt. |
| MySQL | `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Nếu có `DB_URL`, kiểm tra kết nối thực tế trước khi migration. |
| Mail | Mẫu dùng `MAIL_MAILER=log`. Khi phát triển, xem mail thử trong `storage/logs` và giữ log cục bộ. Muốn gửi thật, cấu hình SMTP, người gửi và thông tin đăng nhập của môi trường. |
| OAuth | Google và Facebook dùng callback `{APP_URL}/auth/{provider}/callback`. Chỉ bật khi đã cấu hình ID, secret và địa chỉ chuyển hướng tương ứng. |
| Video | Đưa FFmpeg và FFprobe vào PATH hoặc đặt `FFMPEG_BINARIES`, `FFPROBE_BINARIES`. Kiểm tra dung lượng, giới hạn upload và thời gian chạy worker. Đặt `AWS_*` nếu dùng S3. |
| Realtime | Mặc định ghi log. Khi dùng Reverb, đặt `BROADCAST_CONNECTION=reverb`, cấp riêng `REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET`, host, port và scheme. Build lại sau khi thay đổi biến VITE. |
| Thanh toán | `PAYMENT_MODE=mock` cho local. Chỉ bật sandbox hoặc live khi đã điền biến PAYOS hoặc MOMO, chọn endpoint đúng môi trường và kiểm tra callback. |
| AI | Cấu hình Gemini và OpenRouter theo chức năng sử dụng. Thiếu khóa có thể làm trợ lý hoặc kiểm duyệt AI không khả dụng. |

Không đưa thông tin riêng vào biến VITE. Giá trị của chúng có thể xuất hiện trong mã trình duyệt.

```powershell
php artisan migrate:status
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Trên schema mới có thể chưa có bảng migrations. Có thể chạy trực tiếp `php artisan migrate` sau khi đã xác nhận đúng kết nối. Thư mục `storage` và `bootstrap/cache` phải ghi được. Thư mục web công khai là `public`.

## Dữ liệu thử và quản trị

- Chỉ chạy `php artisan db:seed` trong local hoặc testing trên schema mới. Seeder mặc định dừng nếu phát hiện dữ liệu ứng dụng ở các bảng được kiểm tra. Không dùng để cập nhật dữ liệu đang vận hành.
- Bản mẫu có tài khoản, danh mục, FAQ và thiết lập trang chủ. Bộ khóa học và video lớn tách riêng. Không chạy các seeder tải lớn hoặc script dọn dữ liệu trên hệ thống đang sử dụng.
- Cú pháp tạo quản trị viên là `php artisan admin:create <email> "<họ tên>"`. Nhập mật khẩu ẩn khi được hỏi. Cờ `--super` gán thêm vai trò trong bảng liên kết.
- Xem [hướng dẫn tài khoản thử](TEST_ACCOUNTS.md). Sau khi đổi cấu hình local từng được cache, chạy `php artisan config:clear`.

## Tiến trình phụ

Chạy trong các cửa sổ riêng theo nhu cầu. Có thể dùng `npm run dev` trong lúc sửa giao diện. Khi bàn giao phải build và dừng máy chủ Vite dev.

```powershell
php artisan queue:work --tries=1 --timeout=0
php artisan schedule:work
php artisan reverb:start
```

Lịch trong `routes/console.php` gồm nhắc học, hạn hồ sơ giảng viên, thưởng bảng xếp hạng, khôi phục tác vụ HLS và dọn CV đăng ký đang chờ.

## Kiểm thử cô lập

PHPUnit đọc `phpunit.xml`, `.env.testing` và tạo APP_KEY tạm trong `tests/bootstrap.php`. Schema phải tên `web_onlinefea_test`. Đặt DB_HOST, DB_PORT, DB_USERNAME và DB_PASSWORD cho tiến trình kiểm thử nếu máy dùng cấu hình khác. Thư mục video thử có thể cần vài GB và thời gian chạy FFmpeg. Dùng một bản làm việc riêng khi đang lưu video thật trong storage.

```powershell
php vendor/bin/phpunit --filter TestingDatabaseIsolationTest
php vendor/bin/phpunit
node --test (Get-ChildItem tests/js -File).FullName
php artisan route:list
php artisan view:cache
npm run build
```

Trên shell Unix thay lệnh JavaScript bằng `node --test tests/js/*.test.cjs tests/js/*.test.mjs`. Không chạy đồng thời hai bộ PHPUnit trên cùng schema.

## Triển khai production

1. Sao lưu dữ liệu và tệp người dùng, thử phục hồi. Đọc các migration đang chờ, đặc biệt khi hệ thống đã có bảng trùng tên. Bản này thêm `security_alerts`. Kiểm tra `php artisan migrate:status` và `php artisan migrate --pretend` trên bản sao trước khi lên lịch triển khai.
2. Dùng `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, khóa riêng và đúng cấu hình SMTP, thanh toán, lưu trữ, queue. Không chạy seeder demo hoặc mở tính năng đăng nhập nhanh. Chỉ dùng mock trong local và testing.
3. Chạy `composer install --no-dev --optimize-autoloader`, `composer check-platform-reqs --no-dev`, `npm ci` và `npm run build`. Đưa `public/build` lên máy phục vụ. Không triển khai `public/hot`.
4. Cấu hình web server trỏ vào `public`, liên kết storage, chạy migration đã thẩm định trong cửa sổ triển khai. Chạy `php artisan config:cache`, `php artisan view:cache`, khởi động lại worker. Dùng dịch vụ quản lý worker và lập lịch `php artisan schedule:run` mỗi phút.
5. Kiểm tra `/up`, `/home`, đăng nhập, gửi mail, thanh toán thử, video, lưu tệp và log. Kiểm tra webhook với nhà cung cấp trước khi nhận giao dịch thật. Nếu cần quay lại, khôi phục bản phát hành phù hợp với schema đã kiểm chứng.
