<?php

namespace Tests\Feature;

use App\Models\SecurityAlert;
use App\Models\TwoFactorCode;
use App\Models\User;
use App\Services\SecurityAlertService;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_manage_email_verification_for_login(): void
    {
        $password = bin2hex(random_bytes(12));
        $user = User::factory()->create(['role' => 'student', 'is_active' => true, 'password' => Hash::make($password)]);
        $page = route('student.profile.security');
        $this->actingAs($user)->get($page)->assertOk()->assertSee(route('profile.two-factor.send'));
        $this->from($page)->post(route('profile.two-factor.send'))->assertRedirect($page)->assertSessionHas('two_factor_pending');
        $this->get($page)->assertSee(route('profile.two-factor.enable'));
        $record = TwoFactorCode::where('user_id', $user->id)->sole();
        $this->post(route('profile.two-factor.enable'), ['code' => '123'])->assertSessionHasErrors('code');
        $this->get($page)->assertSee(route('profile.two-factor.enable'));
        $this->post(route('profile.two-factor.enable'), ['code' => $record->code])->assertSessionHasNoErrors()
            ->assertSessionHas('two_factor_passed_at');
        $this->assertTrue((bool) $user->refresh()->two_factor_enabled);
        $this->assertTrue((bool) $record->refresh()->is_used);
        $this->assertFalse(app(TwoFactorService::class)->verify($user, $record->code));
        $this->get($page)->assertOk()->assertSee(route('profile.two-factor.disable'));
        $this->delete(route('profile.two-factor.disable'), ['current_password' => 'wrong'])
            ->assertSessionHasErrorsIn('twoFactor', ['current_password']);
        $this->assertTrue((bool) $user->refresh()->two_factor_enabled);
        $this->delete(route('profile.two-factor.disable'), ['current_password' => $password])
            ->assertSessionHasNoErrors()->assertSessionMissing('two_factor_passed_at');
        $this->assertFalse((bool) $user->refresh()->two_factor_enabled);
    }

    public function test_web_and_api_share_the_login_challenge(): void
    {
        $user = User::factory()->create(['role' => 'student', 'is_active' => true, 'two_factor_enabled' => true]);
        $this->actingAs($user)->get(route('my-courses'))->assertRedirect(route('two-factor.challenge'));
        $this->getJson(route('user.enrollments'))->assertForbidden()->assertJsonPath('redirect', route('two-factor.challenge'));
        $this->withSession(['two_factor_passed_at' => now()->timestamp])->getJson(route('user.enrollments'))->assertOk();
    }

    public function test_login_alert_records_remain_readable_after_account_removal(): void
    {
        $user = User::factory()->create();
        app(SecurityAlertService::class)->logAlert('NEW_DEVICE', $user->id, ['source' => 'web']);
        $alert = SecurityAlert::where('user_id', $user->id)->where('type', 'NEW_DEVICE')->sole();
        $this->assertSame(['source' => 'web'], $alert->details);
        $user->forceDelete();
        $this->assertNull($alert->refresh()->user_id);
    }
}
