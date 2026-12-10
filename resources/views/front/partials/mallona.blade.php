{{-- ═════════════ معرفی پلتفرم InstaShop — mallona.ir (فروشگاه‌ساز اینستاگرامی) ═════════════ --}}
@if ($settings->show_mallona)
@php
    $isFa      = app()->getLocale() === 'fa';
    $mallonaUrl   = 'https://mallona.ir';
    $mallonaSell  = 'https://mallona.ir/seller';   // پنل فروشنده (ثبت‌نام فقط با موبایل)
    $mallonaShops = 'https://mallona.ir/shop';     // بازار همهٔ فروشگاه‌ها
    $mallonaFeat  = [
        ['icon' => 'fa-at',                  'fa' => ['t' => 'لینک اختصاصی، سایت مجزا',      'd' => 'mallona.ir/@پیج‌شما — یک فروشگاه واقعی با هویت مستقل، نه فقط یک لینک بیو ساده.'],
                                              'en' => ['t' => 'Your own link & site',        'd' => 'mallona.ir/@your_page — a real storefront with its own identity, not just a bio link.']],
        ['icon' => 'fa-mobile-screen-button','fa' => ['t' => 'ثبت‌نامِ ۱۰ ثانیه‌ای',          'd' => 'فقط شمارهٔ موبایل و آیدی اینستاگرام؛ بدون رمز عبور، بدون ایمیل، بدون دردسر.'],
                                              'en' => ['t' => '10-second sign-up',           'd' => 'Just your mobile number and Instagram ID — no password, no email, no hassle.']],
        ['icon' => 'fa-credit-card',         'fa' => ['t' => '۱۲ درگاه پرداخت امن ایرانی',   'd' => 'زرین‌پال، زیبال، سداد، به‌پرداخت و... مشتری هر جا راحت پرداخت می‌کند.'],
                                              'en' => ['t' => '12 secure local gateways',    'd' => 'Zarinpal, Zibal, Sadad, Be-Pardakht and more — customers pay with ease.']],
        ['icon' => 'fa-wallet',              'fa' => ['t' => 'کیف پول و تسویهٔ شفاف',        'd' => 'پول فروش مستقیم به کارت بانکی شما واریز می‌شود؛ بدون واسطه و بدون کسر پنهان.'],
                                              'en' => ['t' => 'Wallet & transparent payout', 'd' => 'Sales money goes straight to your bank card — no middleman, no hidden fees.']],
        ['icon' => 'fa-truck-fast',          'fa' => ['t' => 'ارسال حرفه‌ای',                'd' => 'پست پیشتاز، تیپاکس یا تحویل شخصی + انتخاب روز تحویل توسط مشتری.'],
                                              'en' => ['t' => 'Pro shipping',                'd' => 'Post, TIPAX or personal delivery — plus customer-picked delivery days.']],
        ['icon' => 'fa-chart-line',          'fa' => ['t' => 'گزارش فروش و بازدید',          'd' => 'ببین چه محصولی می‌فروشد، از کجا می‌آید و کِی فروشتان رشد کرده است.'],
                                              'en' => ['t' => 'Sales & traffic reports',     'd' => 'See what sells, where buyers come from and when your growth spiked.']],
    ];
    $mallonaSteps = $isFa
        ? [['ثبت‌نام با موبایل', 'فقط شماره و کد پیامکی'],
           ['ساخت فروشگاه از گوشی', 'محصول، دسته و قیمت'],
           ['لینک را در بیو بگذار', 'mallona.ir/@پیج‌شما'],
           ['سفارش بگیر و تسویه کن', 'پول در کارت شما']]
        : [['Sign up with mobile', 'Just a number & SMS code'],
           ['Build shop on phone', 'Products, categories, prices'],
           ['Put link in your bio', 'mallona.ir/@your_page'],
           ['Sell & get paid', 'Straight to your card']];
    $mallonaBullets = $isFa
        ? [['fa-gift', 'ساخت فروشگاه رایگان، بدون کدنویسی'],
           ['fa-shield-halved', 'پرداخت امن با درگاه‌های بانکی'],
           ['fa-paper-plane', 'اشتراک‌گذاری لینک در همه‌جا'],
           ['fa-headset', 'پشتیبانی واقعی کنار شما']]
        : [['fa-gift', 'Free store builder — zero coding'],
           ['fa-shield-halved', 'Secure payment via bank gateways'],
           ['fa-paper-plane', 'Share your link anywhere'],
           ['fa-headset', 'Real human support']];
    $mallonaStore = $isFa ? 'فروشگاه شما' : 'Your Store';
    $mallonaCur   = $isFa ? 'تومان' : 'Toman';
    $mallonaProducts = $isFa
        ? [['fa-spray-can-sparkles', 'from-pink-500/25 to-pink-500/5',   'text-pink-300',    'کرم مرطوب‌کننده',     '۴۸۰٬۰۰۰'],
           ['fa-gem',               'from-fuchsia-500/25 to-fuchsia-500/5', 'text-fuchsia-300', 'گردنبند دست‌ساز',    '۷۹۰٬۰۰۰'],
           ['fa-shirt',             'from-orange-400/25 to-orange-400/5',   'text-orange-300',  'شومیز مجلسی',       '۶۵۰٬۰۰۰'],
           ['fa-bag-shopping',      'from-rose-500/25 to-rose-500/5',       'text-rose-300',    'کیف دست‌دوز زنانه',  '۹۸۰٬۰۰۰']]
        : [['fa-spray-can-sparkles', 'from-pink-500/25 to-pink-500/5',   'text-pink-300',    'Moisturizing Cream', '480,000'],
           ['fa-gem',               'from-fuchsia-500/25 to-fuchsia-500/5', 'text-fuchsia-300', 'Handmade Necklace',  '790,000'],
           ['fa-shirt',             'from-orange-400/25 to-orange-400/5',   'text-orange-300',  'Evening Blouse',     '650,000'],
           ['fa-bag-shopping',      'from-rose-500/25 to-rose-500/5',       'text-rose-300',    'Women’s Handbag',    '980,000']];
    $mallonaNiches = $isFa
        ? ['پوشاک و مد', 'زیورآلات دست‌ساز', 'لوازم آرایشی', 'صنایع دستی', 'کافه و دسر خانگی', 'آموزش آنلاین', 'گل و گیاه', 'هنر و گرافیک', 'عطر و عطرسازی', 'اسباب‌بازی و کودک']
        : ['Fashion & Style', 'Handmade Jewelry', 'Beauty & Care', 'Handicrafts', 'Café & Desserts', 'Online Courses', 'Plants & Flowers', 'Art & Design', 'Perfumes', 'Toys & Kids'];
    $mallonaFaq = $isFa
        ? [
            ['ساخت فروشگاه در مالونا هزینه دارد؟', 'نه. ثبت‌نام و ساخت فروشگاه رایگان است و هیچ هزینهٔ راه‌اندازی ندارد؛ فقط شمارهٔ موبایل و آیدی اینستاگرام‌تان کافی است.'],
            ['لینک فروشگاه من چه شکلی می‌شود؟', 'یک لینک اختصاصی روی دامنهٔ mallona.ir می‌گیرید (مثل mallona.ir/@پیج‌شما) و همان را در بیو اینستاگرام می‌گذارید؛ دیگر پاسخ‌دادن به «قیمت چند شد؟» در دایرکت لازم نیست.'],
            ['پول فروش را چطور دریافت می‌کنم؟', 'مشتری آنلاین از میان ۱۲ درگاه پرداخت امن ایرانی پرداخت می‌کند و مبلغ، بدون واسطه و شفاف، مستقیم به کارت بانکی شما تسویه می‌شود.'],
            ['باید برنامه‌نویسی بلد باشم؟', 'خیر؛ فروشگاه کامل را از همان گوشی می‌سازید — محصول، دسته‌بندی، قیمت، ارسال — بدون حتی یک خط کد.'],
            ['ارسال سفارش‌ها چطور انجام می‌شود؟', 'پست پیشتاز، تیپاکس یا تحویل شخصی؛ و روز تحویل را خودِ مشتری موقع پرداخت انتخاب می‌کند.'],
        ]
        : [
            ['Does creating a store on Mallona cost anything?', 'No. Sign-up and store creation are completely free with no setup fee — just your mobile number and Instagram ID.'],
            ['What does my store link look like?', 'You get a dedicated link on the mallona.ir domain (like mallona.ir/@your_page) to put in your Instagram bio — no more answering “what’s the price?” in DMs.'],
            ['How do I receive my sales money?', 'Customers pay online through 12 secure Iranian gateways and the amount is settled transparently, with no middleman, straight to your bank card.'],
            ['Do I need to know coding?', 'Not at all — you build the full store from your phone: products, categories, prices, shipping — zero lines of code.'],
            ['How does shipping work?', 'Express post, TIPAX or personal delivery — and the customer picks their own delivery day at checkout.'],
        ];

    // ─────────────── Structured Data (JSON-LD) — سئوی سکشن مالونا ───────────────
    $mallonaDesc = $isFa
        ? 'مالونا (InstaShop) پلتفرم فروشگاه‌ساز اینستاگرامی است؛ فروشندگان پیج‌های اینستاگرامی با ثبت‌نام ساده و شمارهٔ موبایل، فروشگاه کامل با لینک اختصاصی روی دامنهٔ mallona.ir می‌گیرند: درگاه پرداخت امن ایرانی، کیف پول و تسویهٔ مستقیم به کارت بانکی، ارسال حرفه‌ای و گزارش فروش.'
        : 'Mallona (InstaShop) is an Instagram storefront builder: Instagram sellers sign up in seconds with just a mobile number and get a full store with a dedicated link on the mallona.ir domain — secure local payment gateways, wallet with direct card payout, professional shipping and sales reports.';
    $mallonaAppSchema = [
        '@context'            => 'https://schema.org',
        '@type'                => 'WebApplication',
        'name'                 => $isFa ? 'مالونا — InstaShop' : 'Mallona — InstaShop',
        'alternateName'        => 'InstaShop',
        'url'                  => $mallonaUrl,
        'applicationCategory'  => 'ShoppingApplication',
        'operatingSystem'      => 'Web',
        'browserRequirements'  => 'Requires JavaScript',
        'description'          => $mallonaDesc,
        'inLanguage'           => ['fa', 'en'],
        'offers'               => [
            '@type'         => 'Offer',
            'price'         => '0',
            'priceCurrency' => 'IRR',
            'description'   => $isFa ? 'ساخت فروشگاه رایگان — بدون هزینهٔ راه‌اندازی' : 'Free store creation — no setup fee',
        ],
        'featureList'          => array_map(fn ($f) => $f[$isFa ? 'fa' : 'en']['t'] . ' — ' . $f[$isFa ? 'fa' : 'en']['d'], $mallonaFeat),
        'author'               => ['@type' => 'Person', 'name' => $info->t('name') ?: $info->name_en, 'url' => url()->current()],
    ];
    $mallonaHowtoSchema = [
        '@context'   => 'https://schema.org',
        '@type'       => 'HowTo',
        'name'        => $isFa ? '۴ قدم تا اولین فروش در مالونا' : 'Four steps to your first sale on Mallona',
        'description' => $isFa
            ? 'از ثبت‌نام با موبایل تا گرفتن لینک اختصاصی در بیو اینستاگرام و تسویهٔ پول فروش به کارت شما.'
            : 'From mobile sign-up to putting your dedicated link in your Instagram bio and getting sales paid straight to your card.',
        'totalTime'   => 'PT10M',
        'tool'        => [['@type' => 'HowToTool', 'name' => $isFa ? 'شمارهٔ موبایل' : 'Mobile number'], ['@type' => 'HowToTool', 'name' => $isFa ? 'آیدی اینستاگرام' : 'Instagram ID']],
        'step'        => array_map(fn ($s, $i) => [
            '@type'    => 'HowToStep',
            'position' => $i + 1,
            'name'     => $s[0],
            'text'     => $s[1],
            'url'      => $mallonaSell,
        ], $mallonaSteps, array_keys($mallonaSteps)),
    ];
    $mallonaFaqSchema = [
        '@context'   => 'https://schema.org',
        '@type'       => 'FAQPage',
        'mainEntity'  => array_map(fn ($qa) => [
            '@type'          => 'Question',
            'name'           => $qa[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
        ], $mallonaFaq),
    ];
@endphp
{{-- ═════════════ JSON-LD — سئوی سکشن مالونا (WebApplication + HowTo + FAQ) ═════════════ --}}
<script type="application/ld+json">
    {!! json_encode($mallonaAppSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
    {!! json_encode($mallonaHowtoSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
    {!! json_encode($mallonaFaqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<section id="mallona" class="relative overflow-hidden py-24" aria-label="{{ $isFa ? 'مالونا — فروشگاه‌ساز اینستاگرامی InstaShop' : 'Mallona — InstaShop Instagram storefront builder' }}" itemscope itemtype="https://schema.org/WebApplication">
    <meta itemprop="name" content="{{ $isFa ? 'مالونا — InstaShop' : 'Mallona — InstaShop' }}">
    <meta itemprop="url" content="{{ $mallonaUrl }}">
    <meta itemprop="applicationCategory" content="ShoppingApplication">
    {{-- پس‌زمینه: شفق رنگ‌های برند مالونا --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-grid"></div>
        <div class="absolute -start-24 top-10 h-96 w-96 rounded-full bg-pink-500/10 blur-3xl"></div>
        <div class="absolute end-0 top-1/3 h-80 w-80 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 start-1/3 h-72 w-72 rounded-full bg-orange-500/[0.07] blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-6xl px-5 lg:px-8">
        {{-- عنوان سکشن --}}
        <div class="mb-14 text-center" data-aos="fade-up">
            <span class="chip !border-pink-400/30 !bg-pink-400/10 !text-pink-300 mb-4">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                {{ $isFa ? 'پروژهٔ تازهٔ من — پلتفرم فروش اینستاگرامی' : 'My new project — Instagram commerce platform' }}
            </span>
            <h2 class="sec-title">
                {{ $isFa ? 'پیج اینستاگرامت را به یک' : 'Turn your Instagram page into a' }}
                <span class="bg-gradient-to-l from-pink-400 via-fuchsia-400 to-orange-300 bg-clip-text text-transparent">
                    {{ $isFa ? 'فروشگاه واقعی' : 'real online store' }}
                </span>
                {{ $isFa ? 'تبدیل کن!' : '' }}
            </h2>
            <div class="mx-auto mt-4 h-1 w-20 rounded-full bg-gradient-to-l from-pink-400 via-fuchsia-400 to-orange-300"></div>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-400">
                {{ $isFa
                    ? '«مالونا» را برای فروشنده‌های اینستاگرامی ساختم؛ کسانی که پیج پر از عکس دارند اما فروششان هنوز در دایرکت جار می‌شود. در مالونا با لینک اختصاصی روی دامنهٔ خودم، فروشگاه کامل خودت را داری: درگاه پرداخت امن، کیف پول، ارسال و اپلیکیشن فروشنده — همه آماده؛ فقط محصولت را بگذار و بفروش.'
                    : 'I built «Mallona» for Instagram sellers — people with photo-rich pages whose sales still get lost in DMs. On Mallona you get a full store on my own domain with your own link: secure payments, wallet, shipping and a seller app — everything is ready; just add products and sell.' }}
            </p>
        </div>

        {{-- رگبار زمینه‌های فروش — هر پیجی می‌تواند فروشگاه شود --}}
        <div class="marquee mt-8" dir="ltr" aria-hidden="true">
            <div class="marquee-track">
                @for ($mloop = 0; $mloop < 2; $mloop++)
                    @foreach ($mallonaNiches as $niche)
                        <span class="mx-1.5 inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-white/10 bg-white/[0.04] px-4 py-1.5 text-xs font-bold text-slate-300">
                            <i class="fa-solid fa-hashtag text-[10px] text-pink-400"></i>{{ $niche }}
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>

        {{-- ویترین اصلی: پITCH + موکاپ گوشی — با حاشیهٔ گرادیانی متحرک --}}
        <div class="glass ring-glow relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="100">
            {{-- نوار گرادیانی بالای ویترین — رنگ‌های اینستاگرام --}}
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-l from-pink-500 via-fuchsia-500 to-orange-400"></div>

            <div class="grid gap-10 p-8 md:p-10 lg:grid-cols-[7fr_5fr] lg:items-center">
                {{-- متن معرفی + مزیت‌ها --}}
                <div>
                    <div class="mb-6 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-pink-500 to-fuchsia-600 px-4 py-2 text-sm font-black text-white shadow-lg shadow-pink-500/30">
                            <i class="fa-solid fa-bolt"></i> InstaShop
                        </span>
                        <span class="text-xs font-bold text-slate-400" dir="ltr">mallona.ir</span>
                        <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-[11px] font-black text-emerald-300">
                            {{ $isFa ? 'شروع رایگان — بدون هزینهٔ راه‌اندازی' : 'Free to start — no setup fee' }}
                        </span>
                    </div>

                    <h3 class="mb-4 text-xl font-black leading-relaxed text-white md:text-2xl">
                        {{ $isFa
                            ? 'بیو را با یک لینک ساده پر نکن؛ یک «فروشگاه» بده!'
                            : 'Don’t fill your bio with just a link — hand people a real store!' }}
                    </h3>
                    <p class="mb-7 text-sm leading-8 text-slate-400">
                        {{ $isFa
                            ? 'مشتری در اینستاگرام می‌چرخد، قیمت‌ها را در پست‌ها گم می‌کند و در دایرکت از شما می‌پرسد. در مالونا همان مشتری به فروشگاه شما می‌رسد، راحت انتخاب می‌کند، آنلاین پرداخت می‌کند و روز تحویل را خودش انتخاب می‌کند — و شما فقط «سفارش جدید» را روی گوشی می‌بینید.'
                            : 'On Instagram, customers scroll, lose prices in posts and ask about everything in DMs. On Mallona the same customer lands in your store, picks products, pays online and chooses the delivery day — while you just watch “new order” pop up on your phone.' }}
                    </p>

                    <ul class="mb-8 grid gap-3.5 sm:grid-cols-2">
                        @foreach ($mallonaBullets as [$i, $t])
                            <li class="flex items-center gap-2.5 text-xs font-bold text-slate-300">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-pink-500/15 text-pink-300"><i class="fa-solid {{ $i }} text-xs"></i></span>
                                {{ $t }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ $mallonaSell }}" target="_blank" rel="noopener"
                           class="btn-shine group inline-flex items-center gap-2.5 rounded-2xl bg-gradient-to-l from-pink-500 via-fuchsia-500 to-fuchsia-600 px-7 py-3.5 text-sm font-black text-white shadow-xl shadow-pink-500/30 transition hover:scale-[1.03] hover:shadow-pink-400/40">
                            <i class="fa-solid fa-store"></i>
                            {{ $isFa ? 'شروع رایگان فروشندگی' : 'Start selling for free' }}
                            <i class="fa-solid fa-angle-{{ $isFa ? 'left' : 'right' }} transition-transform group-hover:-translate-x-1"></i>
                        </a>
                        <a href="{{ $mallonaShops }}" target="_blank" rel="noopener" class="f-btn-ghost !py-3.5">
                            <i class="fa-solid fa-shop text-pink-400"></i> {{ $isFa ? 'دیدن فروشگاه‌های فعال' : 'See active shops' }}
                        </a>
                    </div>
                </div>

                {{-- موکاپ گوشی با فروشگاه زنده --}}
                <div class="relative mx-auto w-72 max-w-full sm:w-80">
                    {{-- هالهٔ نور پشت گوشی --}}
                    <div class="absolute inset-0 -z-10 rounded-[3rem] bg-gradient-to-br from-pink-500/25 via-fuchsia-500/15 to-orange-400/20 blur-2xl"></div>

                    <div class="relative rounded-[2.6rem] border border-white/15 bg-navy-950 p-3 shadow-2xl shadow-pink-500/10">
                        {{-- ناچ --}}
                        <div class="absolute inset-x-0 top-3.5 z-10 flex justify-center">
                            <div class="h-5 w-24 rounded-full bg-navy-900"></div>
                        </div>

                        <div class="overflow-hidden rounded-[2.1rem] bg-gradient-to-b from-pink-500/10 to-transparent">
                            {{-- نوار آدرس مرورگر --}}
                            <div class="flex items-center gap-2 border-b border-white/10 bg-navy-900/80 px-4 pb-2.5 pt-6">
                                <i class="fa-solid fa-lock text-[9px] text-emerald-400"></i>
                                <span class="flex-1 truncate rounded-lg bg-white/[0.06] px-2.5 py-1 text-center text-[10px] font-bold text-slate-300" dir="ltr">mallona.ir/<span class="text-pink-300">@your_page</span></span>
                                <i class="fa-solid fa-rotate-right text-[9px] text-slate-500"></i>
                            </div>

                            {{-- هدر فروشگاه داخل موکاپ --}}
                            <div class="flex items-center gap-3 px-4 pb-3 pt-4">
                                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-pink-500 to-fuchsia-600 text-white shadow-lg shadow-pink-500/30">
                                    <i class="fa-solid fa-spray-can-sparkles"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="flex items-center gap-1.5 truncate text-sm font-black text-white">
                                        {{ $mallonaStore }}
                                        <i class="fa-solid fa-circle-check text-[11px] text-sky-400"></i>
                                    </p>
                                    <p class="truncate text-[10px] font-bold text-slate-500" dir="ltr">mallona.ir/@your_page</p>
                                </div>
                            </div>

                            {{-- محصولات --}}
                            <div class="grid grid-cols-2 gap-2.5 px-4 pb-3">
                                @foreach ($mallonaProducts as [$ic, $grad, $tc, $name, $price])
                                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-2.5">
                                        <div class="mb-2 flex h-16 items-center justify-center rounded-xl bg-gradient-to-br {{ $grad }}">
                                            <i class="fa-solid {{ $ic }} text-2xl {{ $tc }}"></i>
                                        </div>
                                        <p class="truncate text-[10px] font-bold text-slate-200">{{ $name }}</p>
                                        <p class="mt-0.5 text-[10px] font-black text-pink-300">{{ $price }} <span class="font-bold text-slate-500">{{ $mallonaCur }}</span></p>
                                    </div>
                                @endforeach
                            </div>

                            {{-- دکمهٔ خرید --}}
                            <div class="px-4 pb-4">
                                <div class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-l from-pink-500 to-fuchsia-600 py-2.5 text-[11px] font-black text-white shadow-lg shadow-pink-500/25">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                    {{ $isFa ? 'افزودن به سبد و پرداخت آنلاین' : 'Add to cart & pay online' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- نوتیفیکیشن شناور: سفارش جدید --}}
                    <div class="absolute -start-6 top-24 animate-float sm:-start-10">
                        <div class="glass flex items-center gap-2.5 rounded-2xl px-3.5 py-2.5 shadow-xl shadow-pink-500/20">
                            <span class="relative flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-300">
                                <i class="fa-solid fa-bell text-xs"></i>
                                <span class="absolute -end-0.5 -top-0.5 flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                </span>
                            </span>
                            <div>
                                <p class="text-[10px] font-black text-white">{{ $isFa ? 'سفارش جدید!' : 'New order!' }}</p>
                                <p class="text-[9px] font-bold text-emerald-300" dir="ltr">+۱٬۲۵۰٬۰۰۰ {{ $isFa ? 'تومان' : 'Toman' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- نوتیفیکیشن شناور: تسویه به کارت --}}
                    <div class="absolute -end-4 bottom-16 animate-float-slow sm:-end-8">
                        <div class="glass flex items-center gap-2.5 rounded-2xl px-3.5 py-2.5 shadow-xl shadow-fuchsia-500/20">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-fuchsia-500/20 text-fuchsia-300">
                                <i class="fa-solid fa-money-bill-wave text-xs"></i>
                            </span>
                            <div>
                                <p class="text-[10px] font-black text-white">{{ $isFa ? 'تسویه انجام شد' : 'Payout sent' }}</p>
                                <p class="text-[9px] font-bold text-fuchsia-300">{{ $isFa ? 'مستقیم به کارت شما' : 'Straight to your card' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- چیپ بازدید زنده --}}
                    <div class="absolute inset-x-0 -bottom-4 flex justify-center">
                        <span class="glass inline-flex items-center gap-2 whitespace-nowrap rounded-full px-4 py-2 text-[10px] font-black text-slate-200">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-pink-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-pink-400"></span>
                            </span>
                            {{ $isFa ? '۸ نفر همین حالا در فروشگاه شماست' : '8 people are in your store right now' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- مزیت‌ها --}}
            <div class="border-t border-white/10 px-8 pb-8 pt-7 md:px-10">
                <p class="mb-5 flex items-center gap-2 text-xs font-black text-slate-500">
                    <i class="fa-solid fa-layer-group text-pink-400"></i>
                    {{ $isFa ? 'همه‌چیز آماده است — فقط بفروش:' : 'Everything is ready — just sell:' }}
                </p>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($mallonaFeat as $feat)
                        @php $copy = $feat[$isFa ? 'fa' : 'en']; @endphp
                        <a href="{{ $mallonaUrl }}" target="_blank" rel="noopener"
                           class="group relative flex flex-col gap-2.5 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition duration-300 hover:-translate-y-1.5 hover:border-pink-400/50 hover:bg-white/[0.06] hover:shadow-2xl hover:shadow-pink-500/10">
                            <div class="pointer-events-none absolute -end-8 -top-8 h-24 w-24 rounded-full bg-pink-500/10 blur-2xl transition group-hover:bg-pink-400/20"></div>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-pink-500/20 to-fuchsia-500/10 text-pink-300 transition duration-300 group-hover:scale-110 group-hover:text-pink-200">
                                <i class="fa-solid {{ $feat['icon'] }} text-base"></i>
                            </span>
                            <h4 class="text-sm font-black text-white">{{ $copy['t'] }}</h4>
                            <p class="text-xs leading-6 text-slate-400">{{ $copy['d'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- ۴ قدم تا اولین فروش --}}
            <div class="border-t border-white/10 bg-navy-950/40 px-8 py-7 md:px-10">
                <p class="mb-5 flex items-center gap-2 text-xs font-black text-slate-500">
                    <i class="fa-solid fa-list-check text-pink-400"></i>
                    {{ $isFa ? '۴ قدم تا اولین فروش:' : 'Four steps to your first sale:' }}
                </p>
                <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($mallonaSteps as $idx => [$t, $d])
                        <li class="relative flex gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-pink-500 to-fuchsia-600 text-sm font-black text-white shadow-lg shadow-pink-500/25">{{ $idx + 1 }}</span>
                            <div class="pt-0.5">
                                <p class="text-xs font-black text-white">{{ $t }}</p>
                                <p class="mt-1 text-[10px] font-bold leading-5 text-slate-500">{{ $d }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- پرسش‌های پرتکرار — محتوای سئو + هم‌راستا با FAQPage Schema --}}
            <div class="border-t border-white/10 px-8 py-7 md:px-10">
                <p class="mb-4 flex items-center gap-2 text-xs font-black text-slate-500">
                    <i class="fa-solid fa-circle-question text-pink-400"></i>
                    {{ $isFa ? 'پرسش‌های پرتکرار فروشندگان:' : 'Frequently asked by sellers:' }}
                </p>
                <div class="grid gap-2.5">
                    @foreach ($mallonaFaq as [$q, $a])
                        <details class="group rounded-2xl border border-white/10 bg-white/[0.03] px-5 py-3.5 transition duration-300 open:border-pink-400/40 open:bg-white/[0.05] hover:border-pink-400/30">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-black text-slate-200 [&::-webkit-details-marker]:hidden">
                                {{ $q }}
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-pink-500/15 text-pink-300 transition-transform duration-300 group-open:rotate-45">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                </span>
                            </summary>
                            <p class="mt-3 text-xs leading-7 text-slate-400">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- نوار پایانی: دعوت مستقیم --}}
        <div class="mt-10 text-center" data-aos="fade-up" data-aos-delay="150">
            <p class="mb-5 text-sm font-bold text-slate-400">
                {{ $isFa
                    ? 'همین حالا فروشگاه‌تان را بسازید؛ لینک اختصاصی‌تان را بگیرید و بیو اینستاگرام را به ویترین فروش تبدیل کنید.'
                    : 'Build your store right now, grab your own link and turn your Instagram bio into a storefront.' }}
            </p>
            <a href="{{ $mallonaSell }}" target="_blank" rel="noopener"
               class="btn-shine group inline-flex items-center gap-3 rounded-2xl bg-gradient-to-l from-pink-500 via-fuchsia-500 to-orange-400 px-9 py-4 text-base font-black text-white shadow-2xl shadow-pink-500/30 transition hover:scale-[1.04] hover:shadow-pink-400/40">
                <i class="fa-solid fa-rocket"></i>
                {{ $isFa ? 'بساز و بفروش در mallona.ir' : 'Create & sell on mallona.ir' }}
                <i class="fa-solid fa-angle-{{ $isFa ? 'left' : 'right' }} transition-transform group-hover:-translate-x-1"></i>
            </a>
        </div>
    </div>
</section>
@endif
