<x-admin-layout title="Câu hỏi thường gặp" page-title="Câu hỏi thường gặp" :breadcrumb="$faqs->total().' câu hỏi'">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pages.faq') }}" class="font-semibold text-blue-700 hover:underline dark:text-blue-300">Xem trang công khai</a>
        <a href="{{ route('admin.faqs.create') }}" class="rounded-xl bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800">Thêm câu hỏi</a>
    </div>
    <ul class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white dark:divide-slate-700 dark:border-slate-700 dark:bg-slate-900">
        @forelse($faqs as $faq)
            <li class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                <div class="min-w-0 flex-1 wrap-anywhere">
                    <p class="mb-1 text-sm text-slate-500 dark:text-slate-300">
                        {{ $faq->sort_order }} · {{ $faq->category ?? 'Chưa phân loại' }} · {{ $faq->is_active ? 'Công khai' : 'Đang ẩn' }}
                    </p>
                    <h2 class="font-semibold">{{ $faq->question }}</h2>
                </div>
                <div class="flex items-center gap-4 text-sm font-bold">
                    <a class="py-2 text-blue-700 hover:underline dark:text-blue-300" href="{{ route('admin.faqs.edit', $faq) }}">Chỉnh sửa</a>
                    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn câu hỏi này?')">
                        @csrf
                        @method('DELETE')
                        <button class="py-2 text-rose-700 hover:underline dark:text-rose-300" type="submit">Xóa</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="p-5">Chưa có câu hỏi nào.</li>
        @endforelse
    </ul>
    <div class="mt-5">{{ $faqs->links() }}</div>
</x-admin-layout>
