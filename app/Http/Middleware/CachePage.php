<?php

namespace App\Http\Middleware;

use App\Support\ContentVersion;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * کش کامل صفحهٔ فرانت — بزرگ‌ترین جهش سرعت برای هاست اشتراکی
 *
 * خروجی HTML صفحهٔ اصلی به‌جای بوت‌شدن کامل Laravel + چند کوئری دیتابیس،
 * مستقیماً از کش خوانده می‌شود (TTFB از ~۱ ثانیه به ~۱۰۰ میلی‌ثانیه).
 *
 * نکات:
 *  - فقط GET بدون query string
 *  - کاربر لاگین‌شده همیشه خروجی تازه می‌گیرد
 *  - توکن CSRF در محتوای کش «جای‌گذار» می‌شود و هنگام هر بازدید با توکن
 *    واقعی همان سشن جایگزین می‌شود (فرم تماس همیشه کار می‌کند)
 *  - صفحاتی که پیام فلش (موفقیت فرم تماس و ...) دارند کش نمی‌شوند
 *  - با هر تغییر در پنل، نسخهٔ محتوا عوض می‌شود و کش خودکار بازسازی می‌شود
 */
class CachePage
{
    /** مدت نگهداری هر صفحه در کش (دقیقه) */
    private int $ttlMinutes = 360;

    /** جای‌گذار توکن CSRF داخل محتوای کش‌شده */
    private const CSRF_PLACEHOLDER = '__CSRF_TOKEN__';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->shouldCache($request)) {
            return $next($request);
        }

        $key = 'page.' . sha1($request->url() . '|' . ContentVersion::value());

        $cached = Cache::get($key);

        if (is_array($cached)) {
            $content = str_replace(self::CSRF_PLACEHOLDER, csrf_token(), $cached['content']);

            $response = response($content, Response::HTTP_OK);

            foreach ($cached['headers'] as $name => $values) {
                $response->headers->set($name, $values);
            }

            return $response->header('X-Page-Cache', 'hit');
        }

        $response = $next($request);

        if ($response->getStatusCode() === Response::HTTP_OK && $this->cacheable($request, $response)) {
            $content = $response->getContent();

            // توکن CSRF این سشن نباید داخل کش برای بازدیدکنندهٔ بعدی بنشیند
            $content = str_replace(csrf_token(), self::CSRF_PLACEHOLDER, $content);

            // هدرهای امن برای استفادهٔ مجدد (بدون کوکی/سشن)
            $headers = collect($response->headers->all())
                ->only(['content-type', 'x-robots-tag'])
                ->all();

            Cache::put($key, ['content' => $content, 'headers' => $headers], now()->addMinutes($this->ttlMinutes));

            $response->headers->set('X-Page-Cache', 'miss');
        }

        return $response;
    }

    private function shouldCache(Request $request): bool
    {
        // کنترل با کانفیگ (برای تست‌ها) — پیش‌فرض: روشن به‌جز local/testing
        $envAllowed = ! app()->environment('local', 'testing');

        if (! config('page-cache.enabled', $envAllowed)) {
            return false;
        }

        return $request->isMethod('GET')
            && $request->query() === []          // URL تمیز بدون پارامتر
            && ! $request->user();               // پنل ادمین همیشه زنده
    }

    /** صفحات دارای فلش (toast موفقیت، خطاهای validation) نباید کش شوند */
    private function cacheable(Request $request, Response $response): bool
    {
        $flash = $request->session()->get('_flash.new', []);

        return is_array($flash) && $flash === [];
    }
}
