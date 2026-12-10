{{-- ═════════════════ معرفی فروشگاه آپدیت‌سنتر (update.weblak.ir) ═════════════════ --}}
@if ($settings->show_shop)
@php
    $isFa = app()->getLocale() === 'fa';
    $shopUrl = 'https://update.weblak.ir';
    $shopCats = [
        ['url' => $shopUrl . '/shop/packages',   'icon' => 'fa-box-open',      'fa' => ['t' => 'پکیج‌های آماده',        'd' => 'ماژول‌های نصب‌ِیک‌کلیکی: درگاه پرداخت، هوش مصنوعی، حسابداری، لجستیک و مودیان مالیاتی.'],
         'en' => ['t' => 'Ready Packages',       'd' => 'One-click modules: payment gateways, AI, accounting, logistics and e-invoicing.']],
        ['url' => $shopUrl . '/shop/products',   'icon' => 'fa-diagram-project', 'fa' => ['t' => 'پروژه‌های کامل',      'd' => 'سیستم‌های تحت وب کامل با سورس‌کد تمیز، مستندات و نصب روی هاست شما.'],
         'en' => ['t' => 'Full Projects',        'd' => 'Complete web systems with clean source code, docs and deployment on your host.']],
        ['url' => $shopUrl . '/shop/templates',  'icon' => 'fa-layer-group',   'fa' => ['t' => 'قالب‌های حرفه‌ای',       'd' => 'فرانت‌اند مدرن، ریسپانسیو و سئوشده برای شروعِ سریع هر کسب‌وکار.'],
         'en' => ['t' => 'Premium Templates',    'd' => 'Modern, responsive and SEO-ready front-ends to launch any business fast.']],
        ['url' => $shopUrl . '/subscriptions',   'icon' => 'fa-crown',         'fa' => ['t' => 'طرح‌های اشتراک',        'd' => 'دسترسی اقتصادی به همه محصولات، با آپدیت‌های تضمینی و مستمر.'],
         'en' => ['t' => 'Subscription Plans',   'd' => 'Cost-effective access to every product with guaranteed ongoing updates.']],
    ];
    $shopProducts = $isFa
        ? ['InstaShop — فروشگاه اینستاگرامی', 'نوبت‌توربو — رزرو آنلاین', 'مودیان‌یار پلاس', 'هوش مصنوعی فروشگاه‌ساز', 'قیمت‌گذاری خودکار رقبا', 'اتصال لجستیک و باربری']
        : ['InstaShop — Instagram Shop', 'NobatTurbo — Booking', 'MoadianYar Plus', 'AI Shop Suite', 'Auto Price Tracker', 'Logistics Connect'];
    $shopBadges = $isFa
        ? [['fa-bolt', 'دانلود فوری پس از پرداخت'], ['fa-user-shield', 'بدون واسطه و بدون ثبت‌نام'], ['fa-arrows-rotate', 'آپدیت‌های تضمینی'], ['fa-book', 'مستندات کامل فارسی'], ['fa-headset', 'پشتیبانی فنی واقعی'], ['fa-shield-halved', 'درگاه پرداخت امن ایرانی']]
        : [['fa-bolt', 'Instant download'], ['fa-user-shield', 'No middleman'], ['fa-arrows-rotate', 'Guaranteed updates'], ['fa-book', 'Full documentation'], ['fa-headset', 'Real support'], ['fa-shield-halved', 'Secure checkout']];
@endphp
<section id="shop" class="relative overflow-hidden py-24">
    {{-- افکت‌های پس‌زمینه --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-grid"></div>
        <div class="absolute -start-32 top-1/4 h-96 w-96 rounded-full bg-brand-500/10 blur-3xl"></div>
        <div class="absolute -end-32 bottom-0 h-80 w-80 rounded-full bg-sky-500/10 blur-3xl"></div>
        <div class="absolute start-1/3 top-0 h-64 w-64 rounded-full bg-gold-500/5 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-6xl px-5 lg:px-8">
        {{-- عنوان سکشن --}}
        <div class="mb-14 text-center" data-aos="fade-up">
            <span class="chip mb-4"><i class="fa-solid fa-cart-shopping"></i> {{ $isFa ? 'فروشگاه ما — آپدیت‌سنتر' : 'Our Store — UpdateCenter' }}</span>
            <h2 class="sec-title">
                {{ $isFa ? 'پروژه آماده بگیر،' : 'Grab a ready project,' }}
                <span class="bg-gradient-to-l from-brand-300 to-sky-400 bg-clip-text text-transparent">{{ $isFa ? 'فردا آنلاین شو!' : 'go live tomorrow!' }}</span>
            </h2>
            <div class="mx-auto mt-4 h-1 w-20 rounded-full bg-gradient-to-l from-brand-400 to-sky-400"></div>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-400">
                {{ $isFa
                    ? 'همه‌چیزی که سال‌ها برای مشتری‌هایم ساخته‌ام، حالا در «آپدیت‌سنتر» آمادهٔ فروش است؛ پکیج، قالب و پروژهٔ کامل با سورس‌کد — دانلود فوری، بدون واسطه و با پشتیبانی واقعی.'
                    : 'Everything I have built for clients over the years is now available in UpdateCenter: packages, templates and full projects with source code — instant download, no middleman, real support.' }}
            </p>
        </div>

        {{-- ویترین اصلی --}}
        <div class="glass relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="100">
            {{-- نوار گرادیانی بالای ویترین --}}
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-l from-brand-400 via-sky-400 to-gold-400"></div>

            <div class="p-8 md:p-10">
                {{-- هدر ویترین + CTA --}}
                <div class="mb-10 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div class="flex items-center gap-4">
                        <span class="relative flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-teal-700 text-white shadow-lg shadow-brand-500/30">
                            <i class="fa-solid fa-shop text-xl"></i>
                            <span class="absolute -end-1 -top-1 flex h-3.5 w-3.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-gold-400 opacity-75"></span>
                                <span class="relative inline-flex h-3.5 w-3.5 rounded-full bg-gold-400"></span>
                            </span>
                        </span>
                        <div>
                            <h3 class="text-lg font-black text-white">آپدیت‌سنتر <span class="text-sm font-bold text-slate-500">· UpdateCenter</span></h3>
                            <p class="text-xs font-bold text-slate-400">{{ $isFa ? 'مرجع خرید پکیج، قالب و پروژهٔ آمادهٔ وب' : 'The source for ready-made web packages, templates & projects' }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ $shopUrl }}" target="_blank" rel="noopener"
                           class="group inline-flex items-center gap-2.5 rounded-2xl bg-gradient-to-l from-brand-500 to-teal-600 px-7 py-3.5 text-sm font-black text-navy-950 shadow-xl shadow-brand-500/30 transition hover:scale-[1.03] hover:shadow-brand-400/40">
                            <i class="fa-solid fa-store"></i>
                            {{ $isFa ? 'ورود به آپدیت‌سنتر' : 'Visit UpdateCenter' }}
                            <i class="fa-solid fa-angle-{{ $isFa ? 'left' : 'right' }} transition-transform group-hover:-translate-x-1"></i>
                        </a>
                        <a href="{{ $shopUrl }}/shop/packages" target="_blank" rel="noopener" class="f-btn-ghost !py-3.5">
                            <i class="fa-solid fa-box-open text-brand-400"></i> {{ $isFa ? 'مشاهده پکیج‌ها' : 'Browse packages' }}
                        </a>
                    </div>
                </div>

                {{-- دسته‌بندی‌ها --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($shopCats as $cat)
                        @php $copy = $cat[$isFa ? 'fa' : 'en']; @endphp
                        <a href="{{ $cat['url'] }}" target="_blank" rel="noopener"
                           class="group relative flex flex-col gap-3 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition duration-300 hover:-translate-y-1.5 hover:border-brand-400/50 hover:bg-white/[0.06] hover:shadow-2xl hover:shadow-brand-500/10">
                            <div class="pointer-events-none absolute -end-8 -top-8 h-24 w-24 rounded-full bg-brand-500/10 blur-2xl transition group-hover:bg-brand-400/20"></div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500/20 to-sky-500/10 text-brand-300 transition duration-300 group-hover:scale-110 group-hover:text-brand-200">
                                <i class="fa-solid {{ $cat['icon'] }} text-lg"></i>
                            </span>
                            <h4 class="text-sm font-black text-white">{{ $copy['t'] }}</h4>
                            <p class="text-xs leading-6 text-slate-400">{{ $copy['d'] }}</p>
                            <span class="mt-auto inline-flex items-center gap-1.5 pt-1 text-xs font-bold text-brand-300 transition group-hover:gap-2.5">
                                {{ $isFa ? 'مشاهده' : 'View' }} <i class="fa-solid fa-angle-{{ $isFa ? 'left' : 'right' }}"></i>
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- محصولات شاخص --}}
                <div class="mt-10" data-aos="fade-up" data-aos-delay="150">
                    <p class="mb-4 flex items-center gap-2 text-xs font-black text-slate-500">
                        <i class="fa-solid fa-star text-gold-400"></i>
                        {{ $isFa ? 'محصولات پرفروش همین حالا:' : 'Best-sellers right now:' }}
                    </p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($shopProducts as $product)
                            <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.04] px-3.5 py-2 text-xs font-bold text-slate-300 transition hover:border-gold-400/40 hover:text-gold-300">
                                <i class="fa-solid fa-cube text-[10px] text-gold-400"></i>
                                {{ $product }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- نوار اعتماد --}}
            <div class="border-t border-white/10 bg-navy-950/40 px-8 py-5 md:px-10">
                <ul class="flex flex-wrap items-center gap-x-7 gap-y-3">
                    @foreach ($shopBadges as [$icon, $text])
                        <li class="flex items-center gap-2 text-xs font-bold text-slate-400">
                            <i class="fa-solid {{ $icon }} text-brand-400"></i> {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@endif
