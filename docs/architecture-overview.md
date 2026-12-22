# Kiến trúc và phân quyền

## Luồng xử lý

FEA Learning là ứng dụng Laravel 13 dùng Blade. `bootstrap/app.php` đăng ký các tệp định tuyến và middleware. Controller trong `app/Http/Controllers` nhận biểu mẫu hoặc JSON, gọi service và Eloquent, sau đó trả view, redirect hoặc JSON. `resources/js/app.js` khởi tạo Alpine.js, Chart.js và các thao tác chung. `resources/js/learning-player.js` xử lý trang học. Vite đóng gói CSS Tailwind, KaTeX và JavaScript.

| Luồng | Thành phần chính | Nơi kiểm tra |
| --- | --- | --- |
| Đăng ký và đăng nhập | AuthController, AuthService, EmailVerificationService, TwoFactorService | AuthenticationTest, EmailVerificationTest, AccountSettingsTest |
| Danh mục và trang chủ | HomeController, CourseController, HomepageSetting, PageController, FaqController | PublicContentTest, CourseCatalogSectionsTest, HomepageRedesignTest |
| Phê duyệt | InstructorApplicationController, CourseReviewService, NotificationService | InstructorReviewStateMachineTest, InstructorRegistrationWorkflowTest |
| Phiên bản khóa học | ContentVersionService, ContentUpdateService, EnrollmentVersionService | CourseReleaseConcurrencyTest, ContentVersionHistoryRollbackTest |
| Học và xem video | LearningProgressService, VideoPlayerController, HlsVideoService, ConvertVideoToHLS | LearningProgressTest, VideoProtectionTest, VersionedVideoPlaybackTest |
| Quiz | QuizAttemptService, QuizAttemptResultService, QuizAttemptRequestController | QuizReviewTest, QuizHistoricalResultActivationTest, QuizAttemptRequestTest |
| Đơn hàng và doanh thu | CartController, VoucherController, PaymentGatewayService | CartCheckoutTest, StudentVoucherTest, AdminCommissionTest, RefundFlowTest |
| Trao đổi và hỗ trợ | StudyGroupController, SupportTicketService, Reverb tùy cấu hình | StudyGroupTest, SupportTicketTest, DiscussionMessengerTest |

## Quyền truy cập

| Người dùng | Phạm vi | Điều kiện |
| --- | --- | --- |
| Khách | Xem danh mục, thông tin khóa học, FAQ, điều khoản PDF, xác minh chứng chỉ | Một số bài cho phép học thử. Mã chứng chỉ cần hợp lệ. |
| Học viên | `/student/*`, hồ sơ, học tập, đơn hàng và voucher của mình | Tài khoản hoạt động, đã xác minh theo cấu hình, hoàn tất 2FA nếu bật. Cần quyền học với tài liệu riêng. |
| Giảng viên | `/instructor/*`, hồ sơ, khóa học và học viên có liên quan | Middleware vai trò, điều kiện phê duyệt ở nhóm nghiệp vụ tương ứng và kiểm tra chủ sở hữu. |
| Quản trị viên | `/admin/*`, quản lý hệ thống, người dùng, duyệt, FAQ và trang chủ | Vai trò chính `admin`. Quyền bổ sung nằm ở `roles`, `role_user`, `permissions` và `permission_role`. |
| Học viên và giảng viên | `/support/tickets` và các thao tác trên ticket | Kiểm tra vai trò và quyền xem từng ticket. Admin dùng `/admin/support-tickets`. |

Các bí danh `active`, `verified`, `2fa`, `role` và `approved.instructor` ánh xạ tới lớp trong `app/Http/Middleware`. Các endpoint xem video HLS dùng bước kiểm tra riêng trong VideoPlayerController. Quyền của nhóm học phụ thuộc vào thành viên, người quản lý và người nhận lời mời. [Danh mục route](ROUTES.md) liệt kê middleware theo endpoint.

## Quy tắc dữ liệu

- Giữ bản nội dung mà lượt ghi danh được gắn vào. Lượt làm quiz xem lại theo phiên bản đề đã làm.
- Chế độ xem đầy đủ của học viên yêu cầu nộp bình thường và đã hết lượt. Học viên còn lượt hoặc bị kết thúc bất thường chỉ nhận dữ liệu giới hạn.
- Voucher đã dùng được xác định theo ngày dùng hoặc đơn đã thanh toán của học viên. Mốc bắt đầu, hết hạn và giới hạn lượt được trình bày riêng.
- Thông báo duyệt hồ sơ dùng bảng `push_notifications`. Lỗi mail và lỗi lưu thông báo được xử lý độc lập.
- Hệ thống dùng MySQL, queue, storage cục bộ và các dịch vụ ngoài tùy cấu hình. Xem [từ điển dữ liệu](database-data-dictionary.md) và [cài đặt](SETUP_GUIDE.md).
