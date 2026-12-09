<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use UploadsMedia;

    public function edit()
    {
        $settings = Setting::current();

        return view('admin.settings.edit', compact('settings'));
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
            'google_analytics_id'       => ['nullable', 'string', 'max:50',  'regex:/^(G|UA|YT|MO)-[A-Za-z0-9_-]+$/'],
            'google_tag_manager_id'     => ['nullable', 'string', 'max:50',  'regex:/^GTM-[A-Za-z0-9_-]+$/'],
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
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=400,min_height=200'],
            'og_image_remove' => ['nullable', 'boolean'],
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

        $settings->update($validated);

        return back()->with('success', 'تنظیمات سایت ذخیره شد.');
    }
}
