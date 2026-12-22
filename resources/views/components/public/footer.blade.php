<footer class="mt-auto border-t border-slate-700 bg-slate-800 py-12 text-sm text-white">
    <div class="ui-container">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="mb-4 flex items-center gap-3 text-lg font-extrabold text-white">
                    <div class="flex items-center justify-center rounded-lg bg-white p-1.5 shadow-sm">
                        <img src="{{ asset('images/fea-logo.png') }}" alt="Website học online FEA" class="h-10 w-auto object-contain">
                    </div>
                    FEA Learning
                </div>
                <p class="leading-6 text-slate-300">Nền tảng học trực tuyến giúp học viên, giảng viên và nhà quản trị vận hành khóa học chuyên nghiệp.</p>
            </div>
            <div>
                <h4 class="mb-4 font-bold text-white">Giới thiệu</h4>
                <ul class="space-y-3 text-slate-300">
                    <li><a href="{{ route('courses.index') }}" class="transition-colors hover:text-white">Khóa học</a></li>
                    <li><a href="{{ route('instructors.index') }}" class="hover:text-white">Giảng viên</a></li>
                    <li><a href="{{ route('learning-paths.index') }}" class="transition-colors hover:text-white">Lộ trình học</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 font-bold text-white">Hỗ trợ</h4>
                <ul class="space-y-3 text-slate-300">
                    <li><a href="{{ route('pages.faq') }}" class="hover:text-white">Câu hỏi thường gặp</a></li>
                    @if(auth()->user()?->isStudent() || auth()->user()?->isInstructor())
                        <li><a href="{{ route('support.tickets.index') }}" class="hover:text-white">Yêu cầu hỗ trợ</a></li>
                    @endif
                    <li><a href="mailto:support@fea-lms.vn" class="wrap-anywhere hover:text-white">support@fea-lms.vn</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 font-bold text-white">Về FEA</h4>
                <ul class="space-y-3 text-slate-300">
                    <li><a href="{{ route('pages.academy') }}" class="hover:text-white">FEA Academy</a></li>
                    <li><a href="{{ route('legal.registration-terms') }}" class="hover:text-white">Điều khoản đăng ký (PDF)</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 border-t border-slate-700 pt-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Website học online FEA. All rights reserved.
        </div>
    </div>
</footer>
