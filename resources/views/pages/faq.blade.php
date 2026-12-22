@extends('layouts.app')

@section('title', 'Câu hỏi thường gặp | FEA Learning')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:py-16">
        <h1 class="mb-8 text-3xl font-extrabold tracking-tight">Câu hỏi thường gặp</h1>
        <div class="divide-y divide-slate-200 border-y border-slate-200 dark:divide-slate-700 dark:border-slate-700">
            @forelse($faqs as $faq)
                <details class="group py-5 wrap-anywhere">
                    <summary class="flex cursor-pointer list-none items-center gap-4 font-bold">
                        <span class="flex-1">
                            @if(filled($faq->category))
                                <span class="mb-1 block text-xs font-semibold text-blue-700 dark:text-blue-300">{{ $faq->category }}</span>
                            @endif
                            {{ $faq->question }}
                        </span>
                        <span aria-hidden="true" class="text-xl text-blue-600 group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-600 dark:text-slate-300">{{ $faq->answer }}</p>
                </details>
            @empty
                <p class="py-6 text-slate-500">Hiện chưa có câu hỏi được đăng. Bạn có thể liên hệ bộ phận hỗ trợ bên dưới.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $faqs->links() }}</div>
        <a class="inline-block rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800"
           href="{{ auth()->user()?->isAdmin() ? route('admin.faqs.index') : (auth()->check() ? route('support.tickets.create') : 'mailto:support@fea-lms.vn') }}">
            {{ auth()->user()?->isAdmin() ? 'Quản lý câu hỏi' : 'Liên hệ hỗ trợ' }}
        </a>
    </section>
@endsection
