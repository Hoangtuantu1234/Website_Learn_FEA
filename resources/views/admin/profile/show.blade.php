@php
    $layout = match ($user->role) {
        'admin' => 'admin-layout',
        'instructor' => 'instructor-layout',
        default => 'student-layout',
    };
    $roleLabels = ['admin' => 'Quản trị viên', 'instructor' => 'Giảng viên', 'student' => 'Học viên'];
    $profileUpdateRoute = match (true) {
        request()->routeIs('admin.*') && \Illuminate\Support\Facades\Route::has('admin.profile.update') => route('admin.profile.update'),
        request()->routeIs('instructor.*') && \Illuminate\Support\Facades\Route::has('instructor.profile.update') => route('instructor.profile.update'),
        request()->routeIs('student.*') && \Illuminate\Support\Facades\Route::has('student.profile.update') => route('student.profile.update'),
        \Illuminate\Support\Facades\Route::has('profile.update') => route('profile.update'),
        default => url('/profile'),
    };
@endphp

<x-dynamic-component :component="$layout" title="Hồ sơ" page-title="Hồ sơ cá nhân" breadcrumb="Bảo mật tài khoản và hoạt động đăng nhập">
    <div class="admin-profile-page space-y-5">

        {{-- Header card --}}
        <div class="relative overflow-hidden rounded-2xl border border-blue-200 bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 p-6 text-white shadow-[0_14px_35px_rgba(37,99,235,0.2)]">
            <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-24 left-1/3 h-48 w-48 rounded-full bg-blue-300/10"></div>
            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-5">
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-2xl border-4 border-white/20 object-cover shadow-xl">
                    <div>
                        <div class="inline-flex rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-bold text-blue-50">{{ $roleLabels[$user->role] ?? $user->role }}</div>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight">{{ $user->name }}</h2>
                        <p class="mt-1 text-sm text-blue-100">{{ '@'.$user->username }} · {{ $user->email }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 text-center sm:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur-sm">
                        <div class="text-lg font-black">{{ $user->email_verified_at ? 'OK' : '!' }}</div>
                        <div class="text-xs text-blue-100">Email</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur-sm">
                        <div class="text-lg font-black">{{ $user->two_factor_enabled ? 'ON' : 'OFF' }}</div>
                        <div class="text-xs text-blue-100">2FA</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur-sm">
                        <div class="text-lg font-black">{{ $sessions->count() }}</div>
                        <div class="text-xs text-blue-100">Thiết bị</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main content: 2 columns on xl --}}
        <div class="grid gap-6 xl:grid-cols-[1.2fr_.8fr]">

            {{-- LEFT COLUMN --}}
            <div class="space-y-6 min-w-0">

                {{-- Thông tin cá nhân --}}
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900">Thông tin cá nhân</h3>
                    <p class="mt-1 text-sm text-slate-500">Cập nhật avatar, username, số điện thoại và giới thiệu.</p>

                    <form method="POST" action="{{ $profileUpdateRoute }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Họ và tên</label>
                                <input name="name" value="{{ old('name', $user->name) }}"
                                    class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('name') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                                @error('name') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Username</label>
                                <input name="username" value="{{ old('username', $user->username) }}"
                                    class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('username') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                                @error('username') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Số điện thoại</label>
                                <input name="phone" value="{{ old('phone', $user->phone) }}"
                                    class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('phone') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                                @error('phone') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Avatar</label>
                                <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                                    class="block w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm file:mr-3 file:rounded-xl file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-bold file:text-[#0056D2]">
                                @error('avatar') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Giới thiệu</label>
                            <textarea name="bio" rows="4"
                                class="block w-full resize-none rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                        <button class="rounded-lg bg-[#0056D2] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#0046B8]">Lưu thay đổi</button>
                    </form>
                </div>

                @if($user->role === 'instructor')
                {{-- Thông tin tài khoản ngân hàng nhận đối soát --}}
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900">Tài khoản ngân hàng nhận tiền</h3>
                    <p class="mt-1 text-sm text-slate-500">Cung cấp thông tin tài khoản ngân hàng để nền tảng đối soát và chuyển khoản chiết khấu doanh thu khóa học cho bạn.</p>

                    <form method="POST" action="{{ $profileUpdateRoute }}" class="mt-6 space-y-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-5 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tên ngân hàng</label>
                                <input name="bank_name" value="{{ old('bank_name', $user->bank_name) }}" placeholder="Ví dụ: MB Bank, Vietcombank..."
                                    class="block w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Số tài khoản</label>
                                <input name="bank_account_number" value="{{ old('bank_account_number', $user->bank_account_number) }}" placeholder="Nhập số tài khoản"
                                    class="block w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Chủ tài khoản (viết hoa không dấu)</label>
                                <input name="bank_account_name" value="{{ old('bank_account_name', $user->bank_account_name) }}" placeholder="NGUYEN VAN A"
                                    class="block w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10">
                            </div>
                        </div>
                        <button class="rounded-lg bg-[#0056D2] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#0046B8]">Lưu thông tin ngân hàng</button>
                    </form>
                </div>
                @endif

                {{-- Đổi email & Đổi mật khẩu: mỗi cái 1 hàng riêng để không bị hẹp --}}
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900">Đổi email</h3>
                    <form method="POST" action="{{ route('profile.email.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Email mới</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('email') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                            @error('email') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" placeholder="Nhập mật khẩu để xác nhận"
                                class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('current_password') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                            @error('current_password') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <button class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-blue-700">Cập nhật email</button>
                    </form>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900">Đổi mật khẩu</h3>
                    <form method="POST" action="{{ route('profile.password.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" placeholder="Nhập mật khẩu hiện tại"
                                class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('current_password') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                            @error('current_password') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Mật khẩu mới</label>
                                <input type="password" name="password" placeholder="Mật khẩu mới"
                                    class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('password') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                                @error('password') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Xác nhận mật khẩu</label>
                                <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu mới"
                                    class="block w-full rounded-2xl border px-4 py-3 text-sm outline-none @error('password_confirmation') border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 @else border-slate-200 focus:border-[#0056D2] focus:ring-4 focus:ring-blue-500/10 @enderror">
                                @error('password_confirmation') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <button class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-blue-700">Cập nhật mật khẩu</button>
                    </form>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="space-y-6 min-w-0">

                <x-auth.two-factor-settings :user="$user" />

                {{-- Thiết bị đăng nhập --}}
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-5 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900">Thiết bị đăng nhập</h3>
                        <form method="POST" action="{{ route('profile.sessions.destroy-others') }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 hover:bg-blue-100 dark:bg-blue-500/10 dark:text-blue-300">Đăng xuất thiết bị khác</button>
                        </form>
                    </div>
                    <div class="space-y-3">
                        @forelse($sessions as $session)
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-800">{{ $session->user_agent ?: 'Thiết bị không xác định' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $session->ip_address ?: 'No IP' }} · {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}</p>
                                    </div>
                                    @if($session->id === session()->getId())
                                        <span class="shrink-0 rounded-full bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-700">Hiện tại</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-slate-50 p-5 text-center text-sm text-slate-500">Chưa có session nào được ghi nhận.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Activity Timeline --}}
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900">Hoạt động gần đây</h3>
                    <div class="mt-5 space-y-4">
                        @forelse($activityLogs as $log)
                            <div class="flex gap-3">
                                <div class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-[#0056D2]"></div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $log->action }}</p>
                                    <p class="text-xs text-slate-500">{{ $log->created_at->diffForHumans() }} · {{ $log->ip_address }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-slate-50 p-5 text-center text-sm text-slate-500">Chưa có hoạt động nào.</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-dynamic-component>
