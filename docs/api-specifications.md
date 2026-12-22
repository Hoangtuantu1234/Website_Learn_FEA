# API FEA Learning

Có 28 route dưới `/api` trong `routes/api.php`. [Danh mục route](ROUTES.md) còn liệt kê các form và endpoint JSON trong `routes/web.php` cùng controller, phương thức và middleware.

## Cách gọi

Gửi `Accept: application/json` để yêu cầu JSON. Các nhóm tiến độ, video cá nhân và nhóm học dùng cookie phiên web của Laravel. Với yêu cầu thay đổi dữ liệu qua web, gửi CSRF của phiên. Sau khi đăng nhập, tài khoản phải hoạt động và hoàn tất các bước xác minh được bật. Mã 401 thường cho biết cần đăng nhập, 403 là chưa đủ quyền hoặc cần hoàn tất 2FA, 404 khi không tìm thấy tài nguyên, 422 cho dữ liệu không hợp lệ và 429 khi vượt giới hạn.

Ví dụ gọi từ trang đã đăng nhập cùng tên miền.

```js
const response = await fetch('/api/my-enrollments', {
    headers: { Accept: 'application/json' },
    credentials: 'same-origin',
})
const payload = await response.json()
if (!response.ok) throw new Error(payload.message ?? 'Không tải được khóa học')
console.log(payload.data)
```

## Tiến độ và phiên

| Phương thức | URL | Dữ liệu hoặc kết quả |
| --- | --- | --- |
| GET | `/api/session/check` | Trạng thái `active` của phiên, có thể kèm thông báo |
| GET | `/api/my-enrollments` | Danh sách ghi danh và tiến độ của tài khoản |
| GET | `/api/course/{id}/progress` | Số bài hoàn thành, tổng số bài, phần trăm và danh sách bài |
| GET | `/api/lesson/{id}/progress` | Trạng thái bài, số giây đã xem và thời điểm hoàn thành |
| POST | `/api/lesson/{id}/watch` | `watched_seconds` là số nguyên từ 0 đến 86400 và không vượt thời lượng đã biết |
| POST | `/api/lesson/{id}/complete` | Đánh dấu hoàn thành bài tài liệu. Video, quiz và bài tập có luồng riêng. |

## Video

| Phương thức | URL | Chức năng |
| --- | --- | --- |
| GET | `/api/video/{lesson}/token` | Cấp quyền phát theo bài học |
| GET | `/api/video/{lesson}/progress` | Đọc vị trí và thời gian học |
| POST | `/api/video/{lesson}/progress` | Cập nhật vị trí hiện tại, vị trí xa nhất và thời lượng |
| GET | `/api/video/hls/{lesson}/master.m3u8` | Manifest HLS |
| GET | `/api/video/hls/{lesson}/playlist.m3u8` | Playlist theo phiên bản bài học |
| GET | `/api/video/hls/{lesson}/enc.key` | Dữ liệu khóa cho trình phát được cấp quyền |
| GET | `/api/video/hls/{lesson}/{segment}` | Phân đoạn video .ts qua ứng dụng |

Các URL HLS được trình phát sử dụng theo quyền đã cấp. Không lưu URL riêng của người xem trong tài liệu hoặc log công khai. Các route cấp quyền và ghi tiến độ video giới hạn 20 lần/phút, HLS giới hạn 300 lần/phút.

## Nhóm học

Trong bảng này, `G` là `/api/study-groups` và `N` là `/api/study-groups/{studyGroup}`.

| Phương thức | Đường dẫn | Chức năng |
| --- | --- | --- |
| GET | `G` | Liệt kê nhóm, tùy chọn lọc course_id |
| POST | `G` | Tạo nhóm, cần course_id và name, tối đa 255 ký tự cho tên |
| GET | `N` | Chi tiết nhóm |
| PUT | `N` | Cập nhật tên, mô tả và giới hạn thành viên |
| DELETE | `N` | Xóa nhóm |
| POST | `N/join` | Tham gia |
| POST | `N/leave` | Rời nhóm |
| POST | `N/messages` | Gửi message hoặc file, tùy chọn reply_to_message_id |
| POST | `N/messages/{message}/recall` | Thu hồi tin nhắn |
| DELETE | `N/members/{user}` | Xóa thành viên theo quyền quản lý |
| GET | `N/search-users` | Tìm người dùng theo q |
| POST | `N/invite` | Mời theo user_id hoặc identifier |
| POST | `N/invitations/{invitation}/cancel` | Hủy lời mời |
| POST | `G/invitations/{invitation}/accept` | Người nhận đồng ý |
| POST | `G/invitations/{invitation}/reject` | Người nhận từ chối |

## Thanh toán qua web

Giỏ hàng ở `/student/cart`. Lệnh tạo đơn dùng `POST /student/cart/checkout`. Trang thanh toán và xử lý thanh toán dùng GET và POST tại `/student/checkout/{order_code}/pay`. Giao diện đọc trạng thái bằng `GET /student/checkout/{order_code}/status`. Callback máy chủ dùng `POST /payments/payos/ipn` hoặc `POST /payments/momo/ipn`. MoMo còn có `GET /payments/momo/return`. Kiểm thử tự động dùng dữ liệu giả lập. Cần thử tích hợp bằng tài khoản của nhà cung cấp trước khi vận hành.
