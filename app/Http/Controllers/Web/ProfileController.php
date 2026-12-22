<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\AuthService;
use App\Services\EmailVerificationService;
use App\Services\TwoFactorService;
use App\Support\MailErrorFormatter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function studentShow(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('student.profile', compact('user'));
    }

    public function show(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $sessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->get();

        $activityLogs = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->limit(12)
            ->get();

        return view('admin.profile.show', compact('user', 'sessions', 'activityLogs'));
    }

    public function update(Request $request, AuthService $authService): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_dash:ascii', 'min:3', 'max:32', 'unique:users,username,'.$user->id],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s().]{8,20}$/', 'unique:users,phone,'.$user->id],
            'bio' => ['nullable', 'string', 'max:1000'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.min' => 'Tên đăng nhập phải có ít nhất :min ký tự.',
            'username.unique' => 'Tên đăng nhập này đã tồn tại.',
            'phone.unique' => 'Số điện thoại này đã được sử dụng.',
            'avatar.image' => 'Ảnh đại diện phải là tập tin hình ảnh.',
            'avatar.max' => 'Kích thước ảnh đại diện tối đa là 2MB.',
        ]);

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            $authService->deleteAvatar($oldAvatar);
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);
        ActivityLogService::log($user->id, 'update_profile', User::class, $user->id, null, $request);

        return back()->with('success', 'Cập nhật hồ sơ thành công.');
    }

    public function updateEmail(Request $request, EmailVerificationService $emailVerificationService): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email,'.$user->id],
            'current_password' => ['required', 'current_password'],
        ], [
            'email.required' => 'Vui lòng nhập email mới.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại để xác nhận.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
        ]);

        $emailVerificationService->invalidateActiveCodes($user);

        $user->forceFill([
            'email' => $validated['email'],
            'email_verified_at' => null,
        ])->save();

        try {
            $emailVerificationService->sendCode($user);
        } catch (Throwable $exception) {
            return redirect()->route('verification.notice')
                ->with('error', 'Email đã được cập nhật nhưng chưa gửi được mã xác thực: '.MailErrorFormatter::verificationSendFailure($exception));
        }

        ActivityLogService::log($user->id, 'update_email', User::class, $user->id, ['email' => $validated['email']], $request);

        return redirect()->route('verification.notice')->with('success', 'Email đã được cập nhật. Vui lòng nhập mã xác thực gửi tới email mới.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không trùng khớp.',
            'password.min' => 'Mật khẩu mới phải có ít nhất :min ký tự.',
        ]);

        $newPassword = $validated['password'];

        $user->forceFill([
            'password' => Hash::make($newPassword),
            'password_changed_at' => now(),
            'remember_token' => Str::random(60),
        ])->save();

        Auth::logoutOtherDevices($newPassword);
        ActivityLogService::log($user->id, 'update_password', User::class, $user->id, null, $request);

        return back()->with('success', 'Mật khẩu đã được cập nhật.');
    }

    public function sendTwoFactorCode(Request $request, TwoFactorService $twoFactorService): RedirectResponse
    {
        try {
            $twoFactorService->sendCode($request->user());
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['two_factor' => 'Không thể gửi email xác thực. Vui lòng thử lại sau.'])
                ->with('active_tab', 'security');
        }

        return back()->with('success', 'Mã 2FA đã được gửi tới email của bạn.')
            ->with('active_tab', 'security')->with('two_factor_pending', true);
    }

    public function enableTwoFactor(Request $request, TwoFactorService $twoFactorService): RedirectResponse
    {
        $code = $request->input('code');
        if (! is_string($code) || ! preg_match('/^[0-9]{6}$/D', $code)
            || ! $twoFactorService->verify($request->user(), $code)) {
            return back()->withErrors(['code' => 'Mã 2FA không đúng hoặc đã hết hạn.'])
                ->with('active_tab', 'security')->with('two_factor_pending', true);
        }

        $request->user()->forceFill([
            'two_factor_enabled' => true,
            'two_factor_secret' => Hash::make($code),
        ])->save();

        $request->session()->put('two_factor_passed_at', now()->timestamp);
        ActivityLogService::log($request->user()->id, 'enable_2fa', User::class, $request->user()->id, null, $request);

        return back()->with('success', '2FA đã được bật cho tài khoản.')->with('active_tab', 'security');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validateWithBag('twoFactor', [
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
        ]);

        $request->user()->forceFill([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
        ])->save();

        ActivityLogService::log($request->user()->id, 'disable_2fa', User::class, $request->user()->id, null, $request);

        $request->session()->forget('two_factor_passed_at');

        return back()->with('success', '2FA đã được tắt.')->with('active_tab', 'security');
    }

    public function destroyOtherSessions(Request $request): RedirectResponse
    {
        DB::table('sessions')
            ->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        ActivityLogService::log($request->user()->id, 'logout_other_devices', User::class, $request->user()->id, null, $request);

        return back()->with('success', 'Đã đăng xuất các thiết bị khác.');
    }
}
