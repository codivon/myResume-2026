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
            'show_shop'           => '1',
            'show_experience'     => '1',
            'show_education'      => '1',
            'show_skills'         => '1',
            'show_portfolios'     => '1',
            'show_testimonials'   => '1',
            'show_contact'        => '1',
        ];
    }

    // ═══════════ کد گوگل آنالیتیکس: شناسه یا snippet کامل ═══════════

    public function test_ga_snippet_is_saved_and_injected_right_after_head(): void
    {
        $snippet = '<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-TEST123456"></script> <script>window.dataLayer=window.dataLayer||[];</script>';

        $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), array_merge($this->validSettingsPayload(), [
                '_method'              => 'PUT',
                'google_analytics_id'  => $snippet,
            ]))
            ->assertRedirect();

        $this->assertStringContainsString('G-TEST123456', (string) Setting::first()->google_analytics_id);

        $response = $this->get(route('home', ['locale' => 'fa']))->assertOk();
        $html = $response->getContent();

        // snippet کامل باید عیناً تزریق شود و «درست بعد از تگ head» باشد
        $this->assertStringContainsString('gtag/js?id=G-TEST123456', $html);
        $headPos  = stripos($html, '<head>');
        $gaPos    = stripos($html, 'gtag/js?id=G-TEST123456');
        $this->assertNotFalse($headPos);
        $this->assertNotFalse($gaPos);
        $this->assertLessThan(600, $gaPos - $headPos, 'GA snippet must sit at the very top of <head>');
    }

    public function test_ga_bare_id_builds_gtag_block(): void
    {
        Setting::first()->update(['google_analytics_id' => 'G-ABC1234567']);

        $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->assertSee('googletagmanager.com/gtag/js?id=G-ABC1234567', false);
    }

    public function test_gtm_bare_id_injects_head_script_and_noscript(): void
    {
        Setting::first()->update(['google_tag_manager_id' => 'GTM-WWZ352NT']);

        $html = $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString("gtm.js?id='+i+dl", $html);
        $this->assertStringContainsString('googletagmanager.com/ns.html?id=GTM-WWZ352NT', $html);
    }

    // ═══════════ سکشن فروشگاه (آپدیت‌سنتر) ═══════════

    public function test_shop_section_renders_below_about(): void
    {
        $html = $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->getContent();

        $aboutPos = stripos($html, 'id="about"');
        $shopPos  = stripos($html, 'id="shop"');
        $this->assertNotFalse($aboutPos);
        $this->assertNotFalse($shopPos);
        $this->assertGreaterThan($aboutPos, $shopPos, 'shop section must come after about');
        $this->assertStringContainsString('update.weblak.ir', $html);
    }

    public function test_shop_section_can_be_hidden(): void
    {
        Setting::first()->update(['show_shop' => false]);

        $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->assertDontSee('id="shop"', false);
    }

    // ═══════════ سکشن معرفی Mallona (فروشگاه‌ساز اینستاگرامی) ═══════════

    public function test_mallona_section_renders_below_shop(): void
    {
        $html = $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->getContent();

        $shopPos    = stripos($html, 'id="shop"');
        $mallonaPos = stripos($html, 'id="mallona"');
        $this->assertNotFalse($shopPos);
        $this->assertNotFalse($mallonaPos, 'mallona section must exist by default');
        $this->assertGreaterThan($shopPos, $mallonaPos, 'mallona section must come right after shop');

        // پیوندهای کلیدی پلتفرم
        $this->assertStringContainsString('https://mallona.ir/seller', $html);
        $this->assertStringContainsString('https://mallona.ir/shop', $html);

        // نسخهٔ انگلیسی هم باید رندر شود
        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('id="mallona"', false);
    }

    public function test_mallona_section_can_be_hidden(): void
    {
        Setting::first()->update(['show_mallona' => false]);

        $this->get(route('home', ['locale' => 'fa']))
            ->assertOk()
            ->assertDontSee('id="mallona"', false);
    }

    // ═══════════ کش صفحات فرانت ═══════════

    public function test_front_page_cache_serves_second_hit(): void
    {
        config(['page-cache.enabled' => true, 'cache.default' => 'array']);

        $first = $this->get(route('home', ['locale' => 'fa']))->assertOk();
        $this->assertSame('miss', $first->headers->get('X-Page-Cache'), 'first visit must populate the cache');

        // بازدید دوم باید از کش بیاید و محتوای یکسان بدهد
        $second = $this->get(route('home', ['locale' => 'fa']))->assertOk();
        $this->assertSame('hit', $second->headers->get('X-Page-Cache'));
        $this->assertSame($first->getContent(), $second->getContent());
    }

    public function test_contact_form_csrf_token_is_fresh_on_cached_page(): void
    {
        config(['page-cache.enabled' => true, 'cache.default' => 'array']);

        // پر کردن کش
        $this->get(route('home', ['locale' => 'fa']))->assertOk();

        // در بازدید بعدی، توکن CSRF داخل صفحه باید با توکن سشن تازه یکی باشد
        // (فرم تماس نباید به‌خاطر کش 419 بگیرد)
        $html = $this->get(route('home', ['locale' => 'fa']))->assertOk()->getContent();
        $this->assertStringContainsString(csrf_token(), $html);
    }
}
