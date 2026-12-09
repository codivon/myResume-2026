<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * افزودن فیلدهای سئو و سئوی هوش مصنوعی به جدول settings
 *
 * شامل: کیوردهای متا، تصویر اشتراک‌گذاری (OG)، ابزارهای آماری (GA4 / GTM)，
 * تگ‌های تأیید مالکیت موتورهای جستجو، اسکریپت‌های سفارشی،
 * و فایل‌های robots.txt / llms.txt داینامیک.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // ─────────────── متا تگ‌ها ───────────────
            $table->string('meta_keywords')->nullable()->after('meta_description_en');
            $table->string('meta_keywords_en')->nullable()->after('meta_keywords');

            // ─────────────── اشتراک‌گذاری (Open Graph) ───────────────
            $table->string('og_image')->nullable()->after('contact_intro_en');

            // ─────────────── ابزارهای آماری و ردیابی ───────────────
            $table->string('google_analytics_id')->nullable()->after('og_image');      // GA4: G-XXXXXXXXXX
            $table->string('google_tag_manager_id')->nullable()->after('google_analytics_id'); // GTM-XXXXXXX

            // ─────────────── تأیید مالکیت موتورهای جستجو ───────────────
            $table->string('google_site_verification')->nullable()->after('google_tag_manager_id');
            $table->string('bing_site_verification')->nullable()->after('google_site_verification');
            $table->string('yandex_site_verification')->nullable()->after('bing_site_verification');

            // ─────────────── اسکریپت‌های سفارشی ───────────────
            $table->text('custom_head_scripts')->nullable()->after('yandex_site_verification'); // قبل از </head>
            $table->text('custom_body_scripts')->nullable()->after('custom_head_scripts');      // قبل از </body>

            // ─────────────── سئوی هوش مصنوعی ───────────────
            $table->text('custom_jsonld')->nullable()->after('custom_body_scripts'); // بلوک‌های JSON-LD سفارشی
            $table->text('robots_txt')->nullable()->after('custom_jsonld');          // override فایل robots.txt
            $table->text('llms_txt')->nullable()->after('robots_txt');               // override فایل llms.txt
            $table->boolean('sitemap_enabled')->default(true)->after('llms_txt');    // تولید sitemap.xml
        });

        // ─────────────── مقادیر پیش‌فرض سئو (اعمال سئوی واقعی سایت) ───────────────
        // فقط اگر رکورد تنظیمات وجود دارد و مقادیر خالی هستند پر می‌شود؛
        // در نصب تازه سیدر همین مقادیر را قرار می‌دهد.
        DB::table('settings')->whereNull('meta_keywords')->update([
            'meta_keywords' => 'مهدی یوسفی, توسعه‌دهنده بک‌اند, متخصص لاراول, برنامه‌نویس PHP, طراحی سایت, رزومه مهدی یوسفی, برنامه‌نویس قزوین, پیمانکار برنامه‌نویسی, بک‌اند دولوپر, Laravel, طراحی وب‌سایت شرکتی, طراحی فروشگاه اینترنتی',
            'meta_keywords_en' => 'Mahdi Yousefi, Back-End Developer, Laravel specialist, PHP developer, web development, portfolio, resume, Laravel developer Iran, freelance backend developer, REST API, web application developer',
        ]);
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'meta_keywords',
                'meta_keywords_en',
                'og_image',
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
            ]);
        });
    }
};
