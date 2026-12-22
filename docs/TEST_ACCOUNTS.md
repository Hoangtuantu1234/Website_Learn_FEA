# Tài khoản thử nghiệm

Chỉ dùng cơ sở dữ liệu local dành cho demo. Đặt `DEMO_PASSWORD` trong tệp `.env` cá nhân trước khi chạy `php artisan db:seed`. Nếu để trống, seeder tạo chuỗi ngẫu nhiên. Thay đổi cấu hình sau khi seed không đổi mật khẩu đã lưu.

Để biết các tài khoản do seeder tạo, chạy truy vấn sau trong cơ sở dữ liệu demo.

```sql
SELECT role, email, email_verified_at, is_active
FROM users
WHERE email LIKE '%@example.com' OR email LIKE '%@onlinefea.test'
ORDER BY role, id;
```

Dùng lệnh `php artisan admin:create <email> "<họ tên>"` để tạo quản trị viên riêng. Lệnh yêu cầu nhập ẩn mật khẩu. Tùy chọn `--super` gán thêm vai trò `super_admin`. Không nạp tài khoản demo lên máy chủ thật.
