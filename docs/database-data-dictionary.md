# Từ điển dữ liệu FEA Learning

101 bảng, 1208 cột và 225 cột tham chiếu được đọc từ information_schema trên MySQL 8.0.30 sau khi chạy 170 migration trên cơ sở dữ liệu trống. Không trích xuất dữ liệu tài khoản.

Theo MySQL, PRI là khóa chính, UNI là chỉ mục duy nhất và MUL là cột được lập chỉ mục có thể lặp. Cột cuối ghi bảng đích và quy tắc khi xóa. Xem migration tương ứng để biết khóa ghép, giá trị mặc định và các chỉ mục khác.

## Quan hệ chính

- `courses` liên kết giảng viên và danh mục. `enrollments` lưu quyền học, `lesson_progress` lưu tiến độ.
- `orders` liên kết `order_items`, `payments` và mã giảm giá. `user_coupons` quản lý mã theo người nhận.
- `quiz_attempts` lưu lượt làm bài theo phiên bản. `quiz_attempt_answers` lưu câu trả lời để có thể xem lại sau khi cập nhật đề.
- `push_notifications` lưu thông báo hiển thị trong ứng dụng. `security_alerts` lưu cảnh báo đăng nhập.

## active_sessions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `session_id` | `varchar(255)` | Không | UNI | — |
| `device_id` | `varchar(255)` | Có | MUL | — |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `browser` | `varchar(255)` | Có | — | — |
| `platform` | `varchar(255)` | Có | — | — |
| `device_name` | `varchar(255)` | Có | — | — |
| `is_active` | `tinyint(1)` | Không | MUL | — |
| `last_activity` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## activity_logs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `action` | `varchar(255)` | Không | — | — |
| `model_type` | `varchar(255)` | Có | MUL | — |
| `model_id` | `bigint unsigned` | Có | — | — |
| `description` | `text` | Có | — | — |
| `properties` | `json` | Có | — | — |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## ai_chat_messages

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `conversation_id` | `bigint unsigned` | Có | MUL | `ai_conversations.id` · CASCADE |
| `user_id` | `bigint unsigned` | Có | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Có | MUL | `lessons.id` · SET NULL |
| `learning_path_id` | `bigint unsigned` | Có | MUL | `learning_paths.id` · SET NULL |
| `role` | `enum('user','assistant')` | Không | — | — |
| `content` | `text` | Không | — | — |
| `metadata` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## ai_conversations

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Có | MUL | `users.id` · CASCADE |
| `session_id` | `varchar(100)` | Có | — | — |
| `scope` | `varchar(50)` | Không | — | — |
| `title` | `varchar(255)` | Có | — | — |
| `current_topic` | `varchar(255)` | Có | — | — |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Có | MUL | `lessons.id` · CASCADE |
| `learning_path_id` | `bigint unsigned` | Có | MUL | `learning_paths.id` · SET NULL |
| `context_data` | `json` | Có | — | — |
| `last_activity_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## ai_summaries

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `summary` | `text` | Không | — | — |
| `language` | `varchar(5)` | Không | — | — |
| `source_hash` | `varchar(64)` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## assignment_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `assignment_id` | `bigint unsigned` | Không | MUL | `assignments.id` · RESTRICT |
| `version_number` | `int unsigned` | Không | — | — |
| `status` | `varchar(24)` | Không | MUL | — |
| `content_update_id` | `bigint unsigned` | Có | MUL | `content_updates.id` · SET NULL |
| `source_version_id` | `bigint unsigned` | Có | MUL | `assignment_versions.id` · RESTRICT |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `instructions` | `text` | Có | — | — |
| `due_date` | `timestamp` | Có | — | — |
| `due_days` | `int unsigned` | Có | — | — |
| `max_score` | `int unsigned` | Không | — | — |
| `passing_score` | `int unsigned` | Không | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `allowed_file_types` | `varchar(255)` | Có | — | — |
| `maximum_file_size` | `int unsigned` | Có | — | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_at` | `timestamp` | Có | MUL | — |
| `superseded_at` | `timestamp` | Có | — | — |
| `rejected_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## assignments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Không | — | — |
| `instructions` | `text` | Có | — | — |
| `due_date` | `timestamp` | Có | — | — |
| `max_score` | `int unsigned` | Không | — | — |
| `passing_score` | `int unsigned` | Không | — | — |
| `due_days` | `int unsigned` | Có | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `allowed_file_types` | `varchar(255)` | Không | — | — |
| `maximum_file_size` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `published_version_id` | `bigint unsigned` | Có | MUL | `assignment_versions.id` · RESTRICT |
| `draft_version_id` | `bigint unsigned` | Có | MUL | `assignment_versions.id` · RESTRICT |

## badges

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `name` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | — | — |
| `description` | `varchar(255)` | Có | — | — |
| `icon` | `varchar(255)` | Có | — | — |
| `points_required` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## cache

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | Không | PRI | — |
| `value` | `mediumtext` | Không | — | — |
| `expiration` | `bigint` | Không | MUL | — |

## cache_locks

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | Không | PRI | — |
| `owner` | `varchar(255)` | Không | — | — |
| `expiration` | `bigint` | Không | MUL | — |

## cart_items

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `cart_id` | `bigint unsigned` | Không | MUL | `carts.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## carts

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | UNI | `users.id` · CASCADE |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## categories

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `parent_id` | `bigint unsigned` | Có | MUL | `categories.id` · SET NULL |
| `name` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | UNI | — |
| `description` | `text` | Có | — | — |
| `icon` | `varchar(255)` | Có | — | — |
| `status` | `tinyint(1)` | Không | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## certificates

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `certificate_code` | `varchar(255)` | Không | UNI | — |
| `file_path` | `varchar(255)` | Có | — | — |
| `issued_at` | `timestamp` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## chapters

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## content_updates

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `type` | `varchar(255)` | Không | MUL | — |
| `entity_id` | `bigint unsigned` | Có | — | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `action` | `varchar(255)` | Không | — | — |
| `payload` | `json` | Không | — | — |
| `metadata` | `json` | Có | — | — |
| `status` | `varchar(255)` | Không | — | — |
| `rejection_reason` | `text` | Có | — | — |
| `created_by` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `submitted_at` | `timestamp` | Có | — | — |
| `reviewed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## coupons

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `code` | `varchar(255)` | Không | UNI | — |
| `creator_type` | `enum('admin','instructor')` | Không | — | — |
| `instructor_id` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · SET NULL |
| `type` | `enum('percent','fixed')` | Không | — | — |
| `value` | `decimal(12,2)` | Không | — | — |
| `min_order_amount` | `decimal(12,2)` | Không | — | — |
| `max_uses` | `int unsigned` | Có | — | — |
| `used_count` | `int unsigned` | Không | — | — |
| `starts_at` | `timestamp` | Có | — | — |
| `expires_at` | `timestamp` | Có | — | — |
| `is_active` | `tinyint(1)` | Không | — | — |
| `is_private` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## course_reviews

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `reviewer_id` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `submission_number` | `int unsigned` | Không | — | — |
| `status` | `varchar(32)` | Không | MUL | — |
| `comment` | `text` | Có | — | — |
| `checklist_json` | `json` | Có | — | — |
| `submitted_at` | `timestamp` | Có | — | — |
| `reviewed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## course_section_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_section_id` | `bigint unsigned` | Không | MUL | `course_sections.id` · RESTRICT |
| `version_number` | `int unsigned` | Không | — | — |
| `status` | `varchar(24)` | Không | MUL | — |
| `content_update_id` | `bigint unsigned` | Có | MUL | `content_updates.id` · SET NULL |
| `source_version_id` | `bigint unsigned` | Có | MUL | `course_section_versions.id` · RESTRICT |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_at` | `timestamp` | Có | MUL | — |
| `superseded_at` | `timestamp` | Có | — | — |
| `rejected_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## course_sections

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `published_version_id` | `bigint unsigned` | Có | MUL | `course_section_versions.id` · RESTRICT |
| `draft_version_id` | `bigint unsigned` | Có | MUL | `course_section_versions.id` · RESTRICT |
| `archived_at` | `timestamp` | Có | MUL | — |

## course_version_lessons

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_version_id` | `bigint unsigned` | Không | MUL | `course_version_sections.course_version_id` · RESTRICT |
| `course_section_id` | `bigint unsigned` | Có | MUL | `course_version_sections.course_section_id` · RESTRICT |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · RESTRICT |
| `lesson_version_id` | `bigint unsigned` | Không | MUL | `lesson_versions.id` · RESTRICT |
| `sort_order` | `int unsigned` | Không | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `quiz_version_id` | `bigint unsigned` | Có | MUL | `quiz_versions.id` · RESTRICT |
| `assignment_version_id` | `bigint unsigned` | Có | MUL | `assignment_versions.id` · RESTRICT |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## course_version_sections

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_version_id` | `bigint unsigned` | Không | MUL | `course_versions.id` · RESTRICT |
| `course_section_id` | `bigint unsigned` | Không | MUL | `course_sections.id` · RESTRICT |
| `course_section_version_id` | `bigint unsigned` | Không | MUL | `course_section_versions.id` · RESTRICT |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## course_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · RESTRICT |
| `version_number` | `int unsigned` | Không | — | — |
| `status` | `varchar(24)` | Không | MUL | — |
| `content_update_id` | `bigint unsigned` | Có | MUL | `content_updates.id` · SET NULL |
| `source_version_id` | `bigint unsigned` | Có | MUL | `course_versions.id` · RESTRICT |
| `title` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Có | — | — |
| `short_description` | `text` | Có | — | — |
| `description` | `longtext` | Có | — | — |
| `objectives` | `text` | Có | — | — |
| `requirements` | `text` | Có | — | — |
| `target_audience` | `text` | Có | — | — |
| `category_id` | `bigint unsigned` | Có | MUL | `categories.id` · SET NULL |
| `level` | `varchar(32)` | Có | — | — |
| `language` | `varchar(16)` | Có | — | — |
| `price` | `decimal(12,2)` | Không | — | — |
| `discount_price` | `decimal(12,2)` | Có | — | — |
| `sale_price` | `decimal(12,2)` | Có | — | — |
| `thumbnail` | `varchar(255)` | Có | — | — |
| `preview_video` | `varchar(255)` | Có | — | — |
| `tags` | `json` | Có | — | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_at` | `timestamp` | Có | MUL | — |
| `superseded_at` | `timestamp` | Có | — | — |
| `rejected_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `manifest_built_at` | `timestamp` | Có | — | — |
| `required_video_percent` | `tinyint unsigned` | Có | — | — |
| `required_lesson_percent` | `tinyint unsigned` | Có | — | — |
| `minimum_quiz_score` | `tinyint unsigned` | Có | — | — |
| `require_all_quizzes` | `tinyint(1)` | Có | — | — |
| `require_all_assignments` | `tinyint(1)` | Có | — | — |
| `certificate_enabled` | `tinyint(1)` | Có | — | — |

## courses

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `instructor_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `category_id` | `bigint unsigned` | Có | MUL | `categories.id` · SET NULL |
| `title` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | UNI | — |
| `short_description` | `text` | Có | — | — |
| `description` | `text` | Có | — | — |
| `objectives` | `text` | Có | — | — |
| `target_audience` | `text` | Có | — | — |
| `requirements` | `text` | Có | — | — |
| `thumbnail` | `varchar(255)` | Có | — | — |
| `preview_video` | `varchar(255)` | Có | — | — |
| `level` | `enum('beginner','intermediate','advanced')` | Có | — | — |
| `language` | `varchar(10)` | Không | — | — |
| `price` | `decimal(12,2)` | Không | — | — |
| `discount_price` | `decimal(12,2)` | Có | — | — |
| `sale_price` | `decimal(12,2)` | Có | — | — |
| `status` | `varchar(32)` | Không | — | — |
| `is_published` | `tinyint(1)` | Không | — | — |
| `reject_reason` | `text` | Có | — | — |
| `rating_avg` | `decimal(3,2)` | Không | — | — |
| `rating_count` | `int unsigned` | Không | — | — |
| `enrollment_count` | `int unsigned` | Không | — | — |
| `duration_minutes` | `int unsigned` | Không | — | — |
| `tags` | `json` | Có | — | — |
| `is_featured` | `tinyint(1)` | Không | — | — |
| `published_at` | `timestamp` | Có | — | — |
| `suspended_at` | `timestamp` | Có | — | — |
| `submitted_at` | `timestamp` | Có | — | — |
| `approved_at` | `timestamp` | Có | — | — |
| `submission_count` | `int unsigned` | Không | — | — |
| `required_video_percent` | `tinyint unsigned` | Có | — | — |
| `required_lesson_percent` | `tinyint unsigned` | Có | — | — |
| `minimum_quiz_score` | `tinyint unsigned` | Có | — | — |
| `require_all_quizzes` | `tinyint(1)` | Không | — | — |
| `require_all_assignments` | `tinyint(1)` | Không | — | — |
| `certificate_enabled` | `tinyint(1)` | Không | — | — |
| `copyright_agreed` | `tinyint(1)` | Không | — | — |
| `copyright_agreed_at` | `timestamp` | Có | — | — |
| `copyright_agreed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `published_version_id` | `bigint unsigned` | Có | MUL | `course_versions.id` · RESTRICT |
| `draft_version_id` | `bigint unsigned` | Có | MUL | `course_versions.id` · RESTRICT |

## discussion_participants

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `discussion_id` | `bigint unsigned` | Không | MUL | `discussions.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `role` | `varchar(32)` | Không | — | — |
| `last_read_at` | `timestamp` | Có | MUL | — |
| `unread_count` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## discussion_replies

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `discussion_id` | `bigint unsigned` | Không | MUL | `discussions.id` · CASCADE |
| `reply_to_message_id` | `bigint unsigned` | Có | MUL | `discussion_replies.id` · SET NULL |
| `reply_to_discussion_id` | `bigint unsigned` | Có | MUL | `discussions.id` · SET NULL |
| `lesson_id` | `bigint unsigned` | Có | MUL | `lessons.id` · SET NULL |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `content` | `text` | Có | — | — |
| `attachment_path` | `varchar(255)` | Có | — | — |
| `attachment_name` | `varchar(255)` | Có | — | — |
| `attachment_type` | `varchar(255)` | Có | — | — |
| `is_instructor_answer` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `is_helpful` | `tinyint(1)` | Không | — | — |
| `is_recalled` | `tinyint(1)` | Không | — | — |

## discussions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Có | MUL | `lessons.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `content` | `text` | Có | — | — |
| `attachment_path` | `varchar(255)` | Có | — | — |
| `attachment_name` | `varchar(255)` | Có | — | — |
| `attachment_type` | `varchar(255)` | Có | — | — |
| `is_resolved` | `tinyint(1)` | Không | — | — |
| `is_recalled` | `tinyint(1)` | Không | — | — |
| `last_message_at` | `timestamp` | Có | MUL | — |
| `last_message_user_id` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## email_verification_codes

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `code_hash` | `varchar(255)` | Không | — | — |
| `expires_at` | `timestamp` | Không | — | — |
| `used_at` | `timestamp` | Có | — | — |
| `attempt_count` | `tinyint unsigned` | Không | — | — |
| `last_sent_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## enrollments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `order_id` | `bigint unsigned` | Có | MUL | `orders.id` · SET NULL |
| `status` | `varchar(255)` | Không | — | — |
| `progress_percent` | `decimal(5,2)` | Không | — | — |
| `completed_lessons` | `int unsigned` | Không | — | — |
| `total_lessons` | `int unsigned` | Không | — | — |
| `enrolled_at` | `timestamp` | Có | — | — |
| `completed_at` | `timestamp` | Có | — | — |
| `last_accessed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `course_version_id` | `bigint unsigned` | Có | MUL | `course_versions.id` · RESTRICT |

## failed_jobs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `uuid` | `varchar(255)` | Không | UNI | — |
| `connection` | `text` | Không | — | — |
| `queue` | `text` | Không | — | — |
| `payload` | `longtext` | Không | — | — |
| `exception` | `longtext` | Không | — | — |
| `failed_at` | `timestamp` | Không | — | — |

## faqs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `question` | `varchar(255)` | Không | — | — |
| `answer` | `text` | Không | — | — |
| `category` | `varchar(255)` | Có | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `is_active` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## full_course_import_batches

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `token` | `varchar(64)` | Không | UNI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `original_filename` | `varchar(255)` | Không | — | — |
| `file_sha256` | `char(64)` | Không | MUL | — |
| `canonical_payload` | `json` | Không | — | — |
| `validation_report` | `json` | Không | — | — |
| `row_count` | `smallint unsigned` | Không | — | — |
| `valid_count` | `smallint unsigned` | Không | — | — |
| `warning_count` | `smallint unsigned` | Không | — | — |
| `error_count` | `smallint unsigned` | Không | — | — |
| `status` | `varchar(32)` | Không | MUL | — |
| `expires_at` | `timestamp` | Không | MUL | — |
| `completed_at` | `timestamp` | Có | — | — |
| `result_payload` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## homepage_settings

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `key` | `varchar(255)` | Không | UNI | — |
| `value` | `json` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## instructor_applications

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | UNI | `users.id` · CASCADE |
| `expertise` | `varchar(255)` | Có | — | — |
| `experience` | `text` | Có | — | — |
| `introduction` | `text` | Có | — | — |
| `cv_path` | `varchar(255)` | Có | — | — |
| `certificate_path` | `varchar(255)` | Có | — | — |
| `intro_video_url` | `varchar(255)` | Có | — | — |
| `bank_name` | `varchar(255)` | Có | — | — |
| `bank_account_number` | `varchar(255)` | Có | — | — |
| `bank_account_name` | `varchar(255)` | Có | — | — |
| `status` | `enum('pending','approved','rejected')` | Không | — | — |
| `admin_notes` | `text` | Có | — | — |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `reviewed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## instructor_certificates

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `requirement_id` | `bigint unsigned` | Có | MUL | `instructor_document_requirements.id` · SET NULL |
| `instructor_teaching_field_id` | `bigint unsigned` | Có | MUL | `instructor_profile_teaching_fields.id` · SET NULL |
| `source_type` | `varchar(10)` | Không | — | — |
| `file_path` | `varchar(255)` | Có | — | — |
| `document_url` | `text` | Có | — | — |
| `original_name` | `varchar(255)` | Có | — | — |
| `mime_type` | `varchar(255)` | Có | — | — |
| `file_size` | `bigint unsigned` | Không | — | — |
| `title` | `varchar(255)` | Có | — | — |
| `document_type` | `varchar(50)` | Không | — | — |
| `status` | `enum('draft','pending','approved','rejected')` | Không | — | — |
| `rejection_reason` | `text` | Có | — | — |
| `uploaded_at` | `timestamp` | Không | — | — |
| `reviewed_at` | `timestamp` | Có | — | — |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## instructor_document_requirements

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `category_id` | `bigint unsigned` | Không | MUL | `categories.id` · CASCADE |
| `document_type` | `varchar(50)` | Không | — | — |
| `document_title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `is_active` | `tinyint(1)` | Không | — | — |
| `sort_order` | `int` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## instructor_profile_teaching_fields

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `instructor_profile_id` | `bigint unsigned` | Không | MUL | `instructor_profiles.id` · CASCADE |
| `category_id` | `bigint unsigned` | Không | MUL | `categories.id` · CASCADE |
| `organization` | `varchar(255)` | Có | — | — |
| `position` | `varchar(255)` | Có | — | — |
| `specialty` | `varchar(255)` | Có | — | — |
| `experience` | `text` | Có | — | — |
| `is_primary` | `tinyint(1)` | Không | — | — |
| `approval_status` | `enum('draft','pending','approved','rejected','superseded')` | Không | — | — |
| `submitted_at` | `timestamp` | Có | — | — |
| `reviewed_at` | `timestamp` | Có | — | — |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `rejection_reason` | `text` | Có | — | — |
| `replace_of_teaching_field_id` | `bigint unsigned` | Có | MUL | `instructor_profile_teaching_fields.id` · SET NULL |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## instructor_profiles

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `category_id` | `bigint unsigned` | Có | MUL | `categories.id` · SET NULL |
| `phone` | `varchar(255)` | Có | — | — |
| `organization` | `varchar(255)` | Có | — | — |
| `position` | `varchar(255)` | Có | — | — |
| `teaching_field` | `varchar(255)` | Có | — | — |
| `specialty` | `varchar(255)` | Có | — | — |
| `experience` | `text` | Có | — | — |
| `bio` | `text` | Có | — | — |
| `linkedin_url` | `varchar(255)` | Có | — | — |
| `github_url` | `varchar(255)` | Có | — | — |
| `website_url` | `varchar(255)` | Có | — | — |
| `cv` | `varchar(255)` | Có | — | — |
| `agree_information` | `tinyint(1)` | Không | — | — |
| `agree_terms` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## job_batches

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | Không | PRI | — |
| `name` | `varchar(255)` | Không | — | — |
| `total_jobs` | `int` | Không | — | — |
| `pending_jobs` | `int` | Không | — | — |
| `failed_jobs` | `int` | Không | — | — |
| `failed_job_ids` | `longtext` | Không | — | — |
| `options` | `mediumtext` | Có | — | — |
| `cancelled_at` | `int` | Có | — | — |
| `created_at` | `int` | Không | — | — |
| `finished_at` | `int` | Có | — | — |

## jobs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `queue` | `varchar(255)` | Không | MUL | — |
| `payload` | `longtext` | Không | — | — |
| `attempts` | `tinyint unsigned` | Không | — | — |
| `reserved_at` | `int unsigned` | Có | — | — |
| `available_at` | `int unsigned` | Không | — | — |
| `created_at` | `int unsigned` | Không | — | — |

## learning_path_courses

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `learning_path_id` | `bigint unsigned` | Không | MUL | `learning_paths.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `sort_order` | `int unsigned` | Không | — | — |
| `stage_name` | `varchar(255)` | Có | — | — |

## learning_paths

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `title` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | UNI | — |
| `description` | `text` | Có | — | — |
| `thumbnail` | `varchar(255)` | Có | — | — |
| `level` | `enum('beginner','intermediate','advanced')` | Không | — | — |
| `target_role` | `varchar(255)` | Có | — | — |
| `salary_range` | `varchar(255)` | Có | — | — |
| `estimated_duration` | `varchar(255)` | Có | — | — |
| `skills` | `json` | Có | — | — |
| `is_featured` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_ai_summaries

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `summary` | `longtext` | Không | — | — |
| `key_points` | `json` | Có | — | — |
| `source_hash` | `varchar(64)` | Không | — | — |
| `model` | `varchar(255)` | Có | — | — |
| `generated_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_attachments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `file_path` | `varchar(255)` | Không | — | — |
| `file_type` | `varchar(255)` | Có | — | — |
| `file_size` | `bigint unsigned` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_comments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `parent_id` | `bigint unsigned` | Có | MUL | `lesson_comments.id` · CASCADE |
| `content` | `text` | Không | — | — |
| `is_hidden` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_import_batches

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `token` | `varchar(64)` | Không | UNI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `section_id` | `bigint unsigned` | Không | MUL | `course_sections.id` · CASCADE |
| `original_filename` | `varchar(255)` | Không | — | — |
| `file_sha256` | `char(64)` | Không | MUL | — |
| `template_version` | `smallint unsigned` | Không | — | — |
| `canonical_payload` | `json` | Không | — | — |
| `validation_report` | `json` | Không | — | — |
| `result_payload` | `json` | Có | — | — |
| `row_count` | `smallint unsigned` | Không | — | — |
| `valid_count` | `smallint unsigned` | Không | — | — |
| `warning_count` | `smallint unsigned` | Không | — | — |
| `error_count` | `smallint unsigned` | Không | — | — |
| `status` | `varchar(32)` | Không | MUL | — |
| `imported_count` | `smallint unsigned` | Không | — | — |
| `expires_at` | `timestamp` | Không | MUL | — |
| `completed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_notes

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `timestamp_seconds` | `int unsigned` | Có | — | — |
| `content` | `text` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `deleted_at` | `timestamp` | Có | — | — |

## lesson_progress

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · CASCADE |
| `watched_seconds` | `int unsigned` | Không | — | — |
| `duration_seconds` | `int unsigned` | Không | — | — |
| `last_position_seconds` | `int unsigned` | Không | — | — |
| `furthest_position_seconds` | `int unsigned` | Không | — | — |
| `current_time` | `int unsigned` | Không | — | — |
| `duration` | `int unsigned` | Không | — | — |
| `progress_percent` | `decimal(5,2)` | Không | — | — |
| `last_watched_at` | `timestamp` | Có | — | — |
| `last_client_updated_at` | `timestamp` | Có | — | — |
| `is_completed` | `tinyint(1)` | Không | MUL | — |
| `completed_at` | `timestamp` | Có | — | — |
| `last_viewed_content_version` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_subtitles

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `language` | `enum('vi','en')` | Không | — | — |
| `file_path` | `varchar(255)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lesson_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · RESTRICT |
| `version_number` | `int unsigned` | Không | — | — |
| `status` | `varchar(24)` | Không | MUL | — |
| `content_update_id` | `bigint unsigned` | Có | MUL | `content_updates.id` · SET NULL |
| `source_version_id` | `bigint unsigned` | Có | MUL | `lesson_versions.id` · RESTRICT |
| `section_id` | `bigint unsigned` | Có | MUL | `course_sections.id` · SET NULL |
| `legacy_chapter_id` | `bigint unsigned` | Có | — | — |
| `title` | `varchar(255)` | Không | — | — |
| `type` | `varchar(32)` | Không | — | — |
| `content` | `longtext` | Có | — | — |
| `document_file` | `varchar(255)` | Có | — | — |
| `video_url` | `varchar(255)` | Có | — | — |
| `video_path` | `varchar(255)` | Có | — | — |
| `original_video_key` | `varchar(255)` | Có | — | — |
| `hls_manifest_key` | `varchar(255)` | Có | — | — |
| `hls_playlist` | `varchar(255)` | Có | — | — |
| `hls_path` | `varchar(255)` | Có | — | — |
| `video_original_name` | `varchar(255)` | Có | — | — |
| `video_mime` | `varchar(255)` | Có | — | — |
| `video_size` | `bigint unsigned` | Không | — | — |
| `duration_seconds` | `int unsigned` | Không | — | — |
| `is_preview` | `tinyint(1)` | Không | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `attachments` | `json` | Có | — | — |
| `subtitles` | `json` | Có | — | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_at` | `timestamp` | Có | MUL | — |
| `superseded_at` | `timestamp` | Có | — | — |
| `rejected_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## lessons

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · CASCADE |
| `section_id` | `bigint unsigned` | Có | MUL | `course_sections.id` · CASCADE |
| `chapter_id` | `bigint unsigned` | Có | MUL | `chapters.id` · SET NULL |
| `title` | `varchar(255)` | Không | — | — |
| `content` | `longtext` | Có | — | — |
| `document_file` | `varchar(255)` | Có | — | — |
| `duration` | `int unsigned` | Có | — | — |
| `type` | `enum('video','document','quiz','assignment')` | Không | — | — |
| `video_path` | `varchar(255)` | Có | — | — |
| `original_video_key` | `varchar(255)` | Có | MUL | — |
| `hls_manifest_key` | `varchar(255)` | Có | MUL | — |
| `upload_status` | `varchar(32)` | Không | — | — |
| `processing_status` | `varchar(32)` | Không | — | — |
| `video_url` | `varchar(255)` | Có | — | — |
| `video_original_name` | `varchar(255)` | Có | — | — |
| `video_size` | `bigint unsigned` | Không | — | — |
| `video_mime` | `varchar(255)` | Có | — | — |
| `hls_playlist` | `varchar(255)` | Có | — | — |
| `hls_path` | `varchar(255)` | Có | — | — |
| `hls_status` | `enum('pending','processing','completed','failed')` | Không | — | — |
| `processing_error` | `text` | Có | — | — |
| `processed_at` | `timestamp` | Có | — | — |
| `duration_seconds` | `int unsigned` | Không | — | — |
| `is_preview` | `tinyint(1)` | Không | — | — |
| `is_required` | `tinyint(1)` | Không | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `status` | `enum('draft','published')` | Không | — | — |
| `content_version` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `published_version_id` | `bigint unsigned` | Có | MUL | `lesson_versions.id` · RESTRICT |
| `draft_version_id` | `bigint unsigned` | Có | MUL | `lesson_versions.id` · RESTRICT |
| `archived_at` | `timestamp` | Có | MUL | — |

## live_sessions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `instructor_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `stream_url` | `varchar(255)` | Có | — | — |
| `scheduled_at` | `timestamp` | Không | — | — |
| `started_at` | `timestamp` | Có | — | — |
| `ended_at` | `timestamp` | Có | — | — |
| `status` | `enum('scheduled','live','ended','cancelled')` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## migrations

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `int unsigned` | Không | PRI | — |
| `migration` | `varchar(255)` | Không | — | — |
| `batch` | `int` | Không | — | — |

## monthly_reward_logs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `period_key` | `varchar(7)` | Không | MUL | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `rank` | `tinyint unsigned` | Không | — | — |
| `coupon_id` | `bigint unsigned` | Không | MUL | `coupons.id` · CASCADE |
| `user_coupon_id` | `bigint unsigned` | Không | MUL | `user_coupons.id` · CASCADE |
| `discount_value` | `decimal(12,2)` | Không | — | — |
| `discount_type` | `varchar(20)` | Không | — | — |
| `granted_at` | `timestamp` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## order_items

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `order_id` | `bigint unsigned` | Không | MUL | `orders.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `price` | `decimal(12,2)` | Không | — | — |
| `commission_rate` | `decimal(5,2)` | Không | — | — |
| `commission_amount` | `decimal(12,2)` | Không | — | — |
| `instructor_earning` | `decimal(12,2)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## orders

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `order_code` | `varchar(255)` | Không | UNI | — |
| `idempotency_key` | `char(36)` | Có | — | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `coupon_id` | `bigint unsigned` | Có | MUL | `coupons.id` · SET NULL |
| `subtotal` | `decimal(12,2)` | Không | — | — |
| `discount_amount` | `decimal(12,2)` | Không | — | — |
| `total_amount` | `decimal(12,2)` | Không | — | — |
| `status` | `enum('pending','paid','failed','cancelled','refunded')` | Không | — | — |
| `payment_method` | `varchar(255)` | Có | — | — |
| `transaction_id` | `varchar(255)` | Có | — | — |
| `items` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## password_reset_tokens

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `email` | `varchar(255)` | Không | PRI | — |
| `token` | `varchar(255)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |

## payments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `order_id` | `bigint unsigned` | Không | UNI | `orders.id` · CASCADE |
| `gateway` | `enum('momo','bank_transfer')` | Không | — | — |
| `gateway_order_code` | `varchar(255)` | Có | UNI | — |
| `transaction_id` | `varchar(255)` | Có | UNI | — |
| `amount` | `decimal(12,2)` | Không | — | — |
| `status` | `enum('pending','success','failed')` | Không | — | — |
| `bank_code` | `varchar(20)` | Có | — | — |
| `transaction_no` | `varchar(100)` | Có | — | — |
| `response_code` | `varchar(10)` | Có | — | — |
| `transaction_date` | `timestamp` | Có | — | — |
| `gateway_response` | `json` | Có | — | — |
| `paid_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## permission_role

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `permission_id` | `bigint unsigned` | Không | PRI | `permissions.id` · CASCADE |
| `role_id` | `bigint unsigned` | Không | PRI | `roles.id` · CASCADE |

## permissions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `name` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | UNI | — |
| `group` | `varchar(255)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## push_notifications

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `title` | `varchar(255)` | Không | — | — |
| `message` | `text` | Không | — | — |
| `type` | `varchar(255)` | Có | — | — |
| `url` | `varchar(255)` | Có | — | — |
| `is_read` | `tinyint(1)` | Không | — | — |
| `read_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## question_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `question_id` | `bigint unsigned` | Không | MUL | `quiz_questions.id` · RESTRICT |
| `version` | `int unsigned` | Không | — | — |
| `question` | `text` | Không | — | — |
| `image_path` | `varchar(255)` | Có | — | — |
| `type` | `enum('single','multiple','true_false')` | Không | — | — |
| `points` | `int unsigned` | Không | — | — |
| `explanation` | `text` | Có | — | — |
| `status` | `enum('draft','published')` | Không | — | — |
| `published_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_attempt_answers

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_attempt_id` | `bigint unsigned` | Không | MUL | `quiz_attempts.id` · CASCADE |
| `question_id` | `bigint unsigned` | Không | MUL | `quiz_questions.id` · RESTRICT |
| `question_version_id` | `bigint unsigned` | Có | MUL | `question_versions.id` · RESTRICT |
| `answer_id` | `bigint unsigned` | Có | MUL | `quiz_options.id` · RESTRICT |
| `is_correct` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_attempt_regrades

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_attempt_id` | `bigint unsigned` | Không | MUL | `quiz_attempts.id` · RESTRICT |
| `invalidation_id` | `bigint unsigned` | Không | MUL | `quiz_version_question_invalidations.id` · RESTRICT |
| `original_score` | `int unsigned` | Không | — | — |
| `original_total_score` | `int unsigned` | Không | — | — |
| `original_percent` | `decimal(5,2)` | Không | — | — |
| `original_passed` | `tinyint(1)` | Không | — | — |
| `recalculated_score` | `int unsigned` | Không | — | — |
| `recalculated_total_score` | `int unsigned` | Không | — | — |
| `recalculated_percent` | `decimal(5,2)` | Không | — | — |
| `recalculated_passed` | `tinyint(1)` | Không | — | — |
| `effective_score` | `int unsigned` | Không | — | — |
| `effective_total_score` | `int unsigned` | Không | — | — |
| `effective_percent` | `decimal(5,2)` | Không | — | — |
| `effective_passed` | `tinyint(1)` | Không | — | — |
| `regraded_at` | `timestamp` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_attempt_requests

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `quiz_id` | `bigint unsigned` | Không | MUL | `quizzes.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `attempts_used` | `int unsigned` | Không | — | — |
| `max_attempts` | `int unsigned` | Không | — | — |
| `reason` | `text` | Không | — | — |
| `status` | `varchar(32)` | Không | — | — |
| `extra_attempts_granted` | `int unsigned` | Không | — | — |
| `rejection_reason` | `text` | Có | — | — |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `reviewed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_attempts

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `quiz_id` | `bigint unsigned` | Không | MUL | `quizzes.id` · RESTRICT |
| `quiz_version_id` | `bigint unsigned` | Có | MUL | `quiz_versions.id` · RESTRICT |
| `random_seed` | `varchar(64)` | Có | — | — |
| `focus_violation_count` | `int unsigned` | Không | — | — |
| `question_ids` | `json` | Có | — | — |
| `status` | `enum('in_progress','completed','terminated','expired')` | Không | — | — |
| `termination_reason` | `varchar(50)` | Có | — | — |
| `remaining_seconds` | `int unsigned` | Có | — | — |
| `score` | `int unsigned` | Không | — | — |
| `total_score` | `int unsigned` | Không | — | — |
| `percent` | `decimal(5,2)` | Không | — | — |
| `passed` | `tinyint(1)` | Không | — | — |
| `answers` | `json` | Có | — | — |
| `presentation_order` | `json` | Có | — | — |
| `started_at` | `timestamp` | Có | — | — |
| `completed_at` | `timestamp` | Có | — | — |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_options

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_question_id` | `bigint unsigned` | Không | MUL | `quiz_questions.id` · CASCADE |
| `question_version_id` | `bigint unsigned` | Có | MUL | `question_versions.id` · RESTRICT |
| `option_text` | `text` | Không | — | — |
| `is_correct` | `tinyint(1)` | Không | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_questions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_id` | `bigint unsigned` | Không | MUL | `quizzes.id` · CASCADE |
| `question` | `text` | Không | — | — |
| `image_path` | `varchar(255)` | Có | — | — |
| `type` | `enum('single','multiple','true_false')` | Không | — | — |
| `points` | `int unsigned` | Không | — | — |
| `explanation` | `text` | Có | — | — |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_version_question_invalidations

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_version_question_id` | `bigint unsigned` | Không | UNI | `quiz_version_questions.id` · RESTRICT |
| `status` | `enum('pending','active','rejected')` | Không | MUL | — |
| `requested_by` | `bigint unsigned` | Không | MUL | `users.id` · RESTRICT |
| `invalidated_by` | `bigint unsigned` | Có | MUL | `users.id` · RESTRICT |
| `reviewed_by` | `bigint unsigned` | Có | MUL | `users.id` · RESTRICT |
| `invalidated_at` | `timestamp` | Có | — | — |
| `reviewed_at` | `timestamp` | Có | — | — |
| `reason` | `text` | Không | — | — |
| `rejection_reason` | `text` | Có | — | — |
| `regrade_started_at` | `timestamp` | Có | — | — |
| `regrade_completed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_version_questions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_version_id` | `bigint unsigned` | Không | MUL | `quiz_versions.id` · RESTRICT |
| `question_id` | `bigint unsigned` | Không | MUL | `question_versions.question_id` · RESTRICT |
| `question_version_id` | `bigint unsigned` | Không | MUL | `question_versions.id` · RESTRICT |
| `sort_order` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quiz_versions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `quiz_id` | `bigint unsigned` | Không | MUL | `quizzes.id` · RESTRICT |
| `version` | `int unsigned` | Không | — | — |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `pass_score` | `int unsigned` | Không | — | — |
| `time_limit_minutes` | `int unsigned` | Có | — | — |
| `max_attempts` | `int unsigned` | Có | — | — |
| `question_count` | `int unsigned` | Có | — | — |
| `status` | `enum('draft','published','superseded')` | Không | — | — |
| `created_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `published_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## quizzes

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | UNI | `lessons.id` · CASCADE |
| `title` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `pass_score` | `int unsigned` | Không | — | — |
| `time_limit_minutes` | `int unsigned` | Có | — | — |
| `max_attempts` | `int unsigned` | Có | — | — |
| `question_count` | `int unsigned` | Có | — | — |
| `is_active` | `tinyint(1)` | Không | — | — |
| `current_published_version_id` | `bigint unsigned` | Có | MUL | `quiz_versions.id` · SET NULL |
| `current_draft_version_id` | `bigint unsigned` | Có | MUL | `quiz_versions.id` · SET NULL |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## recently_viewed_courses

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `last_viewed_at` | `timestamp` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## refunds

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `order_id` | `bigint unsigned` | Không | UNI | `orders.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `amount` | `decimal(12,2)` | Không | — | — |
| `reason` | `text` | Không | — | — |
| `bank_code` | `varchar(255)` | Có | — | — |
| `bank_account_number` | `varchar(255)` | Có | — | — |
| `bank_account_name` | `varchar(255)` | Có | — | — |
| `status` | `enum('pending','processing','approved','rejected')` | Không | — | — |
| `refund_method` | `enum('manual','payos_payout')` | Không | — | — |
| `transaction_reference` | `varchar(255)` | Có | — | — |
| `admin_note` | `text` | Có | — | — |
| `processed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## review_helpful

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `review_id` | `bigint unsigned` | Không | MUL | `reviews.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## reviews

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `rating` | `tinyint unsigned` | Có | — | — |
| `comment` | `text` | Có | — | — |
| `status` | `varchar(20)` | Không | — | — |
| `helpful_count` | `int unsigned` | Không | — | — |
| `instructor_reply` | `text` | Có | — | — |
| `replied_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `replied_at` | `timestamp` | Có | — | — |
| `moderated_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `moderated_at` | `timestamp` | Có | — | — |
| `moderation_note` | `text` | Có | — | — |
| `verified_purchase` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `deleted_at` | `timestamp` | Có | — | — |
| `parent_id` | `bigint unsigned` | Có | MUL | `reviews.id` · CASCADE |
| `is_hidden` | `tinyint(1)` | Không | — | — |

## role_user

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `role_id` | `bigint unsigned` | Không | PRI | `roles.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | PRI | `users.id` · CASCADE |

## roles

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `name` | `varchar(255)` | Không | — | — |
| `slug` | `varchar(255)` | Không | UNI | — |
| `description` | `text` | Có | — | — |
| `is_system` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## security_alerts

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `type` | `varchar(64)` | Không | — | — |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `details` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## sessions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Có | MUL | — |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `payload` | `longtext` | Không | — | — |
| `last_activity` | `int` | Không | MUL | — |

## social_accounts

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `provider` | `varchar(32)` | Không | MUL | — |
| `provider_user_id` | `varchar(255)` | Không | — | — |
| `provider_email` | `varchar(255)` | Có | MUL | — |
| `avatar` | `varchar(255)` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## study_group_invitations

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `study_group_id` | `bigint unsigned` | Không | MUL | `study_groups.id` · CASCADE |
| `invited_user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `invited_by` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `status` | `enum('pending','accepted','rejected','cancelled','expired')` | Không | — | — |
| `expires_at` | `timestamp` | Có | — | — |
| `accepted_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## study_group_members

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `study_group_id` | `bigint unsigned` | Không | MUL | `study_groups.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `role` | `enum('member','moderator')` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## study_group_messages

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `study_group_id` | `bigint unsigned` | Không | MUL | `study_groups.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `reply_to_message_id` | `bigint unsigned` | Có | MUL | `study_group_messages.id` · SET NULL |
| `message_type` | `varchar(255)` | Không | — | — |
| `message` | `text` | Có | — | — |
| `is_recalled` | `tinyint(1)` | Không | — | — |
| `image_path` | `varchar(255)` | Có | — | — |
| `file_name` | `varchar(255)` | Có | — | — |
| `file_path` | `varchar(255)` | Có | — | — |
| `mime_type` | `varchar(255)` | Có | — | — |
| `file_size` | `bigint unsigned` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## study_groups

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `creator_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `name` | `varchar(255)` | Không | — | — |
| `description` | `text` | Có | — | — |
| `max_members` | `int unsigned` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## submissions

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `assignment_id` | `bigint unsigned` | Không | MUL | `assignments.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `attempt_number` | `smallint unsigned` | Không | — | — |
| `allowed_attempts` | `smallint unsigned` | Không | — | — |
| `started_at` | `timestamp` | Có | — | — |
| `file_path` | `varchar(255)` | Có | — | — |
| `content` | `text` | Có | — | — |
| `code_language` | `varchar(30)` | Có | — | — |
| `score` | `int unsigned` | Có | — | — |
| `result` | `varchar(20)` | Có | — | — |
| `feedback` | `text` | Có | — | — |
| `status` | `varchar(30)` | Không | — | — |
| `submitted_at` | `timestamp` | Có | — | — |
| `graded_at` | `timestamp` | Có | — | — |
| `graded_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `granted_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `granted_at` | `timestamp` | Có | — | — |
| `grant_reason` | `varchar(255)` | Có | — | — |
| `grading_history` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `assignment_version_id` | `bigint unsigned` | Có | MUL | `assignment_versions.id` · SET NULL |

## support_ticket_attachments

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `ticket_id` | `bigint unsigned` | Không | MUL | `support_tickets.id` · CASCADE |
| `message_id` | `bigint unsigned` | Có | MUL | `support_ticket_messages.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `file_path` | `varchar(255)` | Không | — | — |
| `original_name` | `varchar(255)` | Không | — | — |
| `mime_type` | `varchar(150)` | Không | — | — |
| `file_size` | `bigint unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## support_ticket_messages

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `ticket_id` | `bigint unsigned` | Không | MUL | `support_tickets.id` · CASCADE |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `message` | `text` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## support_tickets

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `code` | `varchar(32)` | Có | UNI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `subject` | `varchar(255)` | Không | — | — |
| `category` | `varchar(50)` | Không | — | — |
| `message` | `text` | Không | — | — |
| `status` | `enum('open','in_progress','resolved','closed')` | Không | — | — |
| `priority` | `enum('low','medium','high')` | Không | — | — |
| `assigned_to` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `last_replied_at` | `timestamp` | Có | — | — |
| `last_replied_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `resolved_at` | `timestamp` | Có | — | — |
| `closed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## system_settings

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | Không | PRI | — |
| `value` | `text` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## two_factor_codes

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `code` | `varchar(10)` | Không | — | — |
| `expires_at` | `timestamp` | Không | — | — |
| `is_used` | `tinyint(1)` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## user_badges

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `badge_id` | `bigint unsigned` | Không | MUL | `badges.id` · CASCADE |
| `earned_at` | `timestamp` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## user_coupons

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `coupon_id` | `bigint unsigned` | Không | MUL | `coupons.id` · CASCADE |
| `source` | `varchar(50)` | Không | — | — |
| `reason` | `varchar(255)` | Có | — | — |
| `granted_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `granted_at` | `timestamp` | Có | — | — |
| `saved_at` | `timestamp` | Không | — | — |
| `used_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## user_points

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `points` | `int` | Không | — | — |
| `type` | `varchar(255)` | Có | — | — |
| `source` | `varchar(255)` | Có | — | — |
| `reason` | `varchar(255)` | Có | — | — |
| `description` | `text` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `course_id` | `bigint unsigned` | Có | MUL | `courses.id` · SET NULL |
| `reference_id` | `bigint unsigned` | Có | — | — |

## users

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `name` | `varchar(255)` | Không | — | — |
| `username` | `varchar(255)` | Có | UNI | — |
| `email` | `varchar(255)` | Có | UNI | — |
| `email_verified_at` | `timestamp` | Có | — | — |
| `phone_verified_at` | `timestamp` | Có | — | — |
| `password` | `varchar(255)` | Có | — | — |
| `role` | `enum('student','instructor','admin','super_admin')` | Không | — | — |
| `account_status` | `enum('active','locked','suspended')` | Không | — | — |
| `locked_at` | `timestamp` | Có | — | — |
| `locked_reason` | `text` | Có | — | — |
| `reactivation_requested_at` | `timestamp` | Có | — | — |
| `reactivation_status` | `enum('none','pending','approved','rejected')` | Không | — | — |
| `reactivation_reason` | `text` | Có | — | — |
| `instructor_status` | `varchar(255)` | Có | — | — |
| `needs_admin_review` | `tinyint(1)` | Không | MUL | — |
| `admin_last_reviewed_at` | `timestamp` | Có | — | — |
| `submitted_for_review_at` | `timestamp` | Có | — | — |
| `profile_deadline_at` | `timestamp` | Có | — | — |
| `approved_at` | `timestamp` | Có | — | — |
| `approved_by` | `bigint unsigned` | Có | MUL | `users.id` · SET NULL |
| `rejected_reason` | `text` | Có | — | — |
| `commission_rate` | `decimal(5,2)` | Có | — | — |
| `bank_code` | `varchar(50)` | Có | — | — |
| `bank_name` | `varchar(255)` | Có | — | — |
| `bank_account_number` | `varchar(255)` | Có | — | — |
| `bank_account_name` | `varchar(255)` | Có | — | — |
| `status` | `enum('active','inactive','pending','blocked')` | Không | — | — |
| `avatar` | `varchar(255)` | Có | — | — |
| `bio` | `text` | Có | — | — |
| `phone` | `varchar(20)` | Có | UNI | — |
| `google_id` | `varchar(255)` | Có | — | — |
| `facebook_id` | `varchar(255)` | Có | — | — |
| `two_factor_enabled` | `tinyint(1)` | Không | — | — |
| `two_factor_secret` | `varchar(255)` | Có | — | — |
| `is_active` | `tinyint(1)` | Không | — | — |
| `remember_token` | `varchar(100)` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
| `github_id` | `varchar(255)` | Có | UNI | — |
| `microsoft_id` | `varchar(255)` | Có | UNI | — |
| `last_login_at` | `timestamp` | Có | — | — |
| `last_login_ip` | `varchar(45)` | Có | — | — |
| `last_learning_at` | `timestamp` | Có | — | — |
| `engagement_email_stage` | `tinyint unsigned` | Không | — | — |
| `last_engagement_sent_at` | `timestamp` | Có | — | — |
| `password_changed_at` | `timestamp` | Có | — | — |
| `deleted_at` | `timestamp` | Có | — | — |

## video_access_logs

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `ip_address` | `varchar(45)` | Có | — | — |
| `user_agent` | `text` | Có | — | — |
| `browser` | `varchar(255)` | Có | — | — |
| `platform` | `varchar(255)` | Có | — | — |
| `device` | `varchar(255)` | Có | — | — |
| `watch_started_at` | `timestamp` | Có | MUL | — |
| `watch_ended_at` | `timestamp` | Có | — | — |
| `watch_duration` | `int unsigned` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## video_moderations

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `violence` | `tinyint(1)` | Không | — | — |
| `adult` | `tinyint(1)` | Không | — | — |
| `weapon` | `tinyint(1)` | Không | — | — |
| `tiktok_logo` | `tinyint(1)` | Không | — | — |
| `youtube_logo` | `tinyint(1)` | Không | — | — |
| `watermark` | `tinyint(1)` | Không | — | — |
| `copyright_risk` | `varchar(255)` | Không | — | — |
| `summary` | `text` | Có | — | — |
| `details` | `json` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## video_notes

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `timestamp_seconds` | `int unsigned` | Không | — | — |
| `content` | `text` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## video_watch_histories

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `lesson_id` | `bigint unsigned` | Không | MUL | `lessons.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `current_time` | `int` | Không | — | — |
| `watched_seconds` | `int` | Không | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## wishlists

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `course_id` | `bigint unsigned` | Không | MUL | `courses.id` · CASCADE |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |

## withdrawals

| Cột | Kiểu | Cho phép NULL | Chỉ mục | Tham chiếu và ON DELETE |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | Không | PRI | — |
| `user_id` | `bigint unsigned` | Không | MUL | `users.id` · CASCADE |
| `idempotency_key` | `char(36)` | Có | — | — |
| `amount` | `decimal(12,2)` | Không | — | — |
| `bank_code` | `varchar(50)` | Có | — | — |
| `bank_name` | `varchar(100)` | Không | — | — |
| `bank_account_number` | `varchar(50)` | Không | — | — |
| `bank_account_name` | `varchar(100)` | Không | — | — |
| `status` | `enum('pending','approved','rejected')` | Không | — | — |
| `transaction_ref` | `varchar(100)` | Có | — | — |
| `admin_note` | `text` | Có | — | — |
| `processed_at` | `timestamp` | Có | — | — |
| `created_at` | `timestamp` | Có | — | — |
| `updated_at` | `timestamp` | Có | — | — |
