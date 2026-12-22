<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use App\Models\UserCoupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentVoucherTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_and_detail_distinguish_scheduled_disabled_exhausted_and_paid_vouchers(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $this->actingAs($user);
        $cases = [
            'NOW' => ['active', []],
            'LATER' => ['upcoming', ['starts_at' => now()->addDay()]],
            'ENDED' => ['expired', ['expires_at' => now()->subDay()]],
            'PAUSED' => ['unavailable', ['is_active' => false]],
            'LIMIT' => ['unavailable', ['max_uses' => 1, 'used_count' => 1]],
            'REDEEMED' => ['used', ['expires_at' => now()->subDay()]],
        ];
        foreach ($cases as $code => [$status, $values]) {
            $coupon = Coupon::create(['code' => $code, 'value' => 10] + $values);
            UserCoupon::create(['coupon_id' => $coupon->id, 'user_id' => $user->id]);
            if ($code === 'REDEEMED') {
                Order::create([
                    'user_id' => $user->id, 'coupon_id' => $coupon->id, 'order_code' => 'ORDER100',
                    'subtotal' => 100000, 'total_amount' => 90000, 'status' => 'paid',
                ]);
            }
            $this->get(route('student.vouchers.show', $coupon))->assertOk()->assertViewHas('computedStatus', $status);
        }
        $this->get(route('student.vouchers.index', ['status' => 'all']))->assertOk()
            ->assertViewHas('counts', fn ($counts) => $counts['all'] === 6 && $counts['unavailable'] === 2 && $counts['active'] === 1)
            ->assertViewHas('userCoupons', function ($items) use ($cases) {
                return $items->every(fn ($item) => $cases[$item->coupon->code][0] === $item->computed_status);
            });
        $this->get(route('student.vouchers.index', ['status' => 'upcoming']))->assertOk()
            ->assertSee('LATER')->assertDontSee('REDEEMED');
    }

    public function test_private_voucher_is_visible_only_to_its_recipient(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $coupon = Coupon::create(['code' => 'PRIVATE', 'value' => 10, 'is_private' => true]);
        $this->actingAs($student)->get(route('student.vouchers.show', $coupon))->assertForbidden();
        UserCoupon::create(['coupon_id' => $coupon->id, 'user_id' => $student->id]);
        $this->get(route('student.vouchers.show', $coupon))->assertOk()->assertSee('PRIVATE');
    }
}
