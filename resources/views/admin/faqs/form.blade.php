@php
    $title = $faq->exists ? 'Chỉnh sửa câu hỏi' : 'Thêm câu hỏi';
    $field = 'mt-1 block w-full rounded-xl border border-slate-300 bg-transparent px-3 py-2 focus:ring-2 focus:ring-blue-500 dark:border-slate-700';
@endphp
<x-admin-layout :title="$title" :page-title="$title" breadcrumb="Câu hỏi thường gặp">
    <form action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST"
          class="max-w-3xl space-y-5 rounded-2xl bg-white p-5 shadow-sm sm:p-8 dark:bg-slate-900">
        @csrf
        @if($faq->exists)
            @method('PUT')
        @endif
        <div>
            <label for="question" class="font-semibold">Câu hỏi</label>
            <input id="question" name="question" required maxlength="255" value="{{ old('question', $faq->question) }}" class="{{ $field }}">
            @error('question')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="answer" class="font-semibold">Câu trả lời</label>
            <textarea id="answer" name="answer" required maxlength="10000" rows="6" class="{{ $field }}">{{ old('answer', $faq->answer) }}</textarea>
            @error('answer')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="category" class="font-semibold">Chủ đề (tùy chọn)</label>
                <input id="category" name="category" maxlength="255" value="{{ old('category', $faq->category) }}" class="{{ $field }}">
                @error('category')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="sort_order" class="font-semibold">Thứ tự (số nhỏ hiện trước)</label>
                <input type="number" min="0" max="4294967295" required id="sort_order" name="sort_order" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="{{ $field }}">
                @error('sort_order')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active ?? true))> Hiển thị công khai
        </label>
        @error('is_active')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
        <div class="flex items-center gap-4">
            <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Lưu câu hỏi</button>
            <a href="{{ route('admin.faqs.index') }}" class="font-semibold hover:underline">Hủy</a>
        </div>
    </form>
</x-admin-layout>
