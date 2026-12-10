@extends('layouts.admin')

@section('title', 'تنظیمات سایت')
@section('page-title', 'تنظیمات سایت')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- ═════════════════ عمومی ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-5 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-globe text-brand-600"></i> عمومی
            </h3>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="a-label">عنوان سایت (فارسی) <span class="text-red-500">*</span></label>
                    <input type="text" name="site_title" value="{{ old('site_title', $settings->site_title) }}" class="a-input" required>
                    @error('site_title')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">Site Title (English)</label>
                    <input type="text" name="site_title_en" dir="ltr" value="{{ old('site_title_en', $settings->site_title_en) }}" class="a-input">
                </div>

                <div>
                    <label class="a-label">توضیحات متا (فارسی)</label>
                    <textarea name="meta_description" rows="3" class="a-input" maxlength="500">{{ old('meta_description', $settings->meta_description) }}</textarea>
                    <p class="a-hint">حدود ۱۵۰ تا ۱۶۰ کاراکتر — در نتایج گوگل و اشتراک‌گذاری نمایش داده می‌شود.</p>
                </div>
                <div>
                    <label class="a-label">Meta Description (English)</label>
                    <textarea name="meta_description_en" dir="ltr" rows="3" class="a-input" maxlength="500">{{ old('meta_description_en', $settings->meta_description_en) }}</textarea>
                </div>

                <div>
                    <label class="a-label">متن فوتر (فارسی)</label>
                    <input type="text" name="footer_text" value="{{ old('footer_text', $settings->footer_text) }}" class="a-input">
                </div>
                <div>
                    <label class="a-label">Footer Text (English)</label>
                    <input type="text" name="footer_text_en" dir="ltr" value="{{ old('footer_text_en', $settings->footer_text_en) }}" class="a-input">
                </div>
            </div>
        </div>

        {{-- ═════════════════ برندینگ: لوگو و فاوآیکون ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-palette text-brand-600"></i> برندینگ سایت (لوگو و فاوآیکون)
            </h3>
            <p class="mb-5 text-xs text-slate-400">اگر خالی باشد، لوگوی پیش‌فرض قالب (seal + weblak) و فاوآیکون پیش‌فرض نمایش داده می‌شود.</p>

            <div class="grid gap-8 md:grid-cols-2">
                {{-- لوگو --}}
                <div>
                    <h4 class="mb-3 text-sm font-black text-slate-600">لوگوی سایت</h4>
                    <p class="mb-3 text-xs text-slate-400">در هدر و فوتر صفحه اصلی استفاده می‌شود. پس‌زمینه شفاف (PNG/SVG/WebP) — ارتفاع پیشنهادی حداقل ۸۸px.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-20 w-44 items-center justify-center rounded-xl border border-slate-200 bg-navy-900 p-2">
                            @if ($settings->logo)
                                <img id="logo-preview" src="{{ asset($settings->logo) }}" alt="لوگوی سایت" class="max-h-16 max-w-full object-contain">
                            @else
                                <span id="logo-preview" class="text-xs text-slate-500">لوگوی پیش‌فرض قالب</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="a-btn-ghost cursor-pointer !px-4 !py-2 text-xs">
                                <i class="fa-solid fa-image"></i> انتخاب لوگو
                                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml" class="hidden" data-preview="logo-preview">
                            </label>
                            @if ($settings->logo)
                                <label class="flex cursor-pointer items-center gap-2 text-xs font-bold text-red-500">
                                    <input type="checkbox" name="logo_remove" value="1" class="h-4 w-4 rounded accent-red-500">
                                    حذف لوگوی فعلی
                                </label>
                            @endif
                        </div>
                    </div>
                    @error('logo')<p class="a-error">{{ $message }}</p>@enderror
                </div>

                {{-- فاوآیکون --}}
                <div>
                    <h4 class="mb-3 text-sm font-black text-slate-600">فاوآیکون (Favicon)</h4>
                    <p class="mb-3 text-xs text-slate-400">آیکون کنار آدرس سایت در مرورگر و تب‌ها — فرمت .ico یا .png مربعی ۵۱۲×۵۱۲ (بدون تبدیل، همان‌طور ذخیره می‌شود).</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-20 w-44 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 p-2">
                            @if ($settings->favicon)
                                <img id="favicon-preview" src="{{ asset($settings->favicon) }}" alt="فاوآیکون" class="h-14 w-14 object-contain">
                            @else
                                <span id="favicon-preview" class="text-xs text-slate-400">فاوآیکون پیش‌فرض قالب</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="a-btn-ghost cursor-pointer !px-4 !py-2 text-xs">
                                <i class="fa-solid fa-star-of-life"></i> انتخاب فاوآیکون
                                <input type="file" name="favicon" accept=".ico,image/x-icon,image/png,image/svg+xml,image/webp" class="hidden" data-preview="favicon-preview">
                            </label>
                            @if ($settings->favicon)
                                <label class="flex cursor-pointer items-center gap-2 text-xs font-bold text-red-500">
                                    <input type="checkbox" name="favicon_remove" value="1" class="h-4 w-4 rounded accent-red-500">
                                    حذف فاوآیکون فعلی
                                </label>
                            @endif
                        </div>
                    </div>
                    @error('favicon')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- ═════════════════ سئو ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-magnifying-glass-chart text-brand-600"></i> سئو (SEO)
            </h3>
            <p class="mb-5 text-xs text-slate-400">تنظیمات بهینه‌سازی برای موتورهای جستجو — متا تگ‌ها، تأییدیه مالکیت و ابزارهای آماری.</p>

            <h4 class="mb-3 text-sm font-black text-slate-600">کلیدواژه‌های متا</h4>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="a-label">کلیدواژه‌ها (فارسی)</label>
                    <textarea name="meta_keywords" rows="2" class="a-input" placeholder="با کاما جدا شود: لاراول, بک‌اند, PHP">{{ old('meta_keywords', $settings->meta_keywords) }}</textarea>
                    @error('meta_keywords')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">Meta Keywords (English)</label>
                    <textarea name="meta_keywords_en" dir="ltr" rows="2" class="a-input" placeholder="Laravel, Back-End, PHP">{{ old('meta_keywords_en', $settings->meta_keywords_en) }}</textarea>
                    @error('meta_keywords_en')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <hr class="my-6 border-slate-100">

            <h4 class="mb-3 text-sm font-black text-slate-600">تصویر اشتراک‌گذاری (Open Graph)</h4>
            <p class="mb-3 text-xs text-slate-400">این تصویر هنگام اشتراک‌گذاری سایت در تلگرام، واتساپ، لینکدین و فیسبوک نمایش داده می‌شود. ابعاد پیشنهادی: ۱۲۰۰×۶۳۰.</p>
            <div class="flex flex-wrap items-center gap-5">
                @if ($settings->og_image)
                    <img id="og-preview" src="{{ asset($settings->og_image) }}" alt="تصویر OG" class="h-24 w-48 rounded-xl border border-slate-200 object-cover">
                @else
                    <img id="og-preview" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='192' height='96'%3E%3Crect width='100%25' height='100%25' fill='%23f1f5f9'/%3E%3Ctext x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle' font-size='11' fill='%2394a3b8'%3E1200 × 630%3C/text%3E%3C/svg%3E" alt="بدون تصویر" class="h-24 w-48 rounded-xl border border-dashed border-slate-200 object-cover">
                @endif
                <div class="flex flex-col gap-2">
                    <label class="a-btn-ghost cursor-pointer !px-4 !py-2 text-xs">
                        <i class="fa-solid fa-image"></i> انتخاب تصویر
                        <input type="file" name="og_image" accept="image/jpeg,image/png,image/webp" class="hidden" data-preview="og-preview">
                    </label>
                    @if ($settings->og_image)
                        <label class="flex cursor-pointer items-center gap-2 text-xs font-bold text-red-500">
                            <input type="checkbox" name="og_image_remove" value="1" class="h-4 w-4 rounded accent-red-500">
                            حذف تصویر فعلی
                        </label>
                    @endif
                </div>
            </div>
            @error('og_image')<p class="a-error">{{ $message }}</p>@enderror

            <hr class="my-6 border-slate-100">

            <h4 class="mb-3 text-sm font-black text-slate-600">تأیید مالکیت موتورهای جستجو</h4>
            <p class="mb-3 text-xs text-slate-400">کد verification را از ابزارهای وبمستر کپی کنید (فقط محتوای ویژگی content؛ نه تگ کامل). مثال گوگل: <code class="rounded bg-slate-100 px-1">google-site-verification=abc123</code> → فقط <code class="rounded bg-slate-100 px-1">abc123</code></p>
            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label class="a-label">Google Search Console</label>
                    <input type="text" name="google_site_verification" dir="ltr" value="{{ old('google_site_verification', $settings->google_site_verification) }}" class="a-input">
                    @error('google_site_verification')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">Bing Webmaster</label>
                    <input type="text" name="bing_site_verification" dir="ltr" value="{{ old('bing_site_verification', $settings->bing_site_verification) }}" class="a-input">
                    @error('bing_site_verification')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">Yandex Webmaster</label>
                    <input type="text" name="yandex_site_verification" dir="ltr" value="{{ old('yandex_site_verification', $settings->yandex_site_verification) }}" class="a-input">
                    @error('yandex_site_verification')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <hr class="my-6 border-slate-100">

            <h4 class="mb-3 text-sm font-black text-slate-600">ابزارهای آماری و ردیابی</h4>
            <p class="mb-3 text-xs text-slate-400">هر دو فیلد هم شناسهٔ کوتاه (مثل <code class="rounded bg-slate-100 px-1">G-ABC123</code>) قبول می‌کنند و هم <b>کل کد اسکریپت</b> — هرچه گوگل به شما داد را کامل paste کنید؛ سیستم خودکار تشخیص می‌دهد و درست بعد از تگ <code class="rounded bg-slate-100 px-1">&lt;head&gt;</code> تزریق می‌کند.</p>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="a-label">کد Google Analytics (gtag.js)</label>
                    <textarea name="google_analytics_id" dir="ltr" rows="5" class="a-input font-mono !text-xs" placeholder="&lt;!-- Google tag (gtag.js) --&gt;&lt;script async src=...&gt;...&lt;/script&gt; یا فقط شناسه: G-XXXXXXXXXX">{{ old('google_analytics_id', $settings->google_analytics_id) }}</textarea>
                    <p class="a-hint">snippet کامل GA4 یا فقط شناسهٔ اندازه‌گیری — تزریق در ابتدای head.</p>
                    @error('google_analytics_id')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">کد Google Tag Manager</label>
                    <textarea name="google_tag_manager_id" dir="ltr" rows="5" class="a-input font-mono !text-xs" placeholder="&lt;script&gt;(function(w,d,s,l,i){...})(window,document,...)&lt;/script&gt; یا فقط شناسه: GTM-XXXXXXX">{{ old('google_tag_manager_id', $settings->google_tag_manager_id) }}</textarea>
                    <p class="a-hint">snippet کامل GTM یا فقط شناسهٔ کانتینر — تزریق در ابتدای head و noscript در ابتدای body.</p>
                    @error('google_tag_manager_id')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <hr class="my-6 border-slate-100">

            <h4 class="mb-3 text-sm font-black text-slate-600">اسکریپت‌های سفارشی</h4>
            <p class="mb-3 text-xs text-slate-400">برای هر ابزار آماری ایرانی (نقشه برتر، یکتانت، Clarity و ...) یا هر کد دیگری. کد HTML/JS را کامل paste کنید.</p>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="a-label">اسکریپت‌های انتهای head</label>
                    <textarea name="custom_head_scripts" dir="ltr" rows="5" class="a-input font-mono !text-xs">{{ old('custom_head_scripts', $settings->custom_head_scripts) }}</textarea>
                    <p class="a-hint">قبل از بسته‌شدن &lt;/head&gt; تزریق می‌شود.</p>
                </div>
                <div>
                    <label class="a-label">اسکریپت‌های انتهای body</label>
                    <textarea name="custom_body_scripts" dir="ltr" rows="5" class="a-input font-mono !text-xs">{{ old('custom_body_scripts', $settings->custom_body_scripts) }}</textarea>
                    <p class="a-hint">قبل از بسته‌شدن &lt;/body&gt; تزریق می‌شود.</p>
                </div>
            </div>
        </div>

        {{-- ═════════════════ سئوی هوش مصنوعی ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-robot text-brand-600"></i> سئوی هوش مصنوعی (AI SEO)
            </h3>
            <p class="mb-5 text-xs text-slate-400">دیده‌شدن سایت در پاسخ‌های ChatGPT، Claude، Perplexity، Gemini و دیگر دستیارهای هوشمند.</p>

            <div class="mb-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <h4 class="text-sm font-black text-slate-600">فایل‌های robots.txt و sitemap.xml</h4>
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/robots.txt') }}" target="_blank" class="a-badge bg-slate-100 text-slate-500 hover:text-brand-600">robots.txt <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i></a>
                        <a href="{{ url('/sitemap.xml') }}" target="_blank" class="a-badge bg-slate-100 text-slate-500 hover:text-brand-600">sitemap.xml <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i></a>
                    </div>
                </div>

                <label class="mb-3 flex cursor-pointer items-center gap-2.5">
                    <input type="checkbox" name="sitemap_enabled" value="1" class="h-4 w-4 rounded accent-brand-600" {{ old('sitemap_enabled', $settings->sitemap_enabled) ? 'checked' : '' }}>
                    <span class="text-sm font-bold text-slate-700">تولید خودکار sitemap.xml</span>
                </label>

                <label class="a-label">محتوای سفارشی robots.txt (اختیاری)</label>
                <textarea name="robots_txt" dir="ltr" rows="6" class="a-input font-mono !text-xs" placeholder="خالی = پیش‌فرض هوشمند (اجازه کامل + ربات‌های AI + لینک Sitemap)">{{ old('robots_txt', $settings->robots_txt) }}</textarea>
                <p class="a-hint">اگر خالی باشد، سیستم به‌صورت خودکار robots.txt بهینه (با مجوز ربات‌های هوش مصنوعی) تولید می‌کند.</p>
            </div>

            <hr class="my-6 border-slate-100">

            <div class="mb-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <h4 class="text-sm font-black text-slate-600">فایل llms.txt — استاندارد llmstxt.org</h4>
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/llms.txt') }}" target="_blank" class="a-badge bg-slate-100 text-slate-500 hover:text-brand-600">llms.txt <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i></a>
                        <a href="{{ url('/llms-full.txt') }}" target="_blank" class="a-badge bg-slate-100 text-slate-500 hover:text-brand-600">llms-full.txt <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i></a>
                    </div>
                </div>

                <label class="a-label">محتوای سفارشی llms.txt (اختیاری)</label>
                <textarea name="llms_txt" rows="8" class="a-input font-mono !text-xs" placeholder="خالی = تولید خودکار از داده‌های سایت (معرفی، مهارت‌ها، نمونه‌کارها، تماس...)">{{ old('llms_txt', $settings->llms_txt) }}</textarea>
                <p class="a-hint">اگر خالی باشد، سیستم به‌صورت خودکار فایل llms.txt را از محتوای واقعی رزومه (مهارت‌ها، نمونه‌کارها، اطلاعات تماس) می‌سازد و همیشه به‌روز نگه می‌دارد.</p>
            </div>

            <hr class="my-6 border-slate-100">

            <div>
                <h4 class="mb-3 text-sm font-black text-slate-600">داده ساختاریافته سفارشی (JSON-LD)</h4>
                <label class="a-label">بلوک‌های JSON-LD اضافه (هر بلوک با یک خط خالی جدا شود)</label>
                <textarea name="custom_jsonld" dir="ltr" rows="6" class="a-input font-mono !text-xs" placeholder="JSON-LD — بدون تگ script">{{ old('custom_jsonld', $settings->custom_jsonld) }}</textarea>
                <p class="a-hint">مثلاً FAQPage، BreadcrumbList یا هر Schema دیگری. JSON تایپ‌شده بدون تگ script — تگ خودکار ساخته می‌شود.</p>
            </div>
        </div>

        {{-- ═════════════════ سکشن تماس ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-5 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-paper-plane text-brand-600"></i> سکشن تماس
            </h3>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="a-label">متن معرفی (فارسی)</label>
                    <textarea name="contact_intro" rows="3" class="a-input">{{ old('contact_intro', $settings->contact_intro) }}</textarea>
                </div>
                <div>
                    <label class="a-label">Contact Intro (English)</label>
                    <textarea name="contact_intro_en" dir="ltr" rows="3" class="a-input">{{ old('contact_intro_en', $settings->contact_intro_en) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ═════════════════ نمایش سکشن‌ها ═════════════════ --}}
        <div class="a-card p-6">
            <h3 class="mb-2 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-eye text-brand-600"></i> نمایش سکشن‌های صفحه اصلی
            </h3>
            <p class="mb-5 text-xs text-slate-400">سکشن‌های غیرفعال به‌طور کامل از صفحه اصلی حذف می‌شوند و منوی اسکرول هم آپدیت می‌شود.</p>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    'show_about'        => 'درباره من',
                    'show_shop'         => 'فروشگاه آپدیت‌سنتر',
                    'show_mallona'      => 'معرفی Mallona (فروشگاه‌ساز اینستاگرامی)',
                    'show_experience'   => 'تجربه‌های کاری',
                    'show_education'    => 'تحصیلات',
                    'show_skills'       => 'مهارت‌ها',
                    'show_portfolios'   => 'نمونه‌کارها',
                    'show_testimonials' => 'نظرات کارفرماها',
                    'show_contact'      => 'تماس با من',
                ] as $key => $label)
                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 transition hover:border-brand-300">
                        <span class="text-sm font-bold text-slate-700">{{ $label }}</span>
                        <input type="checkbox" name="{{ $key }}" value="1" class="h-5 w-5 rounded accent-brand-600" {{ old($key, $settings->{$key}) ? 'checked' : '' }}>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ═════════════════ دکمه ذخیره ═════════════════ --}}
        <div class="sticky bottom-4 z-30 flex justify-end">
            <button type="submit" class="a-btn-primary shadow-2xl shadow-brand-600/40">
                <i class="fa-solid fa-floppy-disk"></i> ذخیره تنظیمات
            </button>
        </div>
    </form>

    {{-- ═════════════════ نگهداری و به‌روزرسانی سیستم ═════════════════ --}}
    {{-- ⚠️ این کارت عمداً بیرون از فرم اصلی است؛ فرم تو در تو در HTML نامعتبر است --}}
    {{-- و باعث می‌شد دکمه «ذخیره تنظیمات» عملاً کار نکند. --}}
    <div class="a-card mt-6 p-6">
        <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
            <i class="fa-solid fa-screwdriver-wrench text-brand-600"></i> نگهداری و به‌روزرسانی سیستم
        </h3>
        <p class="mb-5 text-xs text-slate-400">پس از آپلود کدهای جدید روی هاست (بدون SSH) از همین‌جا دیتابیس را به‌روز کنید — ساخت جدول جدید، افزودن فیلد جدید و پاکسازی کش‌ها.</p>

        {{-- وضعیت مایگریشن‌ها --}}
        @if (count($pendingMigrations) > 0)
            <div class="mb-4 rounded-2xl border border-amber-300 bg-amber-50 p-4">
                <p class="mb-2 flex items-center gap-2 text-sm font-black text-amber-700">
                    <i class="fa-solid fa-database"></i>
                    {{ count($pendingMigrations) }} مایگریشن در انتظار اجرا است
                </p>
                <ul class="mb-4 list-inside list-disc space-y-0.5 font-mono text-[11px] leading-relaxed text-amber-800">
                    @foreach ($pendingMigrations as $migration)
                        <li>{{ $migration }}</li>
                    @endforeach
                </ul>
                <p class="mb-4 text-xs text-amber-700">
                    جدول جدید یا فیلد جدیدی که کدهای تازه اضافه می‌کنند، تا زمان اجرای این دکمه در دیتابیس ساخته نمی‌شود و ممکن است سایت خطا بدهد.
                </p>
                <form method="POST" action="{{ route('admin.maintenance.migrate') }}" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='در حال اجرا…';">
                    @csrf
                    <button type="submit" class="a-btn-primary !bg-amber-600 shadow-amber-600/30 hover:!bg-amber-700">
                        <i class="fa-solid fa-play"></i> اجرای مایگریشن‌ها (به‌روزرسانی دیتابیس)
                    </button>
                </form>
            </div>
        @else
            <div class="mb-4 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-bold text-emerald-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                دیتابیس به‌روز است — همه مایگریشن‌ها اجرا شده‌اند.
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-2">
            {{-- پاکسازی کش --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <h4 class="mb-1.5 flex items-center gap-2 text-sm font-black text-slate-700">
                    <i class="fa-solid fa-broom text-brand-600"></i> پاکسازی کش‌ها
                </h4>
                <p class="mb-3 text-xs leading-relaxed text-slate-400">
                    اگر بعد از آپلود کد جدید، تغییرات را نمی‌بینید یا خطای «view not found» گرفتید، کش‌های config، route، view و cache را پاک کنید.
                </p>
                <form method="POST" action="{{ route('admin.maintenance.cache') }}" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='در حال پاکسازی…';">
                    @csrf
                    <button type="submit" class="a-btn-ghost !px-4 !py-2 text-xs">
                        <i class="fa-solid fa-bolt"></i> پاکسازی همه کش‌ها
                    </button>
                </form>
            </div>

            {{-- لینک storage --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <h4 class="mb-1.5 flex items-center gap-2 text-sm font-black text-slate-700">
                    <i class="fa-solid fa-link text-brand-600"></i> لینک پوشه storage
                </h4>
                <p class="mb-3 text-xs leading-relaxed text-slate-400">
                    اگر تصاویر آپلودی (آواتار، نمونه‌کار، لوگو) نمایش داده نمی‌شوند، این دکمه symlink پوشه storage را می‌سازد.
                </p>
                <form method="POST" action="{{ route('admin.maintenance.storage') }}" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='در حال ساخت…';">
                    @csrf
                    <button type="submit" class="a-btn-ghost !px-4 !py-2 text-xs">
                        <i class="fa-solid fa-folder-open"></i> ساخت / بررسی storage:link
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
