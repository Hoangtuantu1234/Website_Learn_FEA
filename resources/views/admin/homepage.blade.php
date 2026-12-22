<x-admin-layout title="Trang chủ" page-title="Cấu hình trang chủ">

@php
    $banner = $settings['banner'] ?? ['title' => '', 'subtitle' => ''];
@endphp

<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.homepage.update') }}" class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm space-y-6">
        @csrf @method('PUT')
        <div>
            <label for="banner_title" class="block text-sm font-medium text-slate-700 mb-1.5">Tiêu đề banner</label>
            <input type="text" id="banner_title" name="banner_title" maxlength="255" value="{{ old('banner_title', $banner['title'] ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none">
            @error('banner_title')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="banner_subtitle" class="block text-sm font-medium text-slate-700 mb-1.5">Phụ đề banner</label>
            <input type="text" id="banner_subtitle" name="banner_subtitle" maxlength="500" value="{{ old('banner_subtitle', $banner['subtitle'] ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none">
            @error('banner_subtitle')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="announcement" class="block text-sm font-medium text-slate-700 mb-1.5">Thông báo (để trống để gỡ)</label>
            <input type="text" id="announcement" name="announcement" maxlength="500" value="{{ old('announcement', $settings['announcement'] ?? '') }}"
                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none">
            @error('announcement')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="bg-rose-600 text-white font-semibold px-6 py-2.5 rounded-xl hover:bg-rose-700 transition">Lưu cấu hình</button>
        <a href="{{ route('home') }}" class="inline-block px-3 text-sm font-semibold text-blue-700 hover:underline">Xem trang chủ</a>
    </form>
</div>

</x-admin-layout>
