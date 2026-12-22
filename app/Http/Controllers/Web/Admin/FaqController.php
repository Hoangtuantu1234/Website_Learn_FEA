<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->paginate(20);

        return view('admin.faqs.index', compact('faqs'));
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq]);
    }

    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validated($request));

        return to_route('admin.faqs.index')->with('success', 'Đã thêm câu hỏi.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validated($request));

        return to_route('admin.faqs.index')->with('success', 'Đã cập nhật câu hỏi.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return to_route('admin.faqs.index')->with('success', 'Đã xóa câu hỏi.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:10000'],
            'category' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'between:0,4294967295'],
            'is_active' => ['required', 'boolean'],
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'string' => ':attribute phải là văn bản.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'sort_order.integer' => 'Thứ tự phải là số nguyên.',
            'sort_order.between' => 'Thứ tự phải nằm trong khoảng 0 đến 4294967295.',
            'is_active.boolean' => 'Trạng thái hiển thị không hợp lệ.',
        ], [
            'question' => 'câu hỏi',
            'answer' => 'câu trả lời',
            'category' => 'chủ đề',
            'sort_order' => 'thứ tự',
            'is_active' => 'trạng thái hiển thị',
        ]);
    }
}
