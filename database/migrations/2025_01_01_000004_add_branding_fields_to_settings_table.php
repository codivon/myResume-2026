<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * فیلدهای برندینگ سایت: لوگو و فاوآیکون
 *
 * نکته مهم: اجرای این مایگریشن از خودِ پنل مدیریت هم امکان‌پذیر است
 * (تنظیمات سایت → نگهداری و به‌روزرسانی سیستم → اجرای مایگریشن‌ها)
 * تا روی هاست‌های اشتراکی بدون SSH مشکلی پیش نیاید.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'logo')) {
                $table->string('logo')->nullable()->after('og_image');
            }

            if (! Schema::hasColumn('settings', 'favicon')) {
                $table->string('favicon')->nullable()->after('logo');
            }
        });

        // اگر رکورد تنظیمات وجود ندارد، ایجادش کنیم (مثل سایر مایگریشن‌های سئو)
        if (! DB::table('settings')->exists()) {
            DB::table('settings')->insert([
                'site_title'  => 'رزومه من',
                'sitemap_enabled' => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            foreach (['logo', 'favicon'] as $column) {
                if (Schema::hasColumn('settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
