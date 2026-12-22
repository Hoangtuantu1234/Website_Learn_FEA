@props(['user'])

<section {{ $attributes->class('rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900') }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-bold">Xác thực hai lớp</h2>
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->two_factor_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
            {{ $user->two_factor_enabled ? 'Đang bật' : 'Đang tắt' }}
        </span>
    </div>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Khi bật tính năng này, bạn cần nhập mã gửi qua email mỗi lần đăng nhập.</p>

    @if($user->two_factor_enabled)
        <form method="POST" action="{{ route('profile.two-factor.disable') }}" class="mt-5 space-y-3">
            @csrf
            @method('DELETE')
            <label for="two-factor-password" class="block text-sm font-semibold">Mật khẩu hiện tại</label>
            <input id="two-factor-password" type="password" name="current_password" required autocomplete="current-password"
                   class="block w-full rounded-xl border border-slate-300 bg-transparent px-4 py-3 text-sm dark:border-slate-700">
            @error('current_password', 'twoFactor')<p role="alert" class="text-sm text-rose-600">{{ $message }}</p>@enderror
            <button type="submit" class="rounded-xl bg-rose-700 px-5 py-3 text-sm font-bold text-white hover:bg-rose-800">Tắt 2FA</button>
        </form>
    @else
        @php $pending = session('two_factor_pending') || $errors->has('code'); @endphp
        <form method="POST" action="{{ route('profile.two-factor.send') }}" class="mt-5">
            @csrf
            <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">
                {{ $pending ? 'Gửi lại mã' : 'Gửi mã bật 2FA' }}
            </button>
        </form>
        @error('two_factor')<p role="alert" class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        @if($pending)
            <form method="POST" action="{{ route('profile.two-factor.enable') }}" class="mt-4 space-y-2">
                @csrf
                <label for="two-factor-code" class="block text-sm font-semibold">Mã 6 chữ số trong email, có hiệu lực 10 phút</label>
                <div class="flex flex-wrap gap-3">
                    <input id="two-factor-code" name="code" inputmode="numeric" pattern="[0-9]{6}" required maxlength="6" autocomplete="one-time-code"
                           class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-transparent px-4 py-3 text-sm dark:border-slate-700">
                    <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">Xác nhận</button>
                </div>
                @error('code')<p role="alert" class="text-sm text-rose-600">{{ $message }}</p>@enderror
            </form>
        @endif
    @endif
</section>
