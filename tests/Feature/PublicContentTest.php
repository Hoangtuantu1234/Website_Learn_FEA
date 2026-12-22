<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\HomepageSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_and_clear_content_and_legacy_banner_is_preserved(): void
    {
        HomepageSetting::create(['key' => 'hero_section', 'value' => ['title' => 'Banner ban đầu']]);
        $this->get(route('home'))->assertOk()->assertSee('Banner ban đầu')
            ->assertSee(route('pages.faq'))->assertSee(route('legal.registration-terms'))
            ->assertDontSee('1900 88xx')->assertDontSee('href="#"', false);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.homepage'))->assertOk()->assertSee('Banner ban đầu');
        $data = ['banner_title' => 'Học theo kế hoạch', 'banner_subtitle' => 'Bắt đầu từ hôm nay'];
        $this->put(route('admin.homepage.update'), $data + ['announcement' => '<em>Thông báo mới</em>'])
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->get(route('home'))->assertSee($data['banner_title'])->assertSee($data['banner_subtitle'])
            ->assertSee('<em>Thông báo mới</em>')->assertDontSee('<em>Thông báo mới</em>', false);
        $this->put(route('admin.homepage.update'), $data)->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('Thông báo mới');
        $this->put(route('admin.homepage.update'), $data + ['announcement' => ''])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Thông báo mới');
        $this->put(route('admin.homepage.update'), ['banner_title' => str_repeat('a', 256)])
            ->assertSessionHasErrors(['banner_title', 'banner_subtitle']);
        $this->get(route('home'))->assertSee($data['banner_title']);
    }

    public function test_faq_lifecycle_and_public_order(): void
    {
        $this->get(route('pages.faq'))->assertOk()->assertSee('Hiện chưa có câu hỏi');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.faqs.index'))->assertOk()->assertSee(route('admin.faqs.create'));
        $this->get(route('admin.faqs.create'))->assertOk();
        $data = ['question' => 'Tìm khóa học?', 'answer' => 'Xem <b>danh mục</b>', 'category' => 'Học tập', 'sort_order' => 2, 'is_active' => 0];
        $this->post(route('admin.faqs.store'), $data)->assertRedirect(route('admin.faqs.index'));
        $faq = Faq::sole();
        $this->get(route('pages.faq'))->assertDontSee($data['question']);
        $this->get(route('admin.faqs.edit', $faq))->assertOk()->assertSee($data['question']);
        $this->put(route('admin.faqs.update', $faq), ['is_active' => 1] + $data)->assertRedirect(route('admin.faqs.index'));
        Faq::create(['question' => 'Câu hỏi đầu tiên', 'sort_order' => 1, 'is_active' => 1] + $data);
        auth()->logout();
        $this->get(route('pages.faq'))->assertOk()->assertSeeInOrder(['Câu hỏi đầu tiên', $data['question']])
            ->assertSee($data['answer'])->assertDontSee($data['answer'], false);
        $this->actingAs($admin)->delete(route('admin.faqs.destroy', $faq))->assertRedirect(route('admin.faqs.index'));
        $this->assertModelMissing($faq);
        $this->get(route('admin.faqs.edit', $faq))->assertNotFound();
    }

    public function test_only_admin_can_manage_public_content_and_incomplete_input_is_rejected(): void
    {
        $this->get(route('admin.faqs.index'))->assertRedirect(route('login'));
        foreach (['student', 'instructor'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]));
            $this->postJson(route('admin.faqs.store'))->assertForbidden();
            $this->putJson(route('admin.homepage.update'))->assertForbidden();
        }
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]))
            ->postJson(route('admin.faqs.store'), [
                'question' => '  ', 'answer' => str_repeat('x', 10001), 'category' => str_repeat('a', 256),
                'sort_order' => -1, 'is_active' => 3,
            ])->assertUnprocessable()->assertJsonValidationErrors(['question', 'answer', 'category', 'sort_order', 'is_active']);
        $this->assertDatabaseCount('faqs', 0);
    }
}
