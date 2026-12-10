<?php

namespace App\Support;

use App\Models\Education;
use App\Models\Experience;
use App\Models\PersonalInfo;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;

/**
 * نسخهٔ محتوا — انگشت‌نگاری همه جدول‌های سایت
 *
 * با هر تغییر در پنل ادمین (تنظیمات، تجربه‌ها، نمونه‌کارها و ...)
 * مقدار عوض می‌شود؛ همه کش‌هایی که با این نسخه کلید خورده‌اند
 * به‌صورت خودکار بی‌اعتبار می‌شوند — بدون نیاز به پاک‌سازی دستی.
 */
class ContentVersion
{
    public static function value(): string
    {
        return md5(self::latestTimestamp() . '|' . (Setting::max('updated_at')?->timestamp ?? 0));
    }

    /** آخرین زمان تغییر در جدول‌های محتوایی (null-safe) */
    public static function latestTimestamp(): int
    {
        $timestamps = collect([
            PersonalInfo::max('updated_at'),
            Experience::max('updated_at'),
            Education::max('updated_at'),
            Skill::max('updated_at'),
            Portfolio::max('updated_at'),
            Testimonial::max('updated_at'),
            SocialLink::max('updated_at'),
        ])
            ->filter()
            ->map(fn ($date) => $date instanceof Carbon ? $date->getTimestamp() : strtotime((string) $date))
            ->filter()
            ->values();

        return $timestamps->isNotEmpty() ? (int) $timestamps->max() : 0;
    }
}
