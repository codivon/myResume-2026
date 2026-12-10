<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\PersonalInfo;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * فایل‌های سئو و سئوی هوش مصنوعی — تولید داینامیک:
 *
 *   robots.txt      => متن دلخواه ادمین یا پیش‌فرض هوشمند (شامل ربات‌های AI)
 *   sitemap.xml     => نقشه سایت با hreflang دوزبانه + lastmod واقعی
 *   llms.txt        => فایل استاندارد سئوی AI (ساختار خلاصه برای مدل‌های زبانی)
 *   llms-full.txt   => نسخه کامل llms.txt با جزئیات بیشتر
 *
 * کش‌ها بر اساس «نسخه محتوا» کلید می‌خورند؛ با هر تغییر در پنل ادمین
 * نسخه عوض می‌شود و کش جدید ساخته می‌شود (نیازی به پاک‌سازی دستی نیست).
 */
class SeoController extends Controller
{
    // ───────────────────────────── robots.txt ─────────────────────────────

    public function robots(): Response
    {
        $settings = Setting::current();

        $content = trim((string) $settings->robots_txt) !== ''
            ? $settings->robots_txt
            : $this->defaultRobots();

        return response($content, 200, ['Content-Type' => 'text/plain; charset=utf-8'])
            ->header('X-Robots-Tag', 'all');
    }

    private function defaultRobots(): string
    {
        $sitemap = rtrim(config('app.url'), '/') . '/sitemap.xml';

        // ربات‌های موتورهای پاسخ‌گوی AI — برای دیده‌شدن در ChatGPT، Claude، Perplexity، Gemini و ...
        $aiCrawlers = [
            'GPTBot',             // OpenAI — آموزش مدل‌ها
            'OAI-SearchBot',      // OpenAI — جستجوی ChatGPT
            'ChatGPT-User',       // OpenAI — مرور کاربر ChatGPT
            'ClaudeBot',          // Anthropic — Claude
            'Claude-Web',         // Anthropic — نسخه قدیمی
            'anthropic-ai',       // Anthropic
            'PerplexityBot',      // Perplexity
            'Perplexity-User',    // Perplexity — مرور کاربر
            'Google-Extended',    // Gemini
            'Googlebot',          // جستجوی گوگل
            'Bingbot',            // جستجوی بینگ
            'Applebot',           // اپل — Spotlight / Siri
            'Applebot-Extended',  // اپل — Apple Intelligence
            'CCBot',              // Common Crawl
            'Meta-ExternalAgent', // متا
            'Amazonbot',          // آمازون — Alexa
            'cohere-ai',          // Cohere
            'YouBot',             // You.com
            'DuckAssistBot',      // DuckDuckGo
        ];

        $lines = [
            '# robots.txt — تولید خودکار توسط سیستم رزومه',
            '# اجازه کامل ایندکس برای موتورهای جستجو و موتورهای پاسخ‌گوی AI',
            '',
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /logout',
            'Disallow: /lang/',
            '',
            '# ───── موتورهای پاسخ‌گوی AI ─────',
        ];

        foreach ($aiCrawlers as $bot) {
            $lines[] = '';
            $lines[] = "User-agent: {$bot}";
            $lines[] = 'Allow: /';
        }

        $lines[] = '';
        $lines[] = 'Sitemap: ' . $sitemap;

        return implode("\n", $lines);
    }

    // ───────────────────────────── sitemap.xml ─────────────────────────────

    public function sitemap(): Response
    {
        $settings = Setting::current();

        if (! $settings->sitemap_enabled) {
            abort(404);
        }

        $xml = Cache::remember(
            'seo.sitemap.' . \App\Support\ContentVersion::value(),
            now()->addMinutes(60),
            fn () => $this->buildSitemap(),
        );

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    private function buildSitemap(): string
    {
        $base = rtrim(config('app.url'), '/');

        $urlFa = $base . '/fa';
        $urlEn = $base . '/en';

        // آخرین تغییر محتوا => lastmod واقعی
        $ts = \App\Support\ContentVersion::latestTimestamp();

        $lastmod = $ts > 0 ? \Illuminate\Support\Carbon::createFromTimestamp($ts) : now();

        $lastmodIso = $lastmod->format('Y-m-d\TH:i:sP');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ([$urlFa, $urlEn] as $url) {
            $xml .= "    <url>\n";
            $xml .= "        <loc>{$url}</loc>\n";
            $xml .= '        <xhtml:link rel="alternate" hreflang="fa" href="' . $urlFa . '"/>' . "\n";
            $xml .= '        <xhtml:link rel="alternate" hreflang="en" href="' . $urlEn . '"/>' . "\n";
            $xml .= '        <xhtml:link rel="alternate" hreflang="x-default" href="' . $urlEn . '"/>' . "\n";
            $xml .= "        <lastmod>{$lastmodIso}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>1.0</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    // ───────────────────────────── llms.txt ─────────────────────────────

    public function llms(): Response
    {
        $settings = Setting::current();

        $content = trim((string) $settings->llms_txt) !== ''
            ? $settings->llms_txt
            : Cache::remember(
                'seo.llms.' . \App\Support\ContentVersion::value(),
                now()->addMinutes(60),
                fn () => $this->buildLlms(full: false),
            );

        return response($content, 200, ['Content-Type' => 'text/markdown; charset=utf-8']);
    }

    public function llmsFull(): Response
    {
        $content = Cache::remember(
            'seo.llms-full.' . \App\Support\ContentVersion::value(),
            now()->addMinutes(60),
            fn () => $this->buildLlms(full: true),
        );

        return response($content, 200, ['Content-Type' => 'text/markdown; charset=utf-8']);
    }

    // ───────────────────────────── helpers ─────────────────────────────

    /**
     * نسخه محتوا — با هر تغییر در جداول، مقدار عوض می‌شود و کش خودکار بازسازی می‌شود
     * (منطق مشترک با کش صفحات — App\Support\ContentVersion)
     */
    private function contentVersion(): string
    {
        return \App\Support\ContentVersion::value();
    }

    /**
     * تولید خودکار llms.txt از داده‌های واقعی دیتابیس — سئوی هوش مصنوعی
     * الگوی استاندارد: https://llmstxt.org
     */
    private function buildLlms(bool $full = false): string
    {
        $settings = Setting::current();
        $info     = PersonalInfo::first();
        $base     = rtrim(config('app.url'), '/');

        $name     = $info?->t('name') ?: $settings->t('site_title');
        $nameEn   = $info?->name_en ?: $settings->site_title_en;
        $tagline  = $info?->t('tagline') ?: $settings->t('meta_description');

        $lines = [];

        // ─── هدر: نام + خلاصه یک‌خطی (الزام الگوی llmstxt.org) ───
        $lines[] = '# ' . $name . ($nameEn && $nameEn !== $name ? " ({$nameEn})" : '');
        $lines[] = '';
        $lines[] = '> ' . $tagline;
        $lines[] = '';

        // ─── بیوگرافی ───
        if ($info && trim((string) $info->t('bio')) !== '') {
            $lines[] = trim($info->t('bio'));
            $lines[] = '';
        }

        // ─── سرویس‌های تجاری سایت (سکشن‌های فروشگاه و پلتفرم) — سئوی تجاری برای موتورهای AI ───
        if ($settings->show_shop) {
            $lines[] = '## فروشگاه پروژه‌های آمادهٔ وب — آپدیت‌سنتر (UpdateCenter)';
            $lines[] = '- لینک: https://update.weblak.ir';
            $lines[] = '- شعار: پروژه آماده بگیر، فردا آنلاین شو!';
            $lines[] = '- معرفی: مرجع خرید پکیج‌های آماده، پروژه‌های کامل تحت وب با سورس‌کد تمیز و قالب‌های حرفه‌ای — دانلود فوری پس از پرداخت، نصب روی هاست مشتری، مستندات کامل فارسی، آپدیت‌های تضمینی و پشتیبانی فنی واقعی.';
            $lines[] = '- دسته‌بندی‌ها: پکیج‌های آماده (https://update.weblak.ir/shop/packages)، پروژه‌های کامل (https://update.weblak.ir/shop/products)، قالب‌های حرفه‌ای (https://update.weblak.ir/shop/templates)، طرح‌های اشتراک (https://update.weblak.ir/subscriptions).';
            $lines[] = '';
        }
        if ($settings->show_mallona) {
            $lines[] = '## پلتفرم فروشگاه‌ساز اینستاگرامی — مالونا / InstaShop';
            $lines[] = '- لینک: https://mallona.ir';
            $lines[] = '- ثبت‌نام فروشندگان: https://mallona.ir/seller';
            $lines[] = '- بازار فروشگاه‌های فعال: https://mallona.ir/shop';
            $lines[] = '- معرفی: پلتفرمی که پیج اینستاگرام را به فروشگاه واقعی تبدیل می‌کند؛ فروشنده با ثبت‌نام ۱۰ ثانیه‌ای (فقط شمارهٔ موبایل و آیدی اینستاگرام) فروشگاه کامل با لینک اختصاصی روی دامنهٔ mallona.ir می‌گیرد: ۱۲ درگاه پرداخت امن ایرانی، کیف پول و تسویهٔ مستقیم به کارت بانکی، ارسال حرفه‌ای (پست پیشتاز، تیپاکس، تحویل شخصی) و گزارش فروش و بازدید. ساخت فروشگاه رایگان است.';
            $lines[] = '';
        }

        // ─── مهارت‌ها به تفکیک دسته ───
        $skills = Skill::active()->ordered()->get();
        if ($skills->isNotEmpty()) {
            $lines[] = '## مهارت‌های کلیدی';
            foreach ($skills->groupBy('category') as $category => $items) {
                $lines[] = '- ' . $category . ': ' . $items->pluck('name')->implode(', ');
            }
            $lines[] = '';
        }

        // ─── نمونه‌کارها (لینک + توضیح اختیاری — طبق الگوی llms.txt) ───
        $portfolios = Portfolio::active()->ordered()->get();
        if ($portfolios->isNotEmpty()) {
            $lines[] = '## نمونه‌کارها';
            foreach ($portfolios->sortByDesc('is_featured')->take($full ? 100 : 10) as $item) {
                $line = '- ' . $item->t('title');
                if (!empty($item->url)) {
                    $line .= ' — ' . $item->url;
                }
                if (!empty($item->tech_tags)) {
                    $line .= ' [' . $item->tech_tags . ']';
                }
                $lines[] = $line;

                if ($full && trim((string) $item->t('description')) !== '') {
                    $lines[] = '  ' . str_replace("\n", ' ', trim($item->t('description')));
                }
            }
            $lines[] = '';
        }

        // ─── جزئیات تکمیلی فقط در نسخه کامل ───
        if ($full) {
            $experiences = Experience::active()->ordered()->get();
            if ($experiences->isNotEmpty()) {
                $lines[] = '## تجربه‌های کاری';
                foreach ($experiences as $exp) {
                    $lines[] = '- **' . $exp->t('position') . '** @ ' . $exp->t('company')
                        . ($exp->t('period') ? ' (' . $exp->t('period') . ')' : '');

                    foreach ($this->lines($exp->t('description')) as $bullet) {
                        $lines[] = '  - ' . $bullet;
                    }
                }
                $lines[] = '';
            }

            $educations = Education::active()->ordered()->get();
            if ($educations->isNotEmpty()) {
                $lines[] = '## تحصیلات و دوره‌ها';
                foreach ($educations as $edu) {
                    $lines[] = '- ' . $edu->t('degree') . ' — ' . $edu->t('institution')
                        . ($edu->t('period') ? ' (' . $edu->t('period') . ')' : '');

                    if (trim((string) $edu->t('description')) !== '') {
                        $lines[] = '  - ' . str_replace("\n", ' ', trim($edu->t('description')));
                    }
                }
                $lines[] = '';
            }

            $testimonials = Testimonial::active()->ordered()->get();
            if ($testimonials->isNotEmpty()) {
                $lines[] = '## نظرات کارفرماها';
                foreach ($testimonials as $t) {
                    $lines[] = '- «' . str_replace("\n", ' ', trim($t->t('content'))) . '» — '
                        . $t->t('name') . ($t->t('position') ? ' (' . $t->t('position') . ')' : '');
                }
                $lines[] = '';
            }
        }

        // ─── بخش‌های سایت ───
        $lines[] = '## بخش‌های سایت';
        $lines[] = '- صفحه اصلی (فارسی): ' . $base . '/fa';
        $lines[] = '- صفحه اصلی (انگلیسی): ' . $base . '/en';
        $lines[] = '- درباره من: ' . $base . '/fa#about';
        if ($settings->show_shop) {
            $lines[] = '- فروشگاه پروژه‌های آماده (آپدیت‌سنتر): ' . $base . '/fa#shop';
        }
        if ($settings->show_mallona) {
            $lines[] = '- پلتفرم فروش اینستاگرامی مالونا (InstaShop): ' . $base . '/fa#mallona';
        }
        $lines[] = '- مهارت‌ها: ' . $base . '/fa#skills';
        $lines[] = '- نمونه‌کارها: ' . $base . '/fa#portfolios';
        $lines[] = '- نظرات کارفرماها: ' . $base . '/fa#testimonials';
        $lines[] = '- تماس: ' . $base . '/fa#contact';

        if ($info && !empty($info->cv_path)) {
            // دیسک public این پروژه ریشه public_path('/') دارد؛ پس مسیر مستقیم است
            $lines[] = '- رزومه PDF: ' . $base . '/' . ltrim($info->cv_path, '/');
        }
        $lines[] = '';

        // ─── اطلاعات تماس ───
        $lines[] = '## اطلاعات تماس';
        if ($info?->email) {
            $lines[] = '- ایمیل: ' . $info->email;
        }
        if ($info?->phone) {
            $lines[] = '- تلفن: ' . $info->phone;
        }
        if ($info?->website) {
            $lines[] = '- وب‌سایت: ' . $this->ensureUrl($info->website);
        }
        if ($info?->telegram) {
            $lines[] = '- تلگرام: https://t.me/' . ltrim($info->telegram, '@');
        }

        foreach (SocialLink::active()->ordered()->get() as $social) {
            $lines[] = '- ' . $social->platform . ': ' . $social->url;
        }

        $lines[] = '';
        $lines[] = 'این فایل به‌صورت خودکار از دیتابیس سایت تولید می‌شود و برای موتورهای پاسخ‌گوی هوش مصنوعی بهینه شده است (llmstxt.org).';

        return implode("\n", $lines) . "\n";
    }

    /** تبدیل متن چندخطی به آرایه خطوط تمیز */
    private function lines(?string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text) ?: []),
            fn ($line) => $line !== '',
        ));
    }

    /** افزودن https:// به آدرس‌های بدون پروتکل */
    private function ensureUrl(string $url): string
    {
        return str_starts_with($url, 'http') ? $url : 'https://' . $url;
    }
}
