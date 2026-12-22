<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\UserCoupon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'all' => 'Tất cả', 'active' => 'Còn hiệu lực', 'upcoming' => 'Sắp có hiệu lực',
            'used' => 'Đã sử dụng', 'expired' => 'Hết hạn', 'unavailable' => 'Không khả dụng',
        ];
        $status = $request->query('status');
        $status = is_string($status) && isset($filters[$status]) ? $status : 'active';
        $userId = $request->user()->id;

        $allCoupons = UserCoupon::query()
            ->where('user_id', $userId)
            ->whereHas('coupon')
            ->with([
                'coupon' => fn ($query) => $query->withExists([
                    'orders as used_by_student' => fn ($orders) => $orders->where('user_id', $userId)->where('status', 'paid'),
                ]),
                'coupon.instructor:id,name',
                'coupon.course:id,title',
            ])
            ->latest('saved_at')
            ->latest('id')
            ->get()
            ->each(function (UserCoupon $item): void {
                $coupon = $item->coupon;
                $item->computed_status = $this->status($coupon, $item->used_at !== null || $coupon->used_by_student);
                $item->scope_label = $coupon->course
                    ? 'Khóa học '.$coupon->course->title
                    : ($coupon->instructor
                        ? 'Khóa học của '.$coupon->instructor->name
                        : 'Tất cả khóa học');
            });

        $counts = $allCoupons->countBy('computed_status')->all() + array_fill_keys(array_keys($filters), 0);
        $counts['all'] = $allCoupons->count();

        $userCoupons = $status === 'all'
            ? $allCoupons
            : $allCoupons->where('computed_status', $status)->values();

        return view('student.dashboard.vouchers.index', compact('userCoupons', 'counts', 'status', 'filters'));
    }

    public function show(Request $request, Coupon $coupon): View
    {
        $user = $request->user();
        $userCoupon = UserCoupon::where('user_id', $user->id)
            ->where('coupon_id', $coupon->id)
            ->first();

        $hasUsedOrder = Order::where('user_id', $user->id)
            ->where('coupon_id', $coupon->id)
            ->where('status', 'paid')
            ->exists();

        if ($coupon->is_private && ! $userCoupon && ! $hasUsedOrder) {
            abort(403, 'Bạn không có quyền truy cập mã giảm giá này.');
        }

        $coupon->load(['instructor:id,name', 'course:id,title,slug,thumbnail,price,discount_price,sale_price']);

        $isUsed = ($userCoupon && $userCoupon->used_at !== null) || $hasUsedOrder;
        $computedStatus = $this->status($coupon, $isUsed);

        $scopeLabel = $coupon->course
            ? 'Khóa học: '.$coupon->course->title
            : ($coupon->instructor
                ? 'Tất cả khóa học của giảng viên '.$coupon->instructor->name
                : 'Toàn bộ khóa học trên hệ thống');

        return view('student.dashboard.vouchers.show', compact(
            'coupon',
            'userCoupon',
            'computedStatus',
            'scopeLabel'
        ));
    }

    private function status(Coupon $coupon, bool $used): string
    {
        return match (true) {
            $used => 'used',
            $coupon->expires_at?->isPast() => 'expired',
            ! $coupon->is_active || ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) => 'unavailable',
            $coupon->starts_at?->isFuture() => 'upcoming',
            default => 'active',
        };
    }
}
