<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

/**
 * تنظیمات سایت — رکورد تکی (id = 1)
 */
class Setting extends Model
{
    use HasTranslations;

    protected $fillable = [
        'site_title',
        'site_title_en',
        'meta_description',
        'meta_description_en',
        'meta_keywords',
        'meta_keywords_en',
        'og_image',
        'logo',
        'favicon',
        'footer_text',
        'footer_text_en',
        'contact_intro',
        'contact_intro_en',
        'google_analytics_id',
        'google_tag_manager_id',
        'google_site_verification',
        'bing_site_verification',
        'yandex_site_verification',
        'custom_head_scripts',
        'custom_body_scripts',
        'custom_jsonld',
        'robots_txt',
        'llms_txt',
        'sitemap_enabled',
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

    protected $casts = [
        'show_about'        => 'boolean',
        'show_experience'   => 'boolean',
        'show_education'    => 'boolean',
        'show_skills'       => 'boolean',
        'show_portfolios'   => 'boolean',
        'show_testimonials' => 'boolean',
        'show_contact'      => 'boolean',
        'show_shop'         => 'boolean',
        'show_mallona'      => 'boolean',
        'sitemap_enabled'   => 'boolean',
    ];

    /**
     * دریافت رکورد تنظیمات (با مقدار پیش‌فرض در صورت نبود رکورد)
     *
     * نکته: عمداً بدون کش است — یک SELECT تک‌ردیفی ارزان است و
     * کش کردن آبجکت Eloquent مشکل unserialize ایجاد می‌کند.
     */
    public static function current(): self
    {
        return static::first() ?? new static([
            'site_title'        => config('app.name'),
            'show_about'        => true,
            'show_experience'   => true,
            'show_education'    => true,
            'show_skills'       => true,
            'show_portfolios'   => true,
            'show_testimonials' => true,
            'show_contact'      => true,
            'show_shop'         => true,
            'show_mallona'      => true,
            'sitemap_enabled'   => true,
        ]);
    }
}
