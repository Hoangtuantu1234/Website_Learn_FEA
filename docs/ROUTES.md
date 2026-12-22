# Danh mục route FEA Learning

455 route từ `php artisan route:list --json` trong môi trường production trên bản cài thử. GET bao gồm HEAD. Middleware trong bảng là các nhóm và bí danh ở mức route. Controller và service còn kiểm tra quyền trên từng bản ghi. Những route thanh toán giả lập trả về 404 ngoài local và testing.

## admin (134)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/admin/activity-logs` | `admin.activity-logs` | `Web/Admin/ManageController@activityLogs` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/ai-moderation/analyze-frame` | `admin.ai-moderation.analyze-frame` | `Web/Admin/AiModerationController@analyzeFrame` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/ai-moderation/{lesson}/category-match` | `admin.ai-moderation.category-match` | `Web/Admin/AiModerationController@checkCategoryMatch` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/ai-moderation/{lesson}/extract` | `admin.ai-moderation.extract` | `Web/Admin/AiModerationController@extractFrames` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/ai-moderation/{lesson}/hls/playlist.m3u8` | `admin.ai-moderation.hls.playlist` | `Web/Admin/AiModerationController@streamHlsPlaylist` | `web` `auth` `active` `verified` `2fa` `role:admin,instructor` |
| GET | `/admin/ai-moderation/{lesson}/hls/{segment}` | `admin.ai-moderation.hls.segment` | `Web/Admin/AiModerationController@streamHlsSegment` | `web` `auth` `active` `verified` `2fa` `role:admin,instructor` |
| POST | `/admin/ai-moderation/{lesson}/save` | `admin.ai-moderation.save` | `Web/Admin/AiModerationController@saveResults` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/ai-moderation/{lesson}/stream-video` | `admin.ai-moderation.stream-video` | `Web/Admin/AiModerationController@streamVideo` | `web` `auth` `active` `verified` `2fa` `role:admin,instructor` |
| GET | `/admin/categories` | `admin.categories.index` | `Web/Admin/CategoryController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/categories` | `admin.categories.store` | `Web/Admin/CategoryController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/categories/create` | `admin.categories.create` | `Web/Admin/CategoryController@create` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/categories/{category}` | `admin.categories.update` | `Web/Admin/CategoryController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/categories/{category}` | `admin.categories.destroy` | `Web/Admin/CategoryController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/categories/{category}/edit` | `admin.categories.edit` | `Web/Admin/CategoryController@edit` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/categories/{category}/toggle-status` | `admin.categories.toggle-status` | `Web/Admin/CategoryController@toggleStatus` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/commissions` | `admin.commissions.index` | `Web/Admin/CommissionController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/commissions/default-rate` | `admin.commissions.update-default` | `Web/Admin/CommissionController@updateDefaultRate` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/commissions/instructors/{user}` | `admin.commissions.update-instructor` | `Web/Admin/CommissionController@updateInstructorRate` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/content-updates` | `admin.content-updates.index` | `Web/Admin/ContentUpdateController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/content-updates/{contentUpdate}` | `admin.content-updates.show` | `Web/Admin/ContentUpdateController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/content-updates/{contentUpdate}/approve` | `admin.content-updates.approve` | `Web/Admin/ContentUpdateController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/content-updates/{contentUpdate}/reject` | `admin.content-updates.reject` | `Web/Admin/ContentUpdateController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons` | `admin.coupons.index` | `Web/Admin/CouponController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/coupons` | `admin.coupons.store` | `Web/Admin/CouponController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons/create` | `admin.coupons.create` | `Web/Admin/CouponController@create` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons/reward-config` | `admin.coupons.reward_config` | `Web/Admin/CouponController@rewardConfigForm` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/coupons/reward-config` | `admin.coupons.reward_config.store` | `Web/Admin/CouponController@rewardConfigStore` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons/reward-history` | `admin.coupons.reward_history` | `Web/Admin/CouponController@rewardHistory` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/coupons/reward-run-now` | `admin.coupons.reward_run_now` | `Web/Admin/CouponController@rewardRunNow` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/coupons/reward-weekly-run-now` | `admin.coupons.reward_weekly_run_now` | `Web/Admin/CouponController@rewardWeeklyRunNow` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons/{coupon}` | `admin.coupons.show` | `Web/Admin/CouponController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT, PATCH | `/admin/coupons/{coupon}` | `admin.coupons.update` | `Web/Admin/CouponController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/coupons/{coupon}` | `admin.coupons.destroy` | `Web/Admin/CouponController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/coupons/{coupon}/edit` | `admin.coupons.edit` | `Web/Admin/CouponController@edit` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/coupons/{coupon}/toggle-status` | `admin.coupons.toggle-status` | `Web/Admin/CouponController@toggleStatus` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/course-reviews` | `admin.course-reviews.index` | `Web/Admin/CourseReviewController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/course-reviews/{course}` | `admin.course-reviews.show` | `Web/Admin/CourseReviewController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/course-reviews/{course}/approve` | `admin.course-reviews.approve` | `Web/Admin/CourseReviewController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/course-reviews/{course}/reject` | `admin.course-reviews.reject` | `Web/Admin/CourseReviewController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses` | `admin.courses.index` | `Web/Admin/ManageController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/pending` | `admin.courses.pending` | `Closure` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}` | `admin.courses.show` | `Web/Admin/ManageController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/approve` | `admin.courses.approve` | `Web/Admin/ManageController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/archive` | `admin.courses.archive` | `Web/Admin/ManageController@archive` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/lessons/{lesson}/note` | `admin.courses.lessons.saveNote` | `Web/Admin/ManageController@saveLessonNote` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/publish` | `admin.courses.publish` | `Web/Admin/ManageController@publish` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/reject` | `admin.courses.reject` | `Web/Admin/ManageController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/restore` | `admin.courses.restore` | `Web/Admin/ManageController@restore` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}/review` | `admin.courses.review` | `Web/Admin/ManageController@review` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/review` | `admin.courses.submitReview` | `Web/Admin/ManageController@submitReview` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}/students` | `admin.courses.students` | `Web/Admin/ManageController@students` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/courses/{course}/toggle-featured` | `admin.courses.toggle-featured` | `Web/Admin/ManageController@toggleFeatured` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}/versions` | `admin.courses.versions.index` | `Web/Admin/ContentVersionHistoryController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}/versions/{type}/{version}` | `admin.courses.versions.show` | `Web/Admin/ContentVersionHistoryController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/courses/{course}/versions/{type}/{version}/compare` | `admin.courses.versions.compare` | `Web/Admin/ContentVersionHistoryController@compare` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/dashboard` | `admin.dashboard` | `Web/Admin/DashboardController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/faqs` | `admin.faqs.index` | `Web/Admin/FaqController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/faqs` | `admin.faqs.store` | `Web/Admin/FaqController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/faqs/create` | `admin.faqs.create` | `Web/Admin/FaqController@create` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT, PATCH | `/admin/faqs/{faq}` | `admin.faqs.update` | `Web/Admin/FaqController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/faqs/{faq}` | `admin.faqs.destroy` | `Web/Admin/FaqController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/faqs/{faq}/edit` | `admin.faqs.edit` | `Web/Admin/FaqController@edit` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/homepage` | `admin.homepage` | `Web/Admin/ManageController@homepage` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/homepage` | `admin.homepage.update` | `Web/Admin/ManageController@updateHomepage` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/applications` | `admin.instructors.applications.index` | `Web/Admin/InstructorApplicationController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/applications/certificates/{certificate}/view` | `admin.instructors.applications.certificates.view` | `Web/Admin/InstructorApplicationController@viewCertificateItem` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/applications/{user}` | `admin.instructors.applications.show` | `Web/Admin/InstructorApplicationController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/applications/{user}/approve` | `admin.instructors.applications.approve` | `Web/Admin/InstructorApplicationController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/applications/{user}/certificate` | `admin.instructors.applications.certificate` | `Web/Admin/InstructorApplicationController@viewCertificate` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/applications/{user}/documents/{certificate}/review` | `admin.instructors.applications.documents.review` | `Web/Admin/InstructorApplicationController@reviewDocument` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/applications/{user}/reactivation/approve` | `admin.instructors.applications.reactivation.approve` | `Web/Admin/InstructorApplicationController@approveReactivation` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/applications/{user}/reactivation/reject` | `admin.instructors.applications.reactivation.reject` | `Web/Admin/InstructorApplicationController@rejectReactivation` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/applications/{user}/reject` | `admin.instructors.applications.reject` | `Web/Admin/InstructorApplicationController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/requirements` | `admin.instructors.requirements.index` | `Web/Admin/InstructorDocumentRequirementController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/requirements` | `admin.instructors.requirements.store` | `Web/Admin/InstructorDocumentRequirementController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/instructors/requirements/{requirement}` | `admin.instructors.requirements.update` | `Web/Admin/InstructorDocumentRequirementController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/instructors/requirements/{requirement}` | `admin.instructors.requirements.destroy` | `Web/Admin/InstructorDocumentRequirementController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/requirements/{requirement}/toggle-status` | `admin.instructors.requirements.toggle-status` | `Web/Admin/InstructorDocumentRequirementController@toggleStatus` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/statistics` | `admin.instructors.statistics` | `Web/Admin/InstructorApplicationController@statistics` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/supplements` | `admin.instructors.supplements.index` | `Web/Admin/InstructorApplicationController@supplements` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/instructors/teaching-fields` | `admin.instructors.teaching-fields.index` | `Web/Admin/InstructorTeachingFieldReviewController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/teaching-fields/{teachingField}/approve` | `admin.instructors.teaching-fields.approve` | `Web/Admin/InstructorTeachingFieldReviewController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/instructors/teaching-fields/{teachingField}/reject` | `admin.instructors.teaching-fields.reject` | `Web/Admin/InstructorTeachingFieldReviewController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/learning-paths` | `admin.learning-paths.index` | `Web/Admin/LearningPathController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/learning-paths` | `admin.learning-paths.store` | `Web/Admin/LearningPathController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/learning-paths/create` | `admin.learning-paths.create` | `Web/Admin/LearningPathController@create` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/learning-paths/{learning_path}` | `admin.learning-paths.show` | `Web/Admin/LearningPathController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT, PATCH | `/admin/learning-paths/{learning_path}` | `admin.learning-paths.update` | `Web/Admin/LearningPathController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/learning-paths/{learning_path}` | `admin.learning-paths.destroy` | `Web/Admin/LearningPathController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/learning-paths/{learning_path}/edit` | `admin.learning-paths.edit` | `Web/Admin/LearningPathController@edit` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/notifications` | `admin.notifications.index` | `Web/Admin/NotificationController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/notifications` | `admin.notifications.store` | `Web/Admin/NotificationController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/profile` | `admin.profile` | `Web/ProfileController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/profile` | `admin.profile.update` | `Web/ProfileController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/quiz-invalidations` | `admin.quiz-invalidations.index` | `Web/Admin/QuizQuestionInvalidationController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/quiz-invalidations/{invalidation}` | `admin.quiz-invalidations.show` | `Web/Admin/QuizQuestionInvalidationController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/quiz-invalidations/{invalidation}/approve` | `admin.quiz-invalidations.approve` | `Web/Admin/QuizQuestionInvalidationController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/quiz-invalidations/{invalidation}/reject` | `admin.quiz-invalidations.reject` | `Web/Admin/QuizQuestionInvalidationController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/refunds` | `admin.refunds.index` | `Web/Admin/RefundController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/refunds/{refund}` | `admin.refunds.show` | `Web/Admin/RefundController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/refunds/{refund}/approve` | `admin.refunds.approve` | `Web/Admin/RefundController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` `throttle:20,1` |
| POST | `/admin/refunds/{refund}/reject` | `admin.refunds.reject` | `Web/Admin/RefundController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` `throttle:20,1` |
| POST | `/admin/replies/{review}/toggle-hide` | `admin.replies.toggleHide` | `Web/Admin/ManageController@toggleHideReply` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/revenue` | `admin.revenue` | `Web/Admin/ManageController@revenue` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/roles` | `admin.roles.index` | `Web/Admin/RoleController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/roles` | `admin.roles.store` | `Web/Admin/RoleController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/roles/create` | `admin.roles.create` | `Web/Admin/RoleController@create` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/roles/{role}` | `admin.roles.update` | `Web/Admin/RoleController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/roles/{role}` | `admin.roles.destroy` | `Web/Admin/RoleController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/roles/{role}/edit` | `admin.roles.edit` | `Web/Admin/RoleController@edit` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/student-reviews` | `admin.student-reviews.index` | `Web/Admin/StudentReviewController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/student-reviews/{review}` | `admin.student-reviews.show` | `Web/Admin/StudentReviewController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/student-reviews/{review}` | `admin.student-reviews.destroy` | `Web/Admin/StudentReviewController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PATCH | `/admin/student-reviews/{review}/hide` | `admin.student-reviews.hide` | `Web/Admin/StudentReviewController@hide` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PATCH | `/admin/student-reviews/{review}/restore` | `admin.student-reviews.restore` | `Web/Admin/StudentReviewController@restore` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/support-tickets` | `admin.support-tickets.index` | `Web/Admin/SupportTicketController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/support-tickets/{ticket}` | `admin.support-tickets.show` | `Web/Admin/SupportTicketController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PATCH | `/admin/support-tickets/{ticket}` | `admin.support-tickets.update` | `Web/Admin/SupportTicketController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/support-tickets/{ticket}/attachments/{attachment}` | `admin.support-tickets.attachments.download` | `Web/Admin/SupportTicketController@downloadAttachment` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/support-tickets/{ticket}/replies` | `admin.support-tickets.reply` | `Web/Admin/SupportTicketController@reply` | `web` `auth` `active` `verified` `2fa` `role:admin` `throttle:30,1` |
| GET | `/admin/users` | `admin.users` | `Web/Admin/UserController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/users` | `admin.users.store` | `Web/Admin/UserController@store` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/users/bulk` | `admin.users.bulk` | `Web/Admin/UserController@bulk` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/users/export/csv` | `admin.users.export.csv` | `Web/Admin/UserController@exportCsv` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/users/export/pdf` | `admin.users.export.pdf` | `Web/Admin/UserController@exportPdf` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/users/import` | `admin.users.import` | `Web/Admin/UserController@import` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/users/{user}` | `admin.users.show` | `Web/Admin/UserController@show` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| PUT | `/admin/users/{user}` | `admin.users.update` | `Web/Admin/UserController@update` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/users/{user}` | `admin.users.destroy` | `Web/Admin/UserController@destroy` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| DELETE | `/admin/users/{user}/force` | `admin.users.force-delete` | `Web/Admin/UserController@forceDelete` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/users/{user}/restore` | `admin.users.restore` | `Web/Admin/UserController@restore` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| GET | `/admin/withdrawals` | `admin.withdrawals.index` | `Web/Admin/WithdrawalController@index` | `web` `auth` `active` `verified` `2fa` `role:admin` |
| POST | `/admin/withdrawals/{withdrawal}/approve` | `admin.withdrawals.approve` | `Web/Admin/WithdrawalController@approve` | `web` `auth` `active` `verified` `2fa` `role:admin` `throttle:20,1` |
| POST | `/admin/withdrawals/{withdrawal}/reject` | `admin.withdrawals.reject` | `Web/Admin/WithdrawalController@reject` | `web` `auth` `active` `verified` `2fa` `role:admin` `throttle:20,1` |

## api (28)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/api/course/{id}/progress` | `course.progress` | `Api/ProgressController@getCourseProgress` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/lesson/{id}/complete` | `lesson.complete` | `Api/ProgressController@markLessonComplete` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/lesson/{id}/progress` | `lesson.progress` | `Api/ProgressController@getLessonProgress` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/lesson/{id}/watch` | `lesson.watch` | `Api/ProgressController@updateWatchedSeconds` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/my-enrollments` | `user.enrollments` | `Api/ProgressController@getUserEnrollments` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/session/check` | `session.check` | `Closure` | `api` `web` |
| GET | `/api/study-groups` | `api.study-groups.index` | `Api/StudyGroupController@index` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups` | `api.study-groups.store` | `Api/StudyGroupController@store` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/invitations/{invitation}/accept` | `api.study-groups.invitations.accept` | `Api/StudyGroupController@acceptInvitation` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/invitations/{invitation}/reject` | `api.study-groups.invitations.reject` | `Api/StudyGroupController@rejectInvitation` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/study-groups/{studyGroup}` | `api.study-groups.show` | `Api/StudyGroupController@show` | `api` `web` `auth` `active` `verified` `2fa` |
| PUT | `/api/study-groups/{studyGroup}` | `api.study-groups.update` | `Api/StudyGroupController@update` | `api` `web` `auth` `active` `verified` `2fa` |
| DELETE | `/api/study-groups/{studyGroup}` | `api.study-groups.destroy` | `Api/StudyGroupController@destroy` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/invitations/{invitation}/cancel` | `api.study-groups.invitations.cancel` | `Api/StudyGroupController@cancelInvitation` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/invite` | `api.study-groups.invite` | `Api/StudyGroupController@invite` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/join` | `api.study-groups.join` | `Api/StudyGroupController@join` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/leave` | `api.study-groups.leave` | `Api/StudyGroupController@leave` | `api` `web` `auth` `active` `verified` `2fa` |
| DELETE | `/api/study-groups/{studyGroup}/members/{user}` | `api.study-groups.members.remove` | `Api/StudyGroupController@removeMember` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/messages` | `api.study-groups.messages.store` | `Api/StudyGroupController@storeMessage` | `api` `web` `auth` `active` `verified` `2fa` |
| POST | `/api/study-groups/{studyGroup}/messages/{message}/recall` | `api.study-groups.messages.recall` | `Api/StudyGroupController@recallMessage` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/study-groups/{studyGroup}/search-users` | `api.study-groups.search-users` | `Api/StudyGroupController@searchUsers` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/video/hls/{lesson}/enc.key` | `video.hls.key` | `Web/Student/VideoPlayerController@key` | `api` `throttle:300,1` |
| GET | `/api/video/hls/{lesson}/master.m3u8` | `video.hls.master` | `Web/Student/VideoPlayerController@playlist` | `api` `throttle:300,1` |
| GET | `/api/video/hls/{lesson}/playlist.m3u8` | `video.hls.playlist` | `Web/Student/VideoPlayerController@playlist` | `api` `throttle:300,1` |
| GET | `/api/video/hls/{lesson}/{segment}` | `video.hls.segment` | `Web/Student/VideoPlayerController@segment` | `api` `throttle:300,1` |
| POST | `/api/video/{lesson}/progress` | `video.progress` | `Web/Student/VideoPlayerController@updateProgress` | `api` `web` `auth` `active` `verified` `2fa` `throttle:20,1` |
| GET | `/api/video/{lesson}/progress` | `video.progress.get` | `Web/Student/VideoPlayerController@getProgress` | `api` `web` `auth` `active` `verified` `2fa` |
| GET | `/api/video/{lesson}/token` | `video.token` | `Web/Student/VideoPlayerController@getToken` | `api` `web` `auth` `active` `verified` `2fa` `throttle:20,1` |

## Các đường dẫn khác (68)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/` | — | `Web/HomeController@index` | `web` |
| GET | `/auth/availability` | `auth.availability` | `Web/AuthController@availability` | `web` `throttle:30,1` |
| GET | `/auth/{provider}/callback` | `social.callback` | `Web/SocialAuthController@callback` | `web` `guest` |
| GET | `/auth/{provider}/redirect` | `social.redirect` | `Web/SocialAuthController@redirect` | `web` `guest` |
| GET, POST | `/broadcasting/auth` | — | `Illuminate/Broadcasting/BroadcastController@authenticate` | `web` |
| GET, POST, PUT, PATCH, DELETE, OPTIONS | `/cart` | `cart` | `Illuminate/Routing/RedirectController` | `web` |
| GET | `/certificates/{code}` | `certificates.public` | `Web/Student/MiscController@publicCertificate` | `web` |
| GET | `/certificates/{code}/pdf` | `certificates.public.pdf` | `Web/Student/MiscController@publicCertificatePdf` | `web` |
| PUT | `/comments/{comment}` | `comments.update` | `Web/LessonCommentController@update` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/comments/{comment}` | `comments.destroy` | `Web/LessonCommentController@destroy` | `web` `auth` `active` `verified` `2fa` |
| POST | `/comments/{comment}/toggle-hide` | `comments.toggle-hide` | `Web/LessonCommentController@toggleHide` | `web` `auth` `active` `verified` `2fa` |
| GET | `/dashboard` | `dashboard` | `Closure` | `web` `auth` `active` `verified` `2fa` |
| GET | `/dieu-khoan-dang-ky` | `legal.registration-terms` | `Web/LegalDocumentController@registrationTerms` | `web` |
| GET | `/discussion-messages/{kind}/{message}/attachment` | `discussion-messages.attachment` | `Web/DiscussionController@attachment` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/discussion-replies/{reply}` | `discussions.replies.destroy` | `Web/DiscussionController@destroyReply` | `web` `auth` `active` `verified` `2fa` |
| POST | `/discussion-replies/{reply}/recall` | `discussions.replies.recall` | `Web/DiscussionController@recallReply` | `web` `auth` `active` `verified` `2fa` |
| POST | `/discussion-replies/{reply}/toggle-helpful` | `discussions.replies.toggle-helpful` | `Web/DiscussionController@toggleHelpful` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/discussions/{discussion}` | `discussions.destroy` | `Web/DiscussionController@destroyDiscussion` | `web` `auth` `active` `verified` `2fa` |
| GET | `/discussions/{discussion}/messages` | `discussions.messages` | `Web/DiscussionController@messages` | `web` `auth` `active` `verified` `2fa` |
| GET | `/discussions/{discussion}/messages/{messageKey}` | `discussions.message` | `Web/DiscussionController@message` | `web` `auth` `active` `verified` `2fa` |
| POST | `/discussions/{discussion}/read` | `discussions.read` | `Web/DiscussionController@markRead` | `web` `auth` `active` `verified` `2fa` |
| POST | `/discussions/{discussion}/recall` | `discussions.recall` | `Web/DiscussionController@recallDiscussion` | `web` `auth` `active` `verified` `2fa` |
| POST | `/discussions/{discussion}/replies` | `discussions.replies.store` | `Web/DiscussionController@storeReply` | `web` `auth` `active` `verified` `2fa` |
| POST | `/email/verification-notification` | `verification.send` | `Web/AuthController@resendVerification` | `web` `auth` `active` `throttle:5,15` |
| GET | `/email/verify` | `verification.notice` | `Web/AuthController@verificationNotice` | `web` `auth` `active` |
| POST | `/email/verify-code` | `verification.code.verify` | `Web/AuthController@verifyEmailCode` | `web` `auth` `active` `throttle:10,1` |
| GET | `/email/verify/{id}/{hash}` | `verification.verify` | `Web/AuthController@verifyEmail` | `web` `auth` `active` `signed` `throttle:6,1` |
| GET | `/favorites` | `favorites.index` | `Web/Student/WishlistController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/forgot-password` | `password.request` | `Web/AuthController@showForgotPassword` | `web` `guest` |
| POST | `/forgot-password` | `password.email` | `Web/AuthController@sendResetLink` | `web` `guest` `throttle:10,1` |
| GET | `/home` | `home` | `Web/HomeController@index` | `web` |
| GET | `/instructors` | `instructors.index` | `Web/InstructorController@index` | `web` |
| GET | `/instructors/{user}` | `instructors.show` | `Web/InstructorController@show` | `web` |
| GET | `/leaderboard` | `leaderboard` | `Web/LeaderboardController@index` | `web` |
| GET | `/learning-paths` | `learning-paths.index` | `Web/LearningPathController@index` | `web` |
| POST | `/learning-paths/ai/chat` | `learning-paths.ai.chat` | `Web/LearningPathAiController@chat` | `web` |
| GET | `/learning-paths/ai/conversation` | `learning-paths.ai.conversation` | `Web/LearningPathAiController@getConversation` | `web` |
| POST | `/learning-paths/ai/reset` | `learning-paths.ai.reset` | `Web/LearningPathAiController@reset` | `web` |
| GET | `/learning-paths/{slug}` | `learning-paths.show` | `Web/LearningPathController@show` | `web` |
| PATCH | `/lesson-notes/{lessonNote}` | `lesson-notes.update` | `Web/Student/LessonNoteController@update` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:30,1` |
| DELETE | `/lesson-notes/{lessonNote}` | `lesson-notes.destroy` | `Web/Student/LessonNoteController@destroy` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:30,1` |
| GET | `/lessons/{lesson}/comments` | `lessons.comments.index` | `Web/LessonCommentController@index` | `web` `auth` `active` `verified` `2fa` |
| POST | `/lessons/{lesson}/comments` | `lessons.comments.store` | `Web/LessonCommentController@store` | `web` `auth` `active` `verified` `2fa` |
| GET | `/login` | `login` | `Web/AuthController@showLogin` | `web` `guest` |
| POST | `/login` | — | `Web/AuthController@login` | `web` `guest` `throttle:5,1` |
| POST | `/logout` | `logout` | `Web/AuthController@logout` | `web` `auth` |
| GET | `/messenger/conversations` | `messenger.conversations.index` | `Web/MessengerController@index` | `web` `auth` `active` `verified` `2fa` |
| GET | `/my-courses` | `my-courses` | `Web/Student/CourseController@index` | `web` `auth` `active` `verified` `2fa` |
| GET | `/notifications` | `notifications.index` | `Web/NotificationController@index` | `web` `auth` `active` `verified` `2fa` |
| POST | `/notifications/read-all` | `notifications.read-all` | `Web/NotificationController@markAllAsRead` | `web` `auth` `active` `verified` `2fa` |
| POST | `/notifications/{notification}/read` | `notifications.read` | `Web/NotificationController@markAsRead` | `web` `auth` `active` `verified` `2fa` |
| GET | `/pages/academy` | `pages.academy` | `Web/PageController@academy` | `web` |
| GET | `/pages/career-accelerator` | `pages.career-accelerator` | `Web/PageController@careerAccelerator` | `web` |
| GET | `/pages/corporate-training` | `pages.corporate-training` | `Web/PageController@corporateTraining` | `web` |
| GET | `/pages/faq` | `pages.faq` | `Web/PageController@faq` | `web` |
| GET | `/pages/innovation-lab` | `pages.innovation-lab` | `Web/PageController@innovationLab` | `web` |
| GET | `/register` | `register` | `Web/AuthController@showRegister` | `web` `guest` |
| GET | `/register/{role}` | `register.role` | `Web/AuthController@showRegisterRole` | `web` `guest` |
| POST | `/register/{role}` | — | `Web/AuthController@register` | `web` `guest` `throttle:6,1` |
| POST | `/reset-password` | `password.update` | `Web/AuthController@resetPassword` | `web` |
| GET | `/reset-password/{token}` | `password.reset` | `Web/AuthController@showResetPassword` | `web` |
| POST | `/reviews/{review}/helpful` | `reviews.helpful.toggle` | `Web/ReviewHelpfulController@toggle` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` |
| GET | `/storage/{path}` | `storage.local` | `Closure` | — |
| PUT | `/storage/{path}` | `storage.local.upload` | `Closure` | — |
| GET | `/two-factor-challenge` | `two-factor.challenge` | `Web/AuthController@showTwoFactorChallenge` | `web` `auth` `active` `verified` |
| POST | `/two-factor-challenge` | `two-factor.verify` | `Web/AuthController@verifyTwoFactor` | `web` `auth` `active` `verified` `throttle:6,1` |
| POST | `/two-factor-challenge/resend` | `two-factor.resend` | `Web/AuthController@resendTwoFactor` | `web` `auth` `active` `verified` `throttle:3,1` |
| GET | `/up` | — | `Closure` | — |

## courses (29)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/courses` | `courses.index` | `Web/CourseController@index` | `web` |
| GET | `/courses/category/{category:slug}` | `courses.category` | `Web/CourseController@category` | `web` |
| GET | `/courses/suggestions` | `courses.suggestions` | `Web/CourseController@suggestions` | `web` `throttle:30,1` |
| POST | `/courses/{course}/enroll` | `courses.enroll` | `Web/CourseController@enroll` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/favorite` | `courses.favorite.store` | `Web/Student/MiscController@storeFavorite` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/courses/{course}/favorite` | `courses.favorite.destroy` | `Web/Student/MiscController@destroyFavorite` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/courses/{course}/lessons/{lesson}` | `courses.lessons.show` | `Web/CourseController@lesson` | `web` |
| POST | `/courses/{course}/lessons/{lesson}/ai-chat` | `courses.lessons.ai-chat` | `Web/Student/LessonAiController@chat` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` |
| GET | `/courses/{course}/lessons/{lesson}/ai-chat` | `courses.lessons.ai-chat.history` | `Web/Student/LessonAiController@history` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` `throttle:30,1` |
| POST | `/courses/{course}/lessons/{lesson}/ai-explain` | `courses.lessons.ai-explain` | `Web/Student/LessonAiController@explain` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` `throttle:10,1` |
| GET | `/courses/{course}/lessons/{lesson}/ai-summary` | `courses.lessons.ai-summary` | `Web/Student/LessonAiController@summary` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` `throttle:6,1` |
| GET | `/courses/{course}/lessons/{lesson}/assignment/download` | `courses.lessons.assignment.download` | `Web/Student/AssignmentController@download` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/assignment/retry` | `courses.lessons.assignment.retry` | `Web/Student/AssignmentController@retry` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/assignment/submit` | `courses.lessons.assignment.submit` | `Web/Student/AssignmentController@submit` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/discussions` | `courses.lessons.discussions.store` | `Web/DiscussionController@store` | `web` `auth` `active` `verified` `2fa` |
| GET | `/courses/{course}/lessons/{lesson}/notes` | `courses.lessons.notes.index` | `Web/Student/LessonNoteController@index` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:30,1` |
| POST | `/courses/{course}/lessons/{lesson}/notes` | `courses.lessons.notes.store` | `Web/Student/LessonNoteController@store` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:30,1` |
| POST | `/courses/{course}/lessons/{lesson}/progress` | `courses.lessons.progress` | `Web/CourseController@updateLessonProgress` | `web` `auth` `active` `verified` `2fa` |
| GET | `/courses/{course}/lessons/{lesson}/quiz/attempts/{attempt}` | `courses.lessons.quiz.attempts.show` | `Web/Student/QuizController@reviewAttempt` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/attempts/{attempt}/focus-violation` | `courses.lessons.quiz.focus-violation` | `Web/Student/QuizController@recordFocusViolation` | `web` `auth` `active` `verified` `2fa` `throttle:20,1` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/request-attempt` | `courses.lessons.quiz.request-attempt` | `Web/Student/QuizController@requestAttempt` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/save-progress` | `courses.lessons.quiz.save-progress` | `Web/Student/QuizController@saveProgress` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/start` | `courses.lessons.quiz.start` | `Web/Student/QuizController@start` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/submit` | `courses.lessons.quiz.submit` | `Web/Student/QuizController@submitAjax` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/lessons/{lesson}/quiz/terminate` | `courses.lessons.quiz.terminate` | `Web/Student/QuizController@terminate` | `web` `auth` `active` `verified` `2fa` |
| POST | `/courses/{course}/reviews` | `courses.reviews.store` | `Web/ReviewController@store` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:6,1` |
| PUT | `/courses/{course}/reviews/{review}` | `courses.reviews.update` | `Web/ReviewController@update` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:6,1` |
| DELETE | `/courses/{course}/reviews/{review}` | `courses.reviews.destroy` | `Web/ReviewController@destroy` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:6,1` |
| GET | `/courses/{slug}` | `courses.show` | `Web/CourseController@show` | `web` |

## instructor (113)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| POST | `/instructor/certificates/upload` | `instructor.certificates.upload` | `Web/Instructor/InstructorProfileController@uploadDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| DELETE | `/instructor/certificates/{certificate}` | `instructor.certificates.delete` | `Web/Instructor/InstructorProfileController@deleteDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| PATCH | `/instructor/certificates/{certificate}` | `instructor.certificates.replace` | `Web/Instructor/InstructorProfileController@replaceDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| GET | `/instructor/certificates/{certificate}/view` | `instructor.certificates.view` | `Web/Instructor/InstructorProfileController@viewDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| POST | `/instructor/chapters/{chapter}/lessons` | `instructor.chapters.lessons.store` | `Web/Instructor/CourseController@addLesson` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/comments` | `instructor.comments.index` | `Web/Instructor/LessonCommentController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/comments/{comment}` | `instructor.comments.show` | `Web/Instructor/LessonCommentController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/coupons` | `instructor.coupons.index` | `Web/Instructor/CouponController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/coupons` | `instructor.coupons.store` | `Web/Instructor/CouponController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/coupons/create` | `instructor.coupons.create` | `Web/Instructor/CouponController@create` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/coupons/{coupon}` | `instructor.coupons.show` | `Web/Instructor/CouponController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT, PATCH | `/instructor/coupons/{coupon}` | `instructor.coupons.update` | `Web/Instructor/CouponController@update` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/coupons/{coupon}` | `instructor.coupons.destroy` | `Web/Instructor/CouponController@destroy` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/coupons/{coupon}/edit` | `instructor.coupons.edit` | `Web/Instructor/CouponController@edit` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/coupons/{coupon}/toggle-status` | `instructor.coupons.toggle-status` | `Web/Instructor/CouponController@toggleStatus` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses` | `instructor.courses.index` | `Web/Instructor/CourseController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses` | `instructor.courses.store` | `Web/Instructor/CourseController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/create` | `instructor.courses.create` | `Web/Instructor/CourseController@create` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/import` | `instructor.courses.full-import.create` | `Web/Instructor/FullCourseImportController@create` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/import/confirm` | `instructor.courses.full-import.confirm` | `Web/Instructor/FullCourseImportController@confirm` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/import/preview` | `instructor.courses.full-import.preview` | `Web/Instructor/FullCourseImportController@preview` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/import/previews/{batch}` | `instructor.courses.full-import.show` | `Web/Instructor/FullCourseImportController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/import/template` | `instructor.courses.full-import.template` | `Web/Instructor/FullCourseImportController@downloadTemplate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}` | `instructor.courses.show` | `Web/Instructor/CourseController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/courses/{course}` | `instructor.courses.update` | `Web/Instructor/CourseController@update` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/courses/{course}` | `instructor.courses.destroy` | `Web/Instructor/CourseController@destroy` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/archive` | `instructor.courses.archive` | `Web/Instructor/CourseController@archive` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/chapters` | `instructor.courses.chapters.store` | `Web/Instructor/CourseController@addChapter` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/courses/{course}/content-updates/{contentUpdate}` | `instructor.courses.content-updates.update` | `Web/Instructor/CurriculumController@updateContentUpdate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/courses/{course}/content-updates/{contentUpdate}` | `instructor.courses.content-updates.destroy` | `Web/Instructor/CurriculumController@destroyContentUpdate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/content-updates/{contentUpdate}/revise` | `instructor.courses.content-updates.revise` | `Web/Instructor/CurriculumController@reviseRejectedContentUpdate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/curriculum` | `instructor.courses.curriculum` | `Web/Instructor/CurriculumController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/edit` | `instructor.courses.edit` | `Web/Instructor/CourseController@edit` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/hls-status` | `instructor.courses.hls-status` | `Web/Instructor/CurriculumController@getHlsStatus` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/lessons/import/template` | `instructor.courses.lessons.import.template` | `Web/Instructor/LessonImportController@downloadTemplate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/courses/{course}/lessons/{lesson}` | `instructor.courses.lessons.update` | `Web/Instructor/CurriculumController@updateLesson` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/courses/{course}/lessons/{lesson}` | `instructor.courses.lessons.destroy` | `Web/Instructor/CurriculumController@destroyLesson` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/lessons/{lesson}/quiz` | `instructor.courses.lessons.quiz.show` | `Web/Instructor/QuizController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/lessons/{lesson}/quiz` | `instructor.courses.lessons.quiz.store` | `Web/Instructor/QuizController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/s3/multipart/abort` | `instructor.courses.s3.multipart.abort` | `Web/Instructor/S3MultipartUploadController@abort` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/s3/multipart/batch-sign` | `instructor.courses.s3.multipart.batch-sign` | `Web/Instructor/S3MultipartUploadController@batchSignParts` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/s3/multipart/complete` | `instructor.courses.s3.multipart.complete` | `Web/Instructor/S3MultipartUploadController@complete` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/s3/multipart/create` | `instructor.courses.s3.multipart.create` | `Web/Instructor/S3MultipartUploadController@create` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/s3/multipart/sign-part` | `instructor.courses.s3.multipart.sign-part` | `Web/Instructor/S3MultipartUploadController@getPartUrl` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/sections` | `instructor.courses.sections.store` | `Web/Instructor/CurriculumController@storeSection` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/courses/{course}/sections/{section}` | `instructor.courses.sections.update` | `Web/Instructor/CurriculumController@updateSection` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/courses/{course}/sections/{section}` | `instructor.courses.sections.destroy` | `Web/Instructor/CurriculumController@destroySection` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/sections/{section}/lessons` | `instructor.courses.sections.lessons.store` | `Web/Instructor/CurriculumController@storeLesson` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/sections/{section}/lessons` | `instructor.` | `Closure` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/sections/{section}/lessons/import/confirm` | `instructor.courses.lessons.import.confirm` | `Web/Instructor/LessonImportController@confirm` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/sections/{section}/lessons/import/preview` | `instructor.courses.lessons.import.preview` | `Web/Instructor/LessonImportController@preview` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/students` | `instructor.courses.students` | `Web/Instructor/CourseController@students` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/students/export` | `instructor.courses.students.export` | `Web/Instructor/CourseController@exportStudents` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/students/{student}` | `instructor.courses.students.detail` | `Web/Instructor/CourseController@studentDetail` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/students/{student}/notify` | `instructor.courses.students.notify` | `Web/Instructor/CourseController@sendNotification` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/students/{student}/quizzes/{quiz}/attempts/{attempt}` | `instructor.courses.students.quiz-attempt` | `Web/Instructor/CourseController@studentQuizAttempt` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/submit` | `instructor.courses.submit.page` | `Web/Instructor/CourseController@submitPage` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/submit` | `instructor.courses.submit` | `Web/Instructor/CourseController@submit` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/toggle-featured` | `instructor.courses.toggle-featured` | `Web/Instructor/CourseController@toggleFeatured` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/versions` | `instructor.courses.versions.index` | `Web/Instructor/ContentVersionHistoryController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/versions/{type}/{version}` | `instructor.courses.versions.show` | `Web/Instructor/ContentVersionHistoryController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/versions/{type}/{version}/compare` | `instructor.courses.versions.compare` | `Web/Instructor/ContentVersionHistoryController@compare` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/courses/{course}/versions/{type}/{version}/rollback` | `instructor.courses.versions.rollback.confirm` | `Web/Instructor/ContentVersionHistoryController@confirmRollback` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/courses/{course}/versions/{type}/{version}/rollback` | `instructor.courses.versions.rollback.store` | `Web/Instructor/ContentVersionHistoryController@storeRollback` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/dashboard` | `instructor.dashboard` | `Web/Instructor/DashboardController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/discussions` | `instructor.discussions.index` | `Web/Instructor/DiscussionController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/discussions/{discussion}` | `instructor.discussions.show` | `Web/Instructor/DiscussionController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/learning-paths` | `instructor.learning-paths.index` | `Web/Instructor/LearningPathController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/learning-paths` | `instructor.learning-paths.store` | `Web/Instructor/LearningPathController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/learning-paths/create` | `instructor.learning-paths.create` | `Web/Instructor/LearningPathController@create` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/learning-paths/{learning_path}` | `instructor.learning-paths.show` | `Web/Instructor/LearningPathController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT, PATCH | `/instructor/learning-paths/{learning_path}` | `instructor.learning-paths.update` | `Web/Instructor/LearningPathController@update` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/learning-paths/{learning_path}` | `instructor.learning-paths.destroy` | `Web/Instructor/LearningPathController@destroy` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/learning-paths/{learning_path}/edit` | `instructor.learning-paths.edit` | `Web/Instructor/LearningPathController@edit` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/pending` | `instructor.pending` | `Web/InstructorPendingController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| GET | `/instructor/profile` | `instructor.profile` | `Web/Instructor/InstructorProfileController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| PUT | `/instructor/profile` | `instructor.profile.update` | `Web/Instructor/InstructorProfileController@update` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| POST | `/instructor/profile/documents` | `instructor.profile.documents.upload` | `Web/Instructor/InstructorProfileController@uploadDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| DELETE | `/instructor/profile/documents/{certificate}` | `instructor.profile.documents.delete` | `Web/Instructor/InstructorProfileController@deleteDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| PATCH | `/instructor/profile/documents/{certificate}` | `instructor.profile.documents.replace` | `Web/Instructor/InstructorProfileController@replaceDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| PUT | `/instructor/profile/documents/{certificate}/url` | `instructor.profile.documents.url.update` | `Web/Instructor/InstructorProfileController@updateDocumentUrl` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| GET | `/instructor/profile/documents/{certificate}/view` | `instructor.profile.documents.view` | `Web/Instructor/InstructorProfileController@viewDocument` | `web` `auth` `active` `verified` `2fa` `role:instructor` |
| POST | `/instructor/profile/request-reactivation` | `instructor.profile.request-reactivation` | `Web/Instructor/InstructorProfileController@requestReactivation` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| POST | `/instructor/profile/submit-review` | `instructor.profile.submit-review` | `Web/Instructor/InstructorProfileController@submitForReview` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| POST | `/instructor/profile/teaching-fields/{teachingField}/submit-review` | `instructor.profile.teaching-fields.submit-review` | `Web/Instructor/InstructorProfileController@submitTeachingFieldForReview` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| POST | `/instructor/profile/teaching-fields/{teachingField}/submit-supplement` | `instructor.profile.teaching-fields.submit-supplement` | `Web/Instructor/InstructorProfileController@submitTeachingFieldSupplement` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| PUT | `/instructor/quiz-answers/{answer}` | `instructor.quiz-answers.update` | `Web/Instructor/QuizController@updateAnswer` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/quiz-answers/{answer}` | `instructor.quiz-answers.destroy` | `Web/Instructor/QuizController@destroyAnswer` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/quiz-attempt-requests` | `instructor.quiz-attempt-requests.index` | `Web/Instructor/QuizAttemptRequestController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quiz-attempt-requests/{attemptRequest}/approve` | `instructor.quiz-attempt-requests.approve` | `Web/Instructor/QuizAttemptRequestController@approve` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quiz-attempt-requests/{attemptRequest}/reject` | `instructor.quiz-attempt-requests.reject` | `Web/Instructor/QuizAttemptRequestController@reject` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/quiz-questions/{question}` | `instructor.quiz-questions.update` | `Web/Instructor/QuizController@updateQuestion` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| DELETE | `/instructor/quiz-questions/{question}` | `instructor.quiz-questions.destroy` | `Web/Instructor/QuizController@destroyQuestion` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quiz-questions/{question}/answers` | `instructor.quiz-questions.answers.store` | `Web/Instructor/QuizController@storeAnswer` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/quiz-questions/{question}/answers` | `instructor.quiz-questions.answers.update` | `Web/Instructor/QuizController@updateAnswers` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quiz-version-questions/{mapping}/invalidations` | `instructor.quiz-version-questions.invalidations.store` | `Web/Instructor/QuizQuestionInvalidationController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/quizzes/questions/sample-template` | `instructor.quizzes.questions.sample-template` | `Web/Instructor/QuizController@downloadSampleTemplate` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quizzes/{quiz}/import-questions` | `instructor.quizzes.questions.import` | `Web/Instructor/QuizController@importQuestions` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/quizzes/{quiz}/questions` | `instructor.quizzes.questions.store` | `Web/Instructor/QuizController@storeQuestion` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/replies/{review}` | `instructor.replies.update` | `Web/Instructor/ReviewReplyController@update` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` `throttle:12,1` |
| DELETE | `/instructor/replies/{review}` | `instructor.replies.destroy` | `Web/Instructor/ReviewReplyController@destroy` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/resubmit` | `instructor.resubmit` | `Web/InstructorPendingController@resubmit` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| GET | `/instructor/revenue` | `instructor.revenue` | `Web/Instructor/CourseController@revenue` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/reviews` | `instructor.reviews.index` | `Web/Instructor/ReviewController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/reviews/{review}/reply` | `instructor.reviews.reply` | `Web/Instructor/ReviewReplyController@store` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` `throttle:12,1` |
| GET | `/instructor/submissions` | `instructor.submissions.index` | `Web/Instructor/SubmissionController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| GET | `/instructor/submissions/{submission}` | `instructor.submissions.show` | `Web/Instructor/SubmissionController@show` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/submissions/{submission}/grade` | `instructor.submissions.grade` | `Web/Instructor/SubmissionController@grade` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/submissions/{submission}/grant-retry` | `instructor.submissions.grant-retry` | `Web/Instructor/SubmissionController@grantRetry` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| POST | `/instructor/submit-review` | `instructor.submit-review` | `Web/Instructor/InstructorProfileController@submitForReview` | `web` `auth` `active` `verified` `2fa` `role:instructor` `throttle:5,1` |
| GET | `/instructor/wallet` | `instructor.wallet.index` | `Web/Instructor/WalletController@index` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` |
| PUT | `/instructor/wallet/bank-details` | `instructor.wallet.bank-details.update` | `Web/Instructor/WalletController@updateBankDetails` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` `throttle:5,1` |
| POST | `/instructor/wallet/withdraw` | `instructor.wallet.withdraw` | `Web/Instructor/WalletController@requestWithdrawal` | `web` `auth` `active` `verified` `2fa` `role:instructor` `approved.instructor` `throttle:5,1` |

## learn (4)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/learn/{course:slug}/lessons/{lesson}/quiz` | `learn.lessons.quiz.show` | `Web/Student/QuizController@show` | `web` `2fa` |
| GET | `/learn/{course:slug}/lessons/{lesson}/quiz-attempts/{attempt}/result` | `learn.lessons.quiz.result` | `Web/Student/QuizController@result` | `web` `auth` `active` `verified` `2fa` |
| GET | `/learn/{course:slug}/lessons/{lesson}/quiz/attempts/{attempt}` | `learn.lessons.quiz.attempts.show` | `Web/Student/QuizController@reviewAttempt` | `web` `auth` `active` `verified` `2fa` |
| POST | `/learn/{course:slug}/lessons/{lesson}/quiz/submit` | `learn.lessons.quiz.submit` | `Web/Student/QuizController@submit` | `web` `auth` `active` `verified` `2fa` |

## payments (3)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| POST | `/payments/momo/ipn` | `payments.momo.ipn` | `Web/PaymentController@momoIpn` | `web` |
| GET | `/payments/momo/return` | `payments.momo.return` | `Web/PaymentController@momoReturn` | `web` |
| POST | `/payments/payos/ipn` | `payments.payos.ipn` | `Web/PaymentController@payosIpn` | `web` |

## profile (8)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/profile` | `profile.show` | `Web/ProfileController@show` | `web` `auth` `active` `verified` `2fa` |
| PUT | `/profile` | `profile.update` | `Web/ProfileController@update` | `web` `auth` `active` `verified` `2fa` |
| PUT | `/profile/email` | `profile.email.update` | `Web/ProfileController@updateEmail` | `web` `auth` `active` `verified` `2fa` |
| PUT | `/profile/password` | `profile.password.update` | `Web/ProfileController@updatePassword` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/profile/sessions/others` | `profile.sessions.destroy-others` | `Web/ProfileController@destroyOtherSessions` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/profile/two-factor` | `profile.two-factor.disable` | `Web/ProfileController@disableTwoFactor` | `web` `auth` `active` `verified` `2fa` |
| POST | `/profile/two-factor/enable` | `profile.two-factor.enable` | `Web/ProfileController@enableTwoFactor` | `web` `auth` `active` `verified` `2fa` `throttle:6,1` |
| POST | `/profile/two-factor/send` | `profile.two-factor.send` | `Web/ProfileController@sendTwoFactorCode` | `web` `auth` `active` `verified` `2fa` `throttle:3,1` |

## student (43)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/student/assignments` | `student.assignments.index` | `Web/Student/AssignmentController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/cart` | `student.cart` | `Web/Student/CartController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/cart/add/{course}` | `student.cart.add` | `Web/Student/CartController@add` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/cart/buy-now/{course}` | `student.cart.buy_now` | `Web/Student/CartController@buyNow` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/cart/checkout` | `student.cart.checkout` | `Web/Student/CartController@checkout` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:10,1` |
| POST | `/student/cart/coupon/apply` | `student.cart.coupon.apply` | `Web/Student/CartController@applyCoupon` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:30,1` |
| POST | `/student/cart/move-to-wishlist/{courseId}` | `student.cart.move_to_wishlist` | `Web/Student/CartController@moveToWishlist` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/student/cart/remove-ajax/{courseId}` | `student.cart.remove_ajax` | `Web/Student/CartController@removeAjax` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/student/cart/remove/{courseId}` | `student.cart.remove` | `Web/Student/CartController@remove` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/certificates` | `student.certificates` | `Web/Student/CertificateController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/certificates/{certificate}/pdf` | `student.certificates.pdf` | `Web/Student/CertificateController@pdf` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/checkout/mock-gateway/{order_code}` | `student.checkout.mock_gateway` | `Web/Student/CartController@mockGateway` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/checkout/{order_code}/apply-coupon` | `student.checkout.apply_coupon` | `Web/Student/CartController@applyCouponToOrder` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:20,1` |
| GET | `/student/checkout/{order_code}/failed` | `student.checkout.failed` | `Web/Student/CartController@failedPage` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/checkout/{order_code}/pay` | `student.checkout.pay` | `Web/Student/CartController@showPaymentPage` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/checkout/{order_code}/pay` | `student.checkout.process_payment` | `Web/Student/CartController@processPayment` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:checkout-payment` |
| DELETE | `/student/checkout/{order_code}/remove-coupon` | `student.checkout.remove_coupon` | `Web/Student/CartController@removeCouponFromOrder` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:20,1` |
| POST | `/student/checkout/{order_code}/simulate` | `student.checkout.simulate` | `Web/Student/CartController@simulatePayment` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:10,1` |
| GET | `/student/checkout/{order_code}/status` | `student.checkout.status` | `Web/Student/CartController@checkStatus` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/checkout/{order_code}/success` | `student.checkout.success` | `Web/Student/CartController@successPage` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/courses` | `student.courses` | `Web/Student/CourseController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/dashboard` | `student.dashboard` | `Web/Student/DashboardController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/lesson-notes` | `student.lesson-notes.index` | `Web/Student/LessonNoteLibraryController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/orders` | `student.orders` | `Web/Student/OrderController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/orders/{order}` | `student.orders.show` | `Web/Student/OrderController@show` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/student/orders/{order}` | `student.orders.cancel` | `Web/Student/OrderController@cancel` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:10,1` |
| POST | `/student/orders/{order}/refund` | `student.orders.refund` | `Web/Student/RefundController@store` | `web` `auth` `active` `verified` `2fa` `role:student` `throttle:5,1` |
| GET | `/student/profile` | `student.profile` | `Web/Student/ProfileController@edit` | `web` `auth` `active` `verified` `2fa` `role:student` |
| PUT | `/student/profile` | `student.profile.update` | `Web/Student/ProfileController@update` | `web` `auth` `active` `verified` `2fa` `role:student` |
| PUT | `/student/profile/email` | `student.profile.email.update` | `Web/Student/SecurityController@updateEmail` | `web` `auth` `active` `verified` `2fa` `role:student` |
| PUT | `/student/profile/password` | `student.profile.password.update` | `Web/Student/SecurityController@updatePassword` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/profile/security` | `student.profile.security` | `Web/Student/SecurityController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/recently-viewed` | `student.recently-viewed` | `Web/Student/RecentlyViewedCourseController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/recently-viewed-courses` | `student.recently-viewed.index` | `Web/Student/RecentlyViewedCourseController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/student/recently-viewed-courses` | `student.recently-viewed.clear` | `Web/Student/RecentlyViewedCourseController@clear` | `web` `auth` `active` `verified` `2fa` `role:student` |
| DELETE | `/student/recently-viewed-courses/{recentlyViewedCourse}` | `student.recently-viewed.destroy` | `Web/Student/RecentlyViewedCourseController@destroy` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/reviews` | `student.reviews.index` | `Web/Student/ReviewController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/study-groups` | `student.study-groups.index` | `Web/Student/StudyGroupController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/study-groups/{studyGroup}` | `student.study-groups.show` | `Web/Student/StudyGroupController@show` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/vouchers` | `student.vouchers.index` | `Web/Student/VoucherController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/vouchers/{coupon}` | `student.vouchers.show` | `Web/Student/VoucherController@show` | `web` `auth` `active` `verified` `2fa` `role:student` |
| GET | `/student/wishlist` | `student.wishlist` | `Web/Student/WishlistController@index` | `web` `auth` `active` `verified` `2fa` `role:student` |
| POST | `/student/wishlist/{courseId}` | `student.wishlist.toggle` | `Web/Student/MiscController@toggleWishlist` | `web` `auth` `active` `verified` `2fa` `role:student` |

## study-groups (17)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/study-groups` | `study-groups.index` | `Api/StudyGroupController@index` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups` | `study-groups.store` | `Api/StudyGroupController@store` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/invitations/{invitation}/accept` | `study-groups.invitations.accept` | `Api/StudyGroupController@acceptInvitation` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/invitations/{invitation}/reject` | `study-groups.invitations.reject` | `Api/StudyGroupController@rejectInvitation` | `web` `auth` `active` `verified` `2fa` |
| GET | `/study-groups/{studyGroup}` | `study-groups.show` | `Api/StudyGroupController@show` | `web` `auth` `active` `verified` `2fa` |
| PUT | `/study-groups/{studyGroup}` | `study-groups.update` | `Api/StudyGroupController@update` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/study-groups/{studyGroup}` | `study-groups.destroy` | `Api/StudyGroupController@destroy` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/invitations/{invitation}/cancel` | `study-groups.invitations.cancel` | `Api/StudyGroupController@cancelInvitation` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/invite` | `study-groups.invite` | `Api/StudyGroupController@invite` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/join` | `study-groups.join` | `Api/StudyGroupController@join` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/leave` | `study-groups.leave` | `Api/StudyGroupController@leave` | `web` `auth` `active` `verified` `2fa` |
| GET | `/study-groups/{studyGroup}/members` | `study-groups.members` | `Api/StudyGroupController@members` | `web` `auth` `active` `verified` `2fa` |
| DELETE | `/study-groups/{studyGroup}/members/{user}` | `study-groups.members.remove` | `Api/StudyGroupController@removeMember` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/messages` | `study-groups.messages.store` | `Api/StudyGroupController@storeMessage` | `web` `auth` `active` `verified` `2fa` |
| GET | `/study-groups/{studyGroup}/messages/{message}/file` | `study-groups.messages.download` | `Api/StudyGroupController@downloadFile` | `web` `auth` `active` `verified` `2fa` |
| POST | `/study-groups/{studyGroup}/messages/{message}/recall` | `study-groups.messages.recall` | `Api/StudyGroupController@recallMessage` | `web` `auth` `active` `verified` `2fa` |
| GET | `/study-groups/{studyGroup}/search-users` | `study-groups.search-users` | `Api/StudyGroupController@searchUsers` | `web` `auth` `active` `verified` `2fa` |

## support (8)

| HTTP | Đường dẫn | Tên | Xử lý | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/support/tickets` | `support.tickets.index` | `Web/SupportTicketController@index` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| POST | `/support/tickets` | `support.tickets.store` | `Web/SupportTicketController@store` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` `throttle:10,1` |
| GET | `/support/tickets/create` | `support.tickets.create` | `Web/SupportTicketController@create` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| GET | `/support/tickets/{ticket}` | `support.tickets.show` | `Web/SupportTicketController@show` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| GET | `/support/tickets/{ticket}/attachments/{attachment}` | `support.tickets.attachments.download` | `Web/SupportTicketController@downloadAttachment` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| POST | `/support/tickets/{ticket}/close` | `support.tickets.close` | `Web/SupportTicketController@close` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| POST | `/support/tickets/{ticket}/reopen` | `support.tickets.reopen` | `Web/SupportTicketController@reopen` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` |
| POST | `/support/tickets/{ticket}/replies` | `support.tickets.reply` | `Web/SupportTicketController@reply` | `web` `auth` `active` `verified` `2fa` `role:student,instructor` `throttle:20,1` |
