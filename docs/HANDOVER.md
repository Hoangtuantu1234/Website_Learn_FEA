# Báo cáo bàn giao FEA Learning

Ngày 22/12/2026 · Bản nguồn `main` tại `45b62359535562f72870091ec0a65e49e09f5970` · [Nguồn gốc](ORIGIN.md) · [Cách chạy](SETUP_GUIDE.md)

## Hiện trạng và kết quả

Dự án ban đầu có 1.082 tệp Git quản lý, 448 route, đã có các mô-đun học tập, thanh toán và quản trị. Một số giao diện chưa sử dụng dữ liệu ở backend. Một số hướng dẫn API và cơ sở dữ liệu còn dùng nội dung mẫu. Lần chạy PHPUnit ban đầu trên MySQL trống có 1.002 ca, trong đó 10 lỗi khởi tạo dữ liệu hoa hồng và 4 ca thất bại liên quan đến quiz và phát video.

Đã xử lý 18 nhóm vấn đề trong phạm vi rà soát. Cách đếm gộp các biểu hiện cùng nguyên nhân trên nhiều màn hình hoặc nhiều ca kiểm thử. Mức độ dựa trên tác động tới dữ liệu, quyền truy cập và luồng sử dụng.

| Mức | Phát hiện | Đã xử lý |
| --- | ---: | ---: |
| Critical | 1 | 1 |
| High | 8 | 8 |
| Medium | 7 | 7 |
| Low | 2 | 2 |
| **Tổng** | **18** | **18** |

## Các thay đổi và cách xác minh

| STT | Mức | Vấn đề và thay đổi | Đối chiếu |
| ---: | --- | --- | --- |
| 1 | Critical | Seeder mặc định từng xóa nội dung nhiều bảng. Bỏ bước xóa, giới hạn ở local và testing, kiểm tra tám bảng chính và nạp trong giao dịch. | DeploymentReadinessTest và seed mới |
| 2 | High | Tài khoản mẫu dùng mật khẩu có sẵn. Chuyển về cấu hình cục bộ hoặc sinh ngẫu nhiên. Bỏ khóa mẫu và tạo APP_KEY riêng khi kiểm thử. | DemoDataIntegrityTest, bootstrap PHPUnit |
| 3 | High | Lệnh tạo quản trị có mật khẩu mặc định và quyền chưa nhất quán. Nhập ẩn, đánh dấu xác minh, giữ vai trò admin và cấp thêm super_admin qua bảng liên kết khi yêu cầu. | DeploymentReadinessTest |
| 4 | High | Thiếu bảng cảnh báo phiên. Thêm migration security_alerts, giữ cảnh báo khi tài khoản bị xóa bằng khóa ngoại có thể để trống. Bỏ mã phiên khỏi log. | Migration trên MySQL và kiểm tra schema |
| 5 | High | Thông báo duyệt hồ sơ giảng viên phụ thuộc bảng chưa có. Dùng push_notifications sẵn có và xử lý lỗi gửi mail độc lập. | InstructorRegistrationWorkflowTest, InstructorReviewStateMachineTest |
| 6 | High | Thiếu thao tác bật và xác nhận 2FA đồng nhất. Bổ sung giao diện ba vai trò, giới hạn gửi và thử mã, kiểm tra mã một lần, xử lý lỗi mail và phản hồi JSON. | AccountSettingsTest |
| 7 | High | Banner và thông báo quản trị chưa lên trang chủ. Nối dữ liệu, kiểm tra đầu vào, cho phép xóa nội dung và xử lý cấu hình cũ. | PublicContentTest, Chrome |
| 8 | High | FAQ có mô hình dữ liệu nhưng thiếu luồng quản lý. Thêm danh sách, tạo, sửa, xóa, kiểm tra quyền và trang công khai chỉ hiện câu hỏi đã bật. | PublicContentTest và thao tác mở FAQ trên Chrome |
| 9 | High | Hai màn hình kết quả quiz chưa tuân thủ đầy đủ chế độ xem lại. Chỉ hiện đáp án và giải thích ở chế độ đầy đủ theo dữ liệu từ máy chủ. | QuizReviewTest, QuizHistoricalResultActivationTest |
| 10 | Medium | Một số liên kết chân trang chưa dẫn đến nội dung thật. Dùng chung liên kết FAQ, hỗ trợ và PDF điều khoản. | PublicContentTest, Chrome |
| 11 | Medium | Trạng thái voucher và phản hồi sao chép chưa rõ. Đồng bộ danh sách, chi tiết, thời hạn, điều kiện và trạng thái sử dụng. | StudentVoucherTest |
| 12 | Medium | Kiểm thử quiz dùng nhãn cũ và đếm cả lịch sử trong hộp thoại. Cập nhật nhãn tiếng Việt và kiểm tra đúng hàng đang hiển thị. | QuizAttemptRequestTest, QuizHistoricalResultActivationTest |
| 13 | Medium | Kiểm thử video chờ chuyển hướng S3 trong khi luồng đang phát qua máy chủ. Đối chiếu nội dung byte của phiên bản chỉ có trên S3 giả lập, giữ kiểm tra quyền phát. | VersionedVideoPlaybackTest |
| 14 | Medium | Kiểm thử hoa hồng phụ thuộc schema đã tạo sẵn. Dùng RefreshDatabase trên kết nối dành cho test. | AdminCommissionTest |
| 15 | Medium | Cấu hình thử nghiệm và đường dẫn font phụ thuộc máy. Tách cấu hình test, chỉnh mẫu MySQL, mail, Reverb và chuẩn hóa tên tệp font. | PHPUnit, kiểm tra tệp, Vite |
| 16 | Medium | Tài liệu thiếu thông tin vận hành và mô tả sai API, schema. Lập lại danh mục từ ứng dụng và MySQL. | [Route](ROUTES.md), [API](api-specifications.md), [schema](database-data-dictionary.md) |
| 17 | Low | Loại bỏ bảy tệp không còn được tham chiếu thuộc luồng đăng nhập quản trị và hồ sơ giảng viên cũ. | Tra cứu tham chiếu, kiểm tra route, biên dịch Blade |
| 18 | Low | Chỉnh banner bị cắt và logo khó đọc, thay tiến độ Live cố định bằng liên kết khóa học hoặc trạng thái trống. | CourseCatalogSectionsTest và các ảnh Chrome |

## Bằng chứng kiểm thử

Môi trường gồm PHP 8.3.6, Laravel 13.29.0, MySQL 8.0.30, Node.js 22.20.0 và Vite 7.3.6. Dữ liệu thử nằm trên máy chủ MySQL riêng. Không chạy migration trên dữ liệu đang sử dụng.

| Kiểm tra | Kết quả |
| --- | --- |
| PHPUnit chính, tách nhóm dữ liệu demo | 1.006 ca đạt, 9.526 phép kiểm tra |
| PHPUnit dữ liệu demo | 7 ca đạt, 1.065 phép kiểm tra |
| Chạy lại sau chỉnh giao diện | 86 ca đạt, 1.641 phép kiểm tra, trong đó có 85 ca đã chạy và 1 ca mới |
| Tổng PHPUnit theo lớp và tên ca, lấy kết quả gần nhất | 1.014 ca khác nhau đạt, 10.599 phép kiểm tra. Không có lỗi hoặc ca bỏ qua trong ba báo cáo này. |
| JavaScript | 14/14 đạt qua node --test |
| Cú pháp và phụ thuộc | Phân tích cú pháp 698 tệp PHP, Composer validate và check-platform-reqs đạt |
| Cơ sở dữ liệu mới | 170 migration thành công. Ghi nhận 101 bảng, 1.208 cột và 225 khóa ngoại. Seed mẫu có 5 FAQ, 2 quản trị viên, 25 giảng viên và 16 học viên. |
| Route và Blade | 455 route trong cấu hình production, gồm 28 đường dẫn dưới /api. Kiểm tra trùng tên và phương thức controller công khai bằng PHPUnit. Biên dịch Blade thành công. |
| Trình duyệt Chrome | 4 trang /home, /courses, /login, /pages/faq ở 390, 768 và 1.440 px. 12 lượt không tràn ngang, không có liên kết rỗng hoặc sự kiện lỗi do bộ kiểm tra ghi nhận. |
| Đóng gói | Build Vite production thành công ở cả bản làm việc và bản cá nhân. Đã kiểm tra giao diện trên bản cá nhân. |

Tại máy bàn giao, thư mục `handover-local` của bản nguồn chứa `TEST-RESULTS.json`, `ui-check/results.json`, ảnh PNG và `BAO_CAO_GIT.md`. Không đưa log thô hoặc cấu hình riêng vào commit. Xem [hướng dẫn kiểm thử](SETUP_GUIDE.md) để chạy lại.

## Giới hạn và việc cần kiểm tra trước khi mở cho người dùng

- Phạm vi trình duyệt gồm bốn trang công khai. Kiểm tra đăng ký route không chứng minh từng tổ hợp dữ liệu và quyền của 455 route. Cần kiểm tra thủ công các phiên đăng nhập thật của từng vai trò, đặc biệt middleware phiên duy nhất và CSRF được bỏ qua trong môi trường kiểm thử tự động.
- Các bài kiểm thử dùng môi trường cô lập hoặc dịch vụ giả lập. Chưa xác nhận giao dịch PayOS, MoMo, đăng nhập OAuth, SMTP, S3, Gemini, Reverb và webhook với nhà cung cấp thật. Không truy cập CDN từ trình duyệt thử nghiệm.
- Chưa kiểm thử tải, chưa đo năng lực hệ thống khi phát nhiều luồng video cùng lúc, chưa đánh giá bảo mật độc lập và chưa triển khai production. Kiểm tra migration trên bản sao dữ liệu trước khi nâng cấp. Không chạy seeder mẫu trên môi trường đang có người dùng.
- Dùng PHP 8.3 trở lên. Máy bàn giao có thể chọn PHP 7.4 khi dùng PATH mặc định. Hướng dẫn chọn đúng phiên bản nằm trong tài liệu cài đặt.
- Bản cá nhân bắt đầu bằng một commit nhập mã có ghi nhận nhóm. Các tác giả, điều kiện phân phối và lịch sử nguồn được mô tả trong [ORIGIN.md](ORIGIN.md). Chưa tạo remote mới hay đẩy mã lên GitHub.

## Danh sách tệp thay đổi

Danh sách so với bản nguồn nêu trên, trước khi loại các tệp cục bộ khỏi bản nhập. Đường dẫn tính từ thư mục gốc dự án.

### Thêm (15)

- `app/Http/Controllers/Web/Admin/FaqController.php`
- `database/migrations/2026_12_22_000001_create_security_alerts_table.php`
- `database/seeders/DemoPassword.php`
- `docs/HANDOVER.md`
- `docs/ORIGIN.md`
- `docs/ROUTES.md`
- `resources/views/admin/faqs/form.blade.php`
- `resources/views/admin/faqs/index.blade.php`
- `resources/views/components/auth/two-factor-settings.blade.php`
- `resources/views/pages/faq.blade.php`
- `tests/Feature/AccountSettingsTest.php`
- `tests/Feature/DeploymentReadinessTest.php`
- `tests/Feature/PublicContentTest.php`
- `tests/Feature/StudentVoucherTest.php`
- `tests/bootstrap.php`

### Sửa (57)

- `.env.example`
- `.env.testing`
- `.gitignore`
- `README.md`
- `app/Console/Commands/CreateAdminUser.php`
- `app/Http/Controllers/Web/Admin/InstructorApplicationController.php`
- `app/Http/Controllers/Web/Admin/ManageController.php`
- `app/Http/Controllers/Web/HomeController.php`
- `app/Http/Controllers/Web/PageController.php`
- `app/Http/Controllers/Web/ProfileController.php`
- `app/Http/Controllers/Web/Student/VoucherController.php`
- `app/Http/Middleware/EnsureTwoFactorIsVerified.php`
- `app/Http/Middleware/SingleSessionMiddleware.php`
- `app/Models/HomepageSetting.php`
- `app/Notifications/InstructorApprovedNotification.php`
- `app/Notifications/InstructorRejectedNotification.php`
- `app/Services/TwoFactorService.php`
- `config/auth.php`
- `database/seeders/DatabaseSeeder.php`
- `database/seeders/Demo/DemoUserSeeder.php`
- `database/seeders/ExpandedSampleDataSeeder.php`
- `database/seeders/InstructorDataSeeder.php`
- `database/seeders/LargeScaleUserSeeder.php`
- `database/seeders/StudentDataSeeder.php`
- `database/seeders/UserSeeder.php`
- `docs/SETUP_GUIDE.md`
- `docs/TEST_ACCOUNTS.md`
- `docs/api-specifications.md`
- `docs/architecture-overview.md`
- `docs/database-data-dictionary.md`
- `phpunit.xml`
- `resources/views/admin/homepage.blade.php`
- `resources/views/admin/profile/show.blade.php`
- `resources/views/components/admin-layout.blade.php`
- `resources/views/components/public/footer.blade.php`
- `resources/views/components/public/header.blade.php`
- `resources/views/components/student/dashboard/status-badge.blade.php`
- `resources/views/courses/index.blade.php`
- `resources/views/courses/quiz-attempt-result.blade.php`
- `resources/views/courses/quiz-result.blade.php`
- `resources/views/home.blade.php`
- `resources/views/instructor/profile.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/student/dashboard/profile/security.blade.php`
- `resources/views/student/dashboard/vouchers/index.blade.php`
- `resources/views/student/dashboard/vouchers/show.blade.php`
- `routes/api.php`
- `routes/web.php`
- `storage/fonts/installed-fonts.json`
- `tests/Feature/AdminCommissionTest.php`
- `tests/Feature/CourseCatalogSectionsTest.php`
- `tests/Feature/InstructorRegistrationWorkflowTest.php`
- `tests/Feature/InstructorReviewStateMachineTest.php`
- `tests/Feature/QuizAttemptRequestTest.php`
- `tests/Feature/QuizHistoricalResultActivationTest.php`
- `tests/Feature/QuizReviewTest.php`
- `tests/Feature/VersionedVideoPlaybackTest.php`

### Xóa (7)

- `app/Http/Controllers/Web/Admin/AuthController.php`
- `app/Http/Controllers/Web/Student/InstructorApplicationController.php`
- `app/Http/Requests/Auth/AdminLoginRequest.php`
- `app/Http/Requests/Instructor/StoreInstructorApplicationRequest.php`
- `resources/views/admin/instructor-applications/index.blade.php`
- `resources/views/auth/admin/login.blade.php`
- `resources/views/instructor/become.blade.php`
