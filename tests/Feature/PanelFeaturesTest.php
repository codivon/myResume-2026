<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * تست یکپارچگی قابلیت‌های جدید پنل:
 * حساب کاربری مدیر + برندینگ (لوگو/فاوآیکون) + نگهداری سیستم (مایگریشن/کش)
 */
class PanelFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->admin = User::factory()->create([
            'name'     => 'Admin Test',
            'email'    => 'panel@test.local',
            'password' => bcrypt('secret1234'),
        ]);
    }

    // ═══════════ حساب کاربری مدیر ═══════════

    public function test_profile_page_renders(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('حساب کاربری مدیر')
            ->assertSee('تغییر رمز عبور');
    }

    public function test_profile_info_update(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.profile.update'), [
                'name'  => 'مدیر جدید',
                'email' => 'panel@test.local',
            ])
            ->assertRedirect();

        $this->assertSame('مدیر جدید', $this->admin->fresh()->name);
    }

    public function test_password_change_flow(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.password'), [
                'current_password'      => 'secret1234',
                'password'              => 'newpass9876',
                'password_confirmation' => 'newpass9876',
            ])
            ->assertRedirect();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass9876', $this->admin->fresh()->password));

        // رمز فعلی اشتباه باید رد شود
        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.password'), [
                'current_password'      => 'wrong-password',
                'password'              => 'another12345',
                'password_confirmation' => 'another12345',
            ])
            ->assertSessionHasErrors(['current_password'], null, 'passwordUpdate');
    }

    // ═══════════ برندینگ: لوگو و فاوآیکون ═══════════

    public function test_settings_shows_branding_and_maintenance_sections(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('برندینگ سایت')
            ->assertSee('فاوآیکون')
            ->assertSee('نگهداری و به‌روزرسانی سیستم');
    }

    public function test_logo_and_favicon_upload(): void
    {
        $logo = UploadedFile::fake()->image('logo.png', 200, 80);
        $fav  = UploadedFile::fake()->create('favicon.png', 20, 'image/png');

        $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), array_merge($this->validSettingsPayload(), [
                '_method' => 'PUT',
                'logo'    => $logo,
                'favicon' => $fav,
            ]))
            ->assertRedirect();

        $settings = Setting::first();
        $this->assertNotNull($settings->logo);
        $this->assertNotNull($settings->favicon);
        $this->assertStringStartsWith('branding/', $settings->favicon);
        // دیسک public ریشه public_path('/') دارد — فایل مستقیم در public/ ذخیره می‌شود
        $this->assertTrue(File::exists(public_path($settings->logo)), 'logo file exists');
        $this->assertTrue(File::exists(public_path($settings->favicon)), 'favicon file exists');

        // فاوآیکون نباید به WebP تبدیل شده باشد (پسوند اصلی حفظ شود)
        $this->assertStringEndsWith('.png', $settings->favicon);

        // حذف
        $oldLogo = $settings->logo;
        $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), array_merge($this->validSettingsPayload(), [
                '_method'     => 'PUT',
                'logo_remove' => '1',
            ]))
            ->assertRedirect();

        $this->assertNull(Setting::first()->logo);
        $this->assertFalse(File::exists(public_path($oldLogo)));
    }

    public function test_favicon_landing_in_front_layout(): void
    {
        Setting::first()->update(['favicon' => 'branding/test-fav.png']);

        $this->actingAs($this->admin)
            ->get(route('admin.settings.edit'))
            ->assertOk();

        // فرانت باید فاوآیکون اختصاصی را در head بگذارد
        $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->assertSee('branding/test-fav.png', false);
    }

    // ═══════════ نگهداری و به‌روزرسانی سیستم ═══════════

    public function test_maintenance_migrate_runs(): void
    {
        // همه مایگریشن‌ها در تست اجرا شده‌اند؛ دکمه باید پیام «وجود نداشت» بدهد ولی کرش نکند
        $this->actingAs($this->admin)
            ->post(route('admin.maintenance.migrate'))
            ->assertRedirect()
            ->assertSessionHas('success');
    }

    public function test_maintenance_cache_clear_runs(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.maintenance.cache'))
            ->assertRedirect()
            ->assertSessionHas('success');
    }

    public function test_maintenance_storage_link_runs(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.maintenance.storage'))
            ->assertRedirect()
            ->assertSessionHas('success');
    }

    // ═══════════ ابزار ═══════════

    private function validSettingsPayload(): array
    {
        return [
            'site_title'          => 'مهدی یوسفی | برنامه‌نویس وب و طراح سایت — متخصص Laravel',
            'site_title_en'       => 'Mahdi Yousefi | Web Developer & Site Designer',
            'meta_description'    => 'تست توضیحات متا',
            'meta_description_en' => 'Test meta description',
            'footer_text'         => 'تست فوتر',
            'contact_intro'       => 'تست تماس',
            'meta_keywords'       => 'مهدی یوسفی, برنامه‌نویس وب, طراح سایت',
            'meta_keywords_en'    => 'Mahdi Yousefi, web developer, site designer',
            'sitemap_enabled'     => '1',
            'show_about'          => '1',
            'show_experience'     => '1',
            'show_education'      => '1',
            'show_skills'         => '1',
            'show_portfolios'     => '1',
            'show_testimonials'   => '1',
            'show_contact'        => '1',
        ];
    }
}
