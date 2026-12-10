<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    use UploadsMedia;

    public function edit()
    {
        $settings = Setting::current();

        return view('admin.settings.edit', [
            'settings'          => $settings,
            'pendingMigrations' => $this->pendingMigrations(),
        ]);
    }

    public function update(Request $request)
    {
        $settings = Setting::current();

        $validated = $request->validate([
            // عمومی
            'site_title'          => ['required', 'string', 'max:150'],
            'site_title_en'       => ['nullable', 'string', 'max:150'],
            'meta_description'    => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'footer_text'         => ['nullable', 'string', 'max:250'],
            'footer_text_en'      => ['nullable', 'string', 'max:250'],
            'contact_intro'       => ['nullable', 'string', 'max:500'],
            'contact_intro_en'    => ['nullable', 'string', 'max:500'],

            // سئو
            'meta_keywords'             => ['nullable', 'string', 'max:1000'],
            'meta_keywords_en'          => ['nullable', 'string', 'max:1000'],

            // GA4 / GTM: هم شناسهٔ کوتاه (G-XXXX / GTM-XXXX) و هم کل کد اسکریپت (snippet کامل) قبول است؛
            // در لایه، هر دو حالت به‌صورت هوشمند تشخیص داده و تزریق می‌شوند.
            'google_analytics_id'       => ['nullable', 'string', 'max:8000'],
            'google_tag_manager_id'     => ['nullable', 'string', 'max:8000'],
            'google_site_verification'  => ['nullable', 'string', 'max:255'],
            'bing_site_verification'    => ['nullable', 'string', 'max:255'],
            'yandex_site_verification'  => ['nullable', 'string', 'max:255'],
            'custom_head_scripts'       => ['nullable', 'string'],
            'custom_body_scripts'       => ['nullable', 'string'],
            'custom_jsonld'             => ['nullable', 'string'],
            'robots_txt'                => ['nullable', 'string', 'max:20000'],
            'llms_txt'                  => ['nullable', 'string', 'max:50000'],
            'sitemap_enabled'           => ['nullable', 'boolean'],

            // تصویر اشتراک‌گذاری (Open Graph)
            'og_image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=400,min_height=200'],
            'og_image_remove' => ['nullable', 'boolean'],

            // برندینگ: لوگو و فاوآیکون
            'logo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'logo_remove'    => ['nullable', 'boolean'],
            'favicon'        => ['nullable', 'file', 'mimes:ico,png,svg,webp,jpg,jpeg', 'max:1024'],
            'favicon_remove' => ['nullable', 'boolean'],
        ]);

        // چک‌باکس‌های نمایش سکشن‌ها
        $sections = [
            'show_about',
            'show_experience',
            'show_education',
            'show_skills',
            'show_portfolios',
            'show_testimonials',
            'show_contact',
            'show_shop',
            'show_mallona',
        ];

        foreach ($sections as $section) {
            $validated[$section] = $request->boolean($section);
        }

        $validated['sitemap_enabled'] = $request->boolean('sitemap_enabled');

        // حذف یا آپلود تصویر اشتراک‌گذاری (تبدیل خودکار به WebP توسط UploadsMedia)
        if ($request->boolean('og_image_remove')) {
            $this->deleteMedia($settings->og_image);
            $validated['og_image'] = null;
        } else {
            // فایل جدید نبود → مسیر قبلی حفظ می‌شود
            $validated['og_image'] = $this->uploadMedia(
                $request->file('og_image'),
                'og',
                $settings->og_image,
            );
        }

        // ─── لوگوی سایت (WebP خودکار؛ SVG همان‌طور ذخیره می‌شود) ───
        if ($request->boolean('logo_remove')) {
            $this->deleteMedia($settings->logo);
            $validated['logo'] = null;
        } else {
            $validated['logo'] = $this->uploadMedia(
                $request->file('logo'),
                'branding',
                $settings->logo,
            );
        }

        // ─── فاوآیکون (بدون تبدیل! مرورگرها به ico/png/svg نیاز دارند) ───
        if ($request->boolean('favicon_remove')) {
            $this->deleteMedia($settings->favicon);
            $validated['favicon'] = null;
        } elseif ($request->file('favicon')) {
            $this->deleteMedia($settings->favicon);
            $validated['favicon'] = $request->file('favicon')->store('branding', 'public');
        } else {
            $validated['favicon'] = $settings->favicon;
        }

        $settings->update($validated);

        return back()->with('success', 'تنظیمات سایت ذخیره شد.');
    }

    // ═══════════════════ نگهداری و به‌روزرسانی سیستم ═══════════════════

    /**
     * فهرست مایگریشن‌های اجرانشده — مقایسه فایل‌ها با جدول migrations
     */
    private function pendingMigrations(): array
    {
        try {
            $ran = DB::table('migrations')->pluck('migration')->all();

            return collect(File::glob(database_path('migrations/*.php')))
                ->map(fn ($path) => basename($path, '.php'))
                ->reject(fn ($name) => in_array($name, $ran, true))
                ->sort()->values()->all();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * اجرای مایگریشن‌های در انتظار — از خودِ پنل (برای هاست بدون SSH)
     */
    public function runMigrations(): RedirectResponse
    {
        try {
            Artisan::call('migrate', ['--force' => true]);

            $output = trim(Artisan::output());

            return back()->with([
                'success'          => 'مایگریشن‌ها با موفقیت اجرا شد.',
                'maintenance_output' => $output !== '' ? $output : 'هیچ مایگریشن جدیدی برای اجرا وجود نداشت.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return back()->with([
                'maintenance_error'  => 'خطا در اجرای مایگریشن‌ها: ' . $e->getMessage(),
                'maintenance_output' => method_exists($e, 'getOutput') ? implode("\n", (array) $e->getOutput()) : null,
            ]);
        }
    }

    /**
     * پاکسازی همه کش‌ها (config، route، view، cache) — رفع خطاهای رایج پس از دیپلوی
     */
    public function clearCaches(): RedirectResponse
    {
        $commands = ['cache:clear', 'config:clear', 'route:clear', 'view:clear'];
        $output   = [];

        foreach ($commands as $command) {
            try {
                Artisan::call($command);
                $output[] = '$ php artisan ' . $command . "\n" . trim(Artisan::output());
            } catch (\Throwable $e) {
                $output[] = '$ php artisan ' . $command . "\n" . 'خطا: ' . $e->getMessage();
            }
        }

        return back()->with([
            'success'            => 'همه کش‌ها پاکسازی شد.',
            'maintenance_output' => implode("\n\n", $output),
        ]);
    }

    /**
     * ساخت symlink پوشه storage (الزامی برای نمایش تصاویر روی هاست)
     */
    public function storageLink(): RedirectResponse
    {
        try {
            if (file_exists(public_path('storage'))) {
                return back()->with('success', 'لینک storage از قبل وجود دارد.');
            }

            Artisan::call('storage:link');

            return back()->with([
                'success'            => 'لینک storage ساخته شد.',
                'maintenance_output' => trim(Artisan::output()),
            ]);
        } catch (\Throwable $e) {
            // برخی هاست‌های اشتراکی symlink را اجازه نمی‌دهند — راه‌حل جایگزین را راهنمایی می‌کنیم
            return back()->with('maintenance_error',
                'ساخت symlink ممکن نشد (' . $e->getMessage() . ') — می‌توانید از طریق cPanel یا SSH دستور '
                . '"ln -s ' . storage_path('app/public') . ' ' . public_path('storage') . '" را اجرا کنید.');
        }
    }
}
