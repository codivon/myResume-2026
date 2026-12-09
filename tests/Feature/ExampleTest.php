<?php

namespace Tests\Feature;

use Database\Seeders\ResumeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ResumeSeeder::class);
    }
    /**
     * مسیر ریشه باید به زبان پیش‌فرض (/fa) ریدایرکت شود.
     */
    public function test_root_redirects_to_default_locale(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('home', ['locale' => 'fa']));
    }

    /**
     * صفحه اصلی فارسی باید با موفقیت رندر شود.
     */
    public function test_farsi_home_renders_successfully(): void
    {
        $response = $this->get('/fa');

        $response->assertStatus(200);
    }

    /**
     * صفحه اصلی انگلیسی باید با موفقیت رندر شود.
     */
    public function test_english_home_renders_successfully(): void
    {
        $response = $this->get('/en');

        $response->assertStatus(200);
    }

    /**
     * robots.txt باید تولید شود و sitemap را معرفی کند.
     */
    public function test_robots_txt_contains_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('Sitemap:');
    }

    /**
     * sitemap.xml باید با هر دو زبان تولید شود.
     */
    public function test_sitemap_contains_both_locales(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee('/fa');
        $response->assertSee('/en');
    }

    /**
     * llms.txt باید تولید شود (سئوی هوش مصنوعی).
     */
    public function test_llms_txt_is_generated(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertStatus(200);
    }

    /**
     * مسیرهای ناموجود باید صفحه ۴۰۴ سفارشی را برگردانند.
     */
    public function test_custom_404_page(): void
    {
        $response = $this->get('/nonexistent-page');

        $response->assertStatus(404);
    }
}
