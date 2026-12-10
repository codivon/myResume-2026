<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| روت‌های سایت رزومه
|--------------------------------------------------------------------------
| فرانت:    /{locale}          => fa / en
| پنل:      /admin             => نیازمند ورود (Breeze)
| ورود:     /login             => ویو لاگین Breeze
*/

// ───────────────────────── روت اصلی → زبان پیش‌فرض ─────────────────────────
Route::get('/', fn () => redirect()->route('home', ['locale' => 'fa']));

// ─────────────────────── فایل‌های سئو (داینامیک) ───────────────────────────
Route::get('/robots.txt',   [\App\Http\Controllers\Front\SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml',  [\App\Http\Controllers\Front\SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt',     [\App\Http\Controllers\Front\SeoController::class, 'llms'])->name('seo.llms');
Route::get('/llms-full.txt', [\App\Http\Controllers\Front\SeoController::class, 'llmsFull'])->name('seo.llms-full');

// ────────────────────────────── تغییر زبان ─────────────────────────────────
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['fa', 'en']), 400);

    session(['locale' => $locale]);

    // زبان را داخل URL قبلی جابه‌جا می‌کنیم تا کاربر در همان صفحه بماند
    $path = parse_url(url()->previous(), PHP_URL_PATH) ?: '/fa';
    $segments = explode('/', trim($path, '/'));

    if (isset($segments[0]) && in_array($segments[0], ['fa', 'en'], true)) {
        $segments[0] = $locale;
    } else {
        array_unshift($segments, $locale);
    }

    return redirect('/' . implode('/', $segments));
})->name('lang.switch');

// ───────────────────────────── فرانت (دوزبانه) ─────────────────────────────
Route::prefix('{locale}')
    ->whereIn('locale', ['fa', 'en'])
    ->middleware([SetLocale::class, 'page-cache'])
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        // محدودیت ضد اسپم: حداکثر ۱۰ ارسال فرم در دقیقه برای هر IP
        Route::post('/contact', [ContactController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('contact.store');
    });

// ───────────────────────────── پنل مدیریت (Admin) ──────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // اطلاعات شخصی (تک رکورد)
        Route::get('personal-info', [Admin\PersonalInfoController::class, 'edit'])->name('personal-info.edit');
        Route::put('personal-info', [Admin\PersonalInfoController::class, 'update'])->name('personal-info.update');

        // تجربه‌های کاری
        Route::resource('experiences', Admin\ExperienceController::class)->except(['show']);

        // تحصیلات
        Route::resource('educations', Admin\EducationController::class)->except(['show']);

        // مهارت‌ها
        Route::resource('skills', Admin\SkillController::class)->except(['show']);

        // نمونه‌کارها
        Route::resource('portfolios', Admin\PortfolioController::class)->except(['show']);

        // نظرات کارفرماها
        Route::resource('testimonials', Admin\TestimonialController::class)->except(['show']);

        // لینک‌های شبکه‌های اجتماعی
        Route::resource('social-links', Admin\SocialLinkController::class)->except(['show']);

        // پیام‌های فرم تماس
        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        // تنظیمات سایت
        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        // حساب کاربری مدیر (ویرایش اطلاعات خود + تغییر رمز عبور)
        Route::get('profile',  [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile',  [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

        // نگهداری و به‌روزرسانی سیستم (مایگریشن، کش، storage) — از خود پنل برای هاست بدون SSH
        Route::post('maintenance/migrate',  [Admin\SettingController::class, 'runMigrations'])->name('maintenance.migrate');
        Route::post('maintenance/cache',    [Admin\SettingController::class, 'clearCaches'])->name('maintenance.cache');
        Route::post('maintenance/storage',  [Admin\SettingController::class, 'storageLink'])->name('maintenance.storage');
    });

// ───────────────────── روت‌های Auth (Breeze) را نگه دارید ──────────────────
//require __DIR__ . '/auth.php';

Auth::routes();

// پس از ورود/ثبت‌نام لاراول به /home هدایت می‌کند؛ آن را به داشبورد پنل می‌بریم
Route::get('/home', fn () => redirect()->route('admin.dashboard'));
