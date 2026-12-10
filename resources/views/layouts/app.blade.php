<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- ═════════════ Google Analytics / GTM — درست بعد از تگ head ═════════════
         هم شناسهٔ کوتاه (G-… / GTM-…) و هم کل کد اسکریپت (snippet کامل) پشتیبانی می‌شود؛
         سیستم خودکار تشخیص می‌دهد و مطابق توصیهٔ گوگل در بالاترین نقطهٔ head تزریق می‌کند. --}}
    @php
        $gaSnippet  = trim((string) $settings->google_analytics_id);
        $gtmSnippet = trim((string) $settings->google_tag_manager_id);

        // snippet کامل اسکریپت یا فقط یک شناسه؟
        $isSnippet = fn (string $v): bool => str_contains($v, '<script') || str_contains($v, '<!--');

        // استخراج شناسه از هر ورودی (شناسهٔ خالی یا داخل snippet)
        // توجه: m[0] — کل تطبیق (مثلاً GTM-XXXXX)، نه فقط گروه جایگزین
        $extractId = function (string $v): ?string {
            return preg_match('/\b(?:GTM|G|UA|YT|MO|AW)-[A-Za-z0-9_-]{3,}/', $v, $m) ? $m[0] : null;
        };

        $gaId  = $gaSnippet  !== '' ? $extractId($gaSnippet)  : null;
        $gtmId = $gtmSnippet !== '' ? $extractId($gtmSnippet) : null;
    @endphp

    @if ($gaSnippet !== '' && $isSnippet($gaSnippet))
        {{-- کد کامل paste شده — همان‌طور که هست تزریق می‌شود --}}
        {!! $gaSnippet !!}
    @elseif ($gaId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    @if ($gtmSnippet !== '' && $isSnippet($gtmSnippet))
        {!! $gtmSnippet !!}
    @elseif ($gtmId)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ═════════════ SEO پایه ═════════════ --}}
    <title>{{ $settings->t('site_title') }}</title>
    <meta name="description" content="{{ $settings->t('meta_description') }}">
    <meta name="author" content="{{ $info->t('name') }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#0b1220">
    <meta name="format-detection" content="telephone=no">

    {{-- ═════════════ کلیدواژه‌ها (برای برخی موتورها و مدل‌های AI) ═════════════ --}}
    @if ($settings->t('meta_keywords'))
        <meta name="keywords" content="{{ $settings->t('meta_keywords') }}">
    @endif

    {{-- ═════════════ تأیید مالکیت موتورهای جستجو ═════════════ --}}
    @if (!empty($settings->google_site_verification))
        <meta name="google-site-verification" content="{{ $settings->google_site_verification }}">
    @endif
    @if (!empty($settings->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $settings->bing_site_verification }}">
    @endif
    @if (!empty($settings->yandex_site_verification))
        <meta name="yandex-verification" content="{{ $settings->yandex_site_verification }}">
    @endif

    {{-- ═════════════ Canonical + Hreflang (چندزبانه) ═════════════ --}}
    @php
        // آدرس فعلی بدون پارامترهای اضافه، برای هر دو زبان می‌سازیم
        $canonicalUrl = route('home', ['locale' => app()->getLocale()]);
        $urlFa        = route('home', ['locale' => 'fa']);
        $urlEn        = route('home', ['locale' => 'en']);
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="fa" href="{{ $urlFa }}">
    <link rel="alternate" hreflang="en" href="{{ $urlEn }}">
    <link rel="alternate" hreflang="x-default" href="{{ $urlEn }}">

    {{-- ═════════════ Open Graph ═════════════ --}}
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="{{ $info->t('name') }}">
    <meta property="og:title" content="{{ $info->t('name') }} | {{ $info->t('job_title') }}">
    <meta property="og:description" content="{{ $settings->t('meta_description') }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'fa' ? 'fa_IR' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'fa' ? 'en_US' : 'fa_IR' }}">
    @php
        // اولویت با تصویر اختصاصی og_image، در غیر این‌صورت آواتار پروفایل استفاده می‌شود
        // (URL باید مطلق باشد وگرنه کرالرهای شبکه‌های اجتماعی تصویر را نمی‌بینند)
        $shareImage = !empty($settings->og_image)
            ? (str_starts_with($settings->og_image, 'http') ? $settings->og_image : asset($settings->og_image))
            : null;
        if (empty($shareImage) && !empty($info->avatar_path)) {
            $shareImage = asset($info->avatar_path);
        }
    @endphp
    @if (!empty($shareImage))
        <meta property="og:image" content="{{ $shareImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ $info->t('name') }} | {{ $info->t('job_title') }}">
    @endif

    {{-- ═════════════ Twitter Card ═════════════ --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $info->t('name') }} | {{ $info->t('job_title') }}">
    <meta name="twitter:description" content="{{ $settings->t('meta_description') }}">
    @if (!empty($shareImage))
        <meta name="twitter:image" content="{{ $shareImage }}">
    @endif

    {{-- ═════════════ آیکون‌ها ═════════════ --}}
    @php
        // فاوآیکون اختصاصی ادمین یا پیش‌فرض قالب (حرف اول برند)
        $faviconUrl   = !empty($settings->favicon) ? asset($settings->favicon) : null;
        $defaultIcon  = "data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%230b1220'/><text x='50' y='68' font-size='52' font-family='Arial' font-weight='bold' text-anchor='middle' fill='%232dd4bf'>M</text></svg>";
    @endphp
    <link rel="icon" href="{{ $faviconUrl ?? $defaultIcon }}">
    @if ($faviconUrl)
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @else
        <link rel="apple-touch-icon" href="{{ $defaultIcon }}">
    @endif

    {{--
        نکتهٔ مهم دربارهٔ کلیدهای JSON-LD در Blade (کلیدهای schema.org مثل "context" و "type" که با @ شروع می‌شوند):
        وقتی این کلیدها «داخل بلوک کد PHP» ساخته می‌شوند، همیشه با یک @ بنویسید: 'context' با @ تکی.
        علت: در Laravel (متد compileString)، اول storeUncompiledBlocks محتوای بلوک‌های کد PHP
        را جدا و به‌صورت placeholder ذخیره می‌کند و در پایان restoreRawContent
        دقیقاً همان متن را دست‌نخورده برمی‌گرداند؛ یعنی اسکن دایرکتیوهای Blade هیچ‌وقت
        محتوای بلوک کد PHP را نمی‌بیند. اما اگر @@context بنویسید، هر دو علامت @ به‌صورت
        متن خام در JSON خروجی چاپ می‌شوند و کل Schema برای گوگل نامعتبر
        می‌شود — این باگ واقعی در نسخهٔ قبلی کد وجود داشت و رفع شد.
        (توجه: متن کامنت‌های Blade نباید عبارت «php@» معکوس‌شده یعنی php با @ اول را داشته باشد؛
        چون Blade قبل از حذف کامنت‌ها، بازکنندهٔ بلوک کد PHP را در کل فایل جست‌وجو می‌کند!)
    --}}
    {{-- ═════════════ Structured Data (JSON-LD) — کلید دیده‌شدن در جستجوی AI ═════════════ --}}
    @php
        $avatarUrl = !empty($info->avatar_path) ? asset($info->avatar_path) : null;

        // sameAs فقط باید لینک به پروفایل/صفحات وب باشد، نه mailto: یا tel:
        $sameAsLinks = collect($socials)
            ->pluck('url')
            ->filter(fn ($url) => str_starts_with($url, 'http'))
            ->values()
            ->all();

        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $info->t('name'),
            'alternateName' => $info->name_en,
            'jobTitle' => $info->t('job_title'),
            'description' => $settings->t('meta_description') ?: $info->t('tagline'),
            'url' => $canonicalUrl,
            'sameAs' => $sameAsLinks,
            'knowsAbout' => $info->jobTitles(),
            'knowsLanguage' => ['fa', 'en'],
        ];
        if ($avatarUrl) {
            $personSchema['image'] = $avatarUrl;
        }
        if (!empty($info->t('email'))) {
            $personSchema['email'] = $info->t('email');
        }
        if (!empty($info->t('phone'))) {
            $phoneDigits = preg_replace('/[^0-9+]/', '', (string) $info->t('phone'));
            if ($phoneDigits !== '') {
                $personSchema['telephone'] = str_starts_with($phoneDigits, '0') ? '+98' . substr($phoneDigits, 1) : $phoneDigits;
            }
        }
        if (!empty($info->t('city'))) {
            $personSchema['address'] = [
                '@type' => 'PostalAddress',
                'addressLocality' => $info->t('city'),
                'addressCountry' => 'IR',
            ];
        }

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $settings->t('site_title'),
            'url' => $canonicalUrl,
            'inLanguage' => app()->getLocale(),
            'description' => $settings->t('meta_description'),
        ];

        // ProfilePage — صفحه رزومه که درباره یک Person است؛ کلیدی برای موتورهای AI
        $profilePageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'dateModified' => optional($info->updated_at)->toIso8601String(),
            'mainEntity' => $personSchema,
            'inLanguage' => app()->getLocale(),
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($personSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode($profilePageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    {{-- ═════════════ بلوک‌های JSON-LD سفارشی ادمین (هر بلوک با یک خط خالی جدا می‌شود) ═════════════ --}}
    @if (!empty($settings->custom_jsonld))
        @foreach (preg_split('/\n\s*\n/', trim($settings->custom_jsonld)) as $ldBlock)
            @if (trim($ldBlock) !== '')
                <script type="application/ld+json">
                    {!! trim($ldBlock) !!}
                </script>
            @endif
        @endforeach
    @endif

    {{-- ═════════════ Preconnect برای منابع خارجی باقی‌مانده (گreator گوگل) ═════════════ --}}
    @if ($gaId || $gtmId)
        <link rel="preconnect" href="https://www.googletagmanager.com">
    @endif

    {{-- ═════════════ منابع سلف‌هاست — بدون CDN خارجی (سرعت) ═════════════
         فونت وزیرمتن، Font Awesome و CSS انیمیشن AOS همه لوکال اند؛
         فقط یک اتصال HTTPS لازم است و فونت‌ها از بار اول کش می‌شوند. --}}
    <link rel="preload" as="style" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/Vazirmatn-Regular.woff2') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/Vazirmatn-Black.woff2') }}" crossorigin>
    @if (!empty($info->avatar_path))
        <link rel="preload" as="image" href="{{ asset($info->avatar_path) }}" fetchpriority="high">
    @endif
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome/css/all.min.css') }}?v={{ filemtime(public_path('fonts/fontawesome/css/all.min.css')) }}">


    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 96px; }

        /* الگوی گرید پس‌زمینه */
        .bg-grid {
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 40%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 40%, transparent 100%);
        }

        /* منوی اسکرول فعال */
        .nav-link.active { color: #5eead4; }
        .nav-link.active::after { transform: scaleX(1); }
        .nav-link::after {
            content: '';
            position: absolute;
            inset-inline-start: 0;
            bottom: -6px;
            width: 100%;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, #14b8a6, #38bdf8);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .3s ease;
        }

        /* کرسر افکت تایپ */
        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 1em;
            margin-inline-start: 4px;
            background: #2dd4bf;
            animation: blink 1s step-end infinite;
            vertical-align: -0.15em;
        }
        @keyframes blink { 50% { opacity: 0; } }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* مودال نمونه‌کار: انیمیشن ورود */
        @keyframes pm-pop {
            from { opacity: 0; transform: scale(.95) translateY(16px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        #portfolio-modal .pm-shell { animation: pm-pop .38s cubic-bezier(.16, 1, .3, 1) both; }

        /* لایت‌باکس تمام‌صفحه */
        @keyframes pm-fade { from { opacity: 0; } to { opacity: 1; } }
        #portfolio-lightbox { animation: pm-fade .25s ease both; }
        #portfolio-lightbox img { animation: pm-pop .3s cubic-bezier(.16, 1, .3, 1) both; }

        /* اسکرول‌بار باریک بندانگشتی‌ها و جزئیات مودال */
        .pm-thumbs::-webkit-scrollbar { height: 6px; }
        .pm-thumbs::-webkit-scrollbar-track { background: transparent; }
        .pm-thumbs::-webkit-scrollbar-thumb { background: #182444; border-radius: 8px; }
        .pm-thumbs::-webkit-scrollbar-thumb:hover { background: #2dd4bf; }
        .pm-details::-webkit-scrollbar { width: 6px; }
        .pm-details::-webkit-scrollbar-track { background: transparent; }
        .pm-details::-webkit-scrollbar-thumb { background: #182444; border-radius: 8px; }

        /* اسکرول‌بار */
        ::-webkit-scrollbar { width: 9px; }
        ::-webkit-scrollbar-track { background: #0b1220; }
        ::-webkit-scrollbar-thumb { background: #182444; border-radius: 8px; }
        ::-webkit-scrollbar-thumb:hover { background: #2dd4bf; }

        ::selection { background: rgba(45, 212, 191, 0.3); color: #fff; }
        .dir-ltr{
            direction: ltr;
        }
    </style>

    {{-- ═════════════ اسکریپت‌های سفارشی head (کدهای آماری، Clarity، Yektanet و ...) ═════════════ --}}
    @if (!empty($settings->custom_head_scripts))
        {!! $settings->custom_head_scripts !!}
    @endif
</head>
<body class="bg-navy-900 font-sans text-slate-300 antialiased">

{{-- ═════════════ Google Tag Manager (noscript) ═════════════ --}}
@if (!empty($settings->google_tag_manager_id))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId ?? $settings->google_tag_manager_id }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif

@php
    $navItems = [];
    if ($settings->show_about)        $navItems[] = ['id' => 'about',        'label' => __('app.nav.about')];
    if ($settings->show_shop)         $navItems[] = ['id' => 'shop',         'label' => __('app.nav.shop')];
    if ($settings->show_mallona)      $navItems[] = ['id' => 'mallona',      'label' => __('app.nav.mallona')];
    if ($settings->show_experience)   $navItems[] = ['id' => 'experience',   'label' => __('app.nav.experience')];
    if ($settings->show_education)    $navItems[] = ['id' => 'education',    'label' => __('app.nav.education')];
    if ($settings->show_skills)       $navItems[] = ['id' => 'skills',       'label' => __('app.nav.skills')];
    if ($settings->show_portfolios)   $navItems[] = ['id' => 'portfolios',   'label' => __('app.nav.portfolio')];
    if ($settings->show_testimonials) $navItems[] = ['id' => 'testimonials', 'label' => __('app.nav.testimonials')];
    if ($settings->show_contact)      $navItems[] = ['id' => 'contact',      'label' => __('app.nav.contact')];
    $otherLocale = app()->getLocale() === 'fa' ? 'en' : 'fa';
@endphp

{{-- ═════════════════════════ ناوبری ═════════════════════════ --}}
<header id="main-nav" class=" inset-x-0 top-0 z-50 transition-all duration-300">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 lg:px-8" aria-label="{{ __('app.nav.main_nav') ?? 'Main navigation' }}">
        <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
           class="flex h-11  items-center justify-center rounded-2xl from-brand-400 to-sky-500 text-base font-black text-navy-950 shadow-lg transition hover:scale-105 dir-ltr"
           aria-label="{{ $info->t('name') }}">
            @if (!empty($settings->logo))
                <img src="{{ asset($settings->logo) }}" alt="{{ $info->t('name') }} | {{ $info->t('job_title') }}" class="h-11 w-auto object-contain" loading="eager">
            @else
            <svg width="180" height="44" viewBox="0 0 180 44" xmlns="http://www.w3.org/2000/svg" style="margin-right: -70px" role="img" aria-label="{{ $info->t('name') }} logo">
                <defs>
                    <linearGradient id="sealGrad3" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#33D6B9"></stop>
                        <stop offset="100%" stop-color="#1AA88F"></stop>
                    </linearGradient>
                </defs>
                <polygon points="22,3 38.45,12.5 38.45,31.5 22,41 5.55,31.5 5.55,12.5" fill="url(#sealGrad3)" stroke="#E0AC4E" stroke-width="1.6"></polygon>
                <g stroke="#16211D" stroke-width="1.3" stroke-opacity="0.85">
                    <line x1="22" y1="16" x2="15.5" y2="27"></line>
                    <line x1="22" y1="16" x2="28.5" y2="27"></line>
                    <line x1="15.5" y1="27" x2="28.5" y2="27"></line>
                </g>
                <g fill="#16211D">
                    <circle cx="22" cy="16" r="2.3"></circle>
                    <circle cx="15.5" cy="27" r="2.3"></circle>
                    <circle cx="28.5" cy="27" r="2.3"></circle>
                </g>
                <text x="50" y="29" font-family="'Outfit','Segoe UI',sans-serif" font-weight="600" font-size="22" letter-spacing="-0.3">
                    <tspan fill="#F4EFE4">web</tspan><tspan fill="#E0AC4E">lak</tspan>
                </text>
            </svg>
            @endif
        </a>

        {{-- لینک‌ها --}}
        <ul class="hidden items-center gap-7 lg:flex">
            @foreach ($navItems as $item)
                <li>
                    <a href="#{{ $item['id'] }}" data-spy="{{ $item['id'] }}"
                       class="nav-link relative text-sm font-bold text-slate-300 transition hover:text-brand-300">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-3">
            {{-- سوییچ زبان --}}
            <a href="{{ route('lang.switch', $otherLocale) }}"
               class="flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-black text-slate-300 transition hover:border-brand-400/40 hover:text-brand-300"
               title="{{ __('app.nav.switch_lang') }}"
               hreflang="{{ $otherLocale }}"
               rel="alternate">
                <i class="fa-solid fa-globe text-brand-400" aria-hidden="true"></i>
                {{ $otherLocale === 'fa' ? 'فارسی' : 'English' }}
            </a>

            {{-- همبرگر موبایل --}}
            <button id="nav-burger" class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white lg:hidden" aria-label="{{ __('app.nav.open_menu') ?? 'Open menu' }}" aria-expanded="false" aria-controls="nav-mobile">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </nav>

    {{-- منوی موبایل --}}
    <div id="nav-mobile" class="hidden border-t border-white/10 bg-navy-950/95 backdrop-blur-xl lg:hidden">
        <ul class="mx-auto max-w-6xl space-y-1 px-5 py-4">
            @foreach ($navItems as $item)
                <li>
                    <a href="#{{ $item['id'] }}" class="mobile-link block rounded-xl px-4 py-3 text-sm font-bold text-slate-300 transition hover:bg-white/5 hover:text-brand-300">
                        <i class="fa-solid fa-angle-{{ app()->getLocale() === 'fa' ? 'left' : 'right' }} me-2 text-brand-400" aria-hidden="true"></i>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</header>

{{-- ═════════════════════════ محتوا ═════════════════════════ --}}
<main>
    {{-- توست پیام موفقیت فرم تماس --}}
    @if (session('contact_success'))
        <div id="flash-toast"
             class="fixed top-24 start-1/2 z-[70] flex -translate-x-1/2 items-center gap-3 rounded-2xl border border-brand-400/30 bg-navy-800/95 px-6 py-4 text-sm font-bold text-white shadow-2xl shadow-brand-500/20 backdrop-blur transition-all duration-400"
             dir="auto" role="status" aria-live="polite">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-400/15 text-brand-300">
                <i class="fa-solid fa-check" aria-hidden="true"></i>
            </span>
            {{ session('contact_success') }}
        </div>
    @endif

    @yield('content')
</main>

{{-- ═════════════════════════ فوتر ═════════════════════════ --}}
<footer class="border-t border-white/10 bg-navy-950/60 py-10">
    <div class="mx-auto flex max-w-6xl flex-col items-center gap-5 px-5 lg:px-8">
        <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
           class="flex h-12 items-center justify-center rounded-2xl from-brand-400 to-sky-500 text-lg font-black text-navy-950 dir-ltr"
           aria-label="{{ $info->t('name') }}">
            @if (!empty($settings->logo))
                <img src="{{ asset($settings->logo) }}" alt="{{ $info->t('name') }} | {{ $info->t('job_title') }}" class="h-12 w-auto object-contain" loading="lazy">
            @else
            <svg width="180" height="44" viewBox="0 0 180 44" xmlns="http://www.w3.org/2000/svg" style="margin-right: -53px" role="img" aria-label="{{ $info->t('name') }} logo">
                <defs>
                    <linearGradient id="sealGrad4" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#33D6B9"></stop>
                        <stop offset="100%" stop-color="#1AA88F"></stop>
                    </linearGradient>
                </defs>
                <polygon points="22,3 38.45,12.5 38.45,31.5 22,41 5.55,31.5 5.55,12.5" fill="url(#sealGrad4)" stroke="#E0AC4E" stroke-width="1.6"></polygon>
                <g stroke="#16211D" stroke-width="1.3" stroke-opacity="0.85">
                    <line x1="22" y1="16" x2="15.5" y2="27"></line>
                    <line x1="22" y1="16" x2="28.5" y2="27"></line>
                    <line x1="15.5" y1="27" x2="28.5" y2="27"></line>
                </g>
                <g fill="#16211D">
                    <circle cx="22" cy="16" r="2.3"></circle>
                    <circle cx="15.5" cy="27" r="2.3"></circle>
                    <circle cx="28.5" cy="27" r="2.3"></circle>
                </g>
                <text x="50" y="29" font-family="'Outfit','Segoe UI',sans-serif" font-weight="600" font-size="22" letter-spacing="-0.3">
                    <tspan fill="#F4EFE4">web</tspan><tspan fill="#E0AC4E">lak</tspan>
                </text>
            </svg>
            @endif
        </a>

        <div class="flex items-center gap-2">
            @foreach ($socials as $social)
                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer me" title="{{ $social->platform }}"
                   class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-400 transition hover:border-brand-400/50 hover:text-brand-300">
                    <i class="{{ $social->icon }}" aria-hidden="true"></i>
                    <span class="sr-only">{{ $social->platform }}</span>
                </a>
            @endforeach
        </div>

        <p class="text-center text-xs leading-relaxed text-slate-500">
            © {{ now()->year }} {{ $info->t('name') }} — {{ $settings->t('footer_text') }}
        </p>
    </div>
</footer>

{{-- دکمه بازگشت به بالا --}}
<button id="back-to-top"
        class="fixed bottom-6 end-6 z-40 flex h-11 w-11 translate-y-20 items-center justify-center rounded-xl bg-brand-500 text-navy-950 opacity-0 shadow-lg shadow-brand-500/40 transition-all hover:bg-brand-400"
        aria-label="{{ __('app.nav.back_to_top') ?? 'بازگشت به بالا' }}">
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

{{-- ═════════════════════════ اسکریپت‌ها ═════════════════════════ --}}
<script src="{{ asset('js/aos.js') }}"></script>
<script>
    // انیمیشن اسکرول
    AOS.init({ once: true, duration: 700, offset: 60, easing: 'ease-out-cubic' });

    // ناوبری هنگام اسکرول
    const nav = document.getElementById('main-nav');
    const backToTop = document.getElementById('back-to-top');

    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY > 30;
        nav.classList.toggle('bg-navy-950/85', scrolled);
        nav.classList.toggle('backdrop-blur-xl', scrolled);
        nav.classList.toggle('shadow-lg', scrolled);
        nav.classList.toggle('shadow-black/20', scrolled);

        // دکمه بازگشت به بالا
        const showTop = window.scrollY > 500;
        backToTop.classList.toggle('opacity-0', !showTop);
        backToTop.classList.toggle('translate-y-20', !showTop);

        // اسکرول‌اسپای
        let current = '';
        document.querySelectorAll('section[id]').forEach((section) => {
            if (window.scrollY >= section.offsetTop - 140) current = section.id;
        });
        document.querySelectorAll('.nav-link').forEach((link) => {
            link.classList.toggle('active', link.dataset.spy === current);
        });
    }, { passive: true });

    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // منوی موبایل
    const burger = document.getElementById('nav-burger');
    const mobileMenu = document.getElementById('nav-mobile');
    burger.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.toggle('hidden');
        burger.setAttribute('aria-expanded', String(!isHidden));
    });
    document.querySelectorAll('.mobile-link').forEach((link) => {
        link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });

    // افکت تایپ
    (function () {
        const roles = @json($info->jobTitles());
        const el = document.getElementById('typing-text');
        if (!el || !roles.length) return;

        let roleIndex = 0, charIndex = 0, deleting = false;

        function tick() {
            const current = roles[roleIndex];
            el.textContent = current.slice(0, charIndex);

            if (!deleting && charIndex < current.length) {
                charIndex++;
                setTimeout(tick, 70);
            } else if (!deleting) {
                deleting = true;
                setTimeout(tick, 1800);
            } else if (charIndex > 0) {
                charIndex--;
                setTimeout(tick, 38);
            } else {
                deleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                setTimeout(tick, 400);
            }
        }
        tick();
    })();

    // انیمیشن نوار مهارت‌ها
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.style.width = entry.target.dataset.level + '%';
                skillObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });
    document.querySelectorAll('.skill-bar-fill').forEach((bar) => skillObserver.observe(bar));

    // فیلتر نمونه‌کارها
    document.querySelectorAll('.portfolio-filter').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.portfolio-filter').forEach((b) => {
                b.classList.remove('bg-brand-500', 'text-navy-950', 'border-brand-500');
                b.classList.add('border-white/10', 'bg-white/5', 'text-slate-300');
            });
            btn.classList.add('bg-brand-500', 'text-navy-950', 'border-brand-500');
            btn.classList.remove('border-white/10', 'bg-white/5', 'text-slate-300');

            const filter = btn.dataset.filter;
            document.querySelectorAll('.portfolio-item').forEach((card) => {
                const show = filter === '*' || card.dataset.category === filter;
                card.classList.toggle('hidden', !show);
            });
        });
    });

    // ═══════════ مودال و گالری نمونه‌کار ═══════════
    (() => {
        const isFa = document.documentElement.lang === 'fa';
        const faNum = (v) => isFa ? String(v).replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]) : String(v);

        const modal = document.getElementById('portfolio-modal');
        if (!modal) return;

        const pmImage       = document.getElementById('pm-image');
        const pmPlaceholder = document.getElementById('pm-placeholder');
        const pmInitial     = document.getElementById('pm-initial');
        const pmPrev        = document.getElementById('pm-prev');
        const pmNext        = document.getElementById('pm-next');
        const pmCounter     = document.getElementById('pm-counter');
        const pmExpand      = document.getElementById('pm-expand');
        const pmThumbs      = document.getElementById('pm-thumbs');
        const pmDetails     = document.getElementById('pm-details');

        const lightbox  = document.getElementById('portfolio-lightbox');
        const lbImage   = document.getElementById('lb-image');
        const lbPrev    = document.getElementById('lb-prev');
        const lbNext    = document.getElementById('lb-next');
        const lbCounter = document.getElementById('lb-counter');

        let slides = [];
        let index  = 0;
        let alt    = '';

        const multiple = () => slides.length > 1;

        // بارگذاری نرم تصویر با محو شدن
        function fadeSwap(img, url) {
            if (!img || !url) return;
            img.style.opacity = '0';
            const pre = new Image();
            pre.onload = () => {
                img.src = url;
                requestAnimationFrame(() => { img.style.opacity = '1'; });
            };
            pre.src = url;
        }

        function buildThumbs() {
            if (!pmThumbs) return;
            pmThumbs.innerHTML = '';
            slides.forEach((url, i) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ml-2 h-16 w-24 shrink-0 overflow-hidden rounded-xl border border-white/10 transition hover:opacity-90';

                const img = document.createElement('img');
                img.src = url;
                img.alt = '';
                img.loading = 'lazy';
                img.className = 'h-full w-full object-cover';

                btn.appendChild(img);
                btn.addEventListener('click', () => { index = i; renderStage(); });
                pmThumbs.appendChild(btn);
            });
        }

        function renderStage() {
            if (!slides.length) {
                pmImage?.classList.add('hidden');
                pmPlaceholder?.classList.remove('hidden');
                pmPrev?.classList.add('hidden');
                pmNext?.classList.add('hidden');
                pmCounter?.classList.add('hidden');
                pmExpand?.classList.add('hidden');
                pmThumbs?.classList.add('hidden');
                return;
            }

            pmPlaceholder?.classList.add('hidden');
            pmImage?.classList.remove('hidden');
            fadeSwap(pmImage, slides[index]);
            if (pmImage) pmImage.alt = alt;

            pmPrev?.classList.toggle('hidden', !multiple());
            pmNext?.classList.toggle('hidden', !multiple());
            pmCounter?.classList.toggle('hidden', !multiple());
            if (pmCounter) pmCounter.textContent = faNum(index + 1) + ' / ' + faNum(slides.length);

            if (pmThumbs) {
                pmThumbs.classList.toggle('hidden', !multiple());
                [...pmThumbs.children].forEach((btn, i) => {
                    btn.classList.toggle('ring-2', i === index);
                    btn.classList.toggle('ring-brand-400', i === index);
                    btn.classList.toggle('opacity-100', i === index);
                    btn.classList.toggle('opacity-50', i !== index);
                });
                pmThumbs.children[index]?.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }

        function go(i) {
            if (!slides.length) return;
            index = (i + slides.length) % slides.length;
            renderStage();
            if (lightbox && !lightbox.classList.contains('hidden')) updateLightbox();
        }

        function openModal(article) {
            try { slides = JSON.parse(article.dataset.gallery || '[]'); } catch (e) { slides = []; }
            alt = article.dataset.title || '';
            index = 0;

            if (pmInitial) pmInitial.textContent = article.dataset.initial || '★';
            buildThumbs();

            const tpl = article.querySelector('.portfolio-data');
            if (pmDetails) pmDetails.innerHTML = tpl ? tpl.innerHTML : '';

            renderStage();
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            closeLightbox();
            document.body.style.overflow = '';
        }

        // ─── لایت‌باکس تمام‌صفحه ───
        function updateLightbox() {
            if (!lightbox) return;
            fadeSwap(lbImage, slides[index]);
            if (lbImage) lbImage.alt = alt;
            if (lbCounter) lbCounter.textContent = faNum(index + 1) + ' / ' + faNum(slides.length);
            lbPrev?.classList.toggle('hidden', !multiple());
            lbNext?.classList.toggle('hidden', !multiple());
            lbCounter?.classList.toggle('hidden', !multiple());
        }

        function openLightbox() {
            if (!lightbox || !slides.length) return;
            updateLightbox();
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        }

        function closeLightbox() {
            if (!lightbox) return;
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        }

        // ─── رویدادها ───
        document.querySelectorAll('.portfolio-item [data-open]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const article = trigger.closest('.portfolio-item');
                if (article) openModal(article);
            });
        });

        modal.addEventListener('click', (e) => {
            if (!e.target.closest('.pm-shell')) closeModal();
        });

        pmPrev?.addEventListener('click', () => go(index - 1));
        pmNext?.addEventListener('click', () => go(index + 1));
        pmExpand?.addEventListener('click', openLightbox);
        pmImage?.addEventListener('click', openLightbox);

        lbPrev?.addEventListener('click', () => go(index - 1));
        lbNext?.addEventListener('click', () => go(index + 1));
        lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });

        document.querySelectorAll('[data-close-modal]').forEach((btn) => btn.addEventListener('click', closeModal));
        document.querySelectorAll('[data-close-lightbox]').forEach((btn) => btn.addEventListener('click', closeLightbox));

        // کیبورد: Esc برای بستن، فلش‌ها برای جابه‌جایی (در فارسی جهت فلش‌ها معکوس است)
        document.addEventListener('keydown', (e) => {
            const lbOpen = lightbox && !lightbox.classList.contains('hidden');
            const mOpen  = !modal.classList.contains('hidden');

            if (e.key === 'Escape') {
                if (lbOpen) closeLightbox();
                else if (mOpen) closeModal();
                return;
            }

            if (!mOpen) return;

            const back  = isFa ? 'ArrowRight' : 'ArrowLeft';
            const forth = isFa ? 'ArrowLeft'  : 'ArrowRight';

            if (e.key === back)  go(index - 1);
            if (e.key === forth) go(index + 1);
        });
    })();

    // توست فلش
    const toast = document.getElementById('flash-toast');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-16px)';
            setTimeout(() => toast.remove(), 400);
        }, 4500);
    }
</script>

{{-- ═════════════ اسکریپت‌های سفارشی انتهای بدنه ═════════════ --}}
@if (!empty($settings->custom_body_scripts))
    {!! $settings->custom_body_scripts !!}
@endif
</body>
</html>
