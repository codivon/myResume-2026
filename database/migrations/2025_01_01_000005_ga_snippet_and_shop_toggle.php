<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ارتقای جدول settings:
 *  ۱) فیلدهای google_analytics_id / google_tag_manager_id از VARCHAR به TEXT —
 *     تا بتوان «کل کد اسکریپت» (snippet کامل gtag.js / GTM) را هم paste کرد،
 *     نه فقط شناسه کوتاه.
 *  ۲) افزودن سوییچ نمایش سکشن فروشگاه (آپدیت‌سنتر) زیر «درباره من».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->text('google_analytics_id')->nullable()->change();
            $table->text('google_tag_manager_id')->nullable()->change();

            $table->boolean('show_shop')->default(true)->after('show_contact');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('google_analytics_id')->nullable()->change();
            $table->string('google_tag_manager_id')->nullable()->change();

            $table->dropColumn('show_shop');
        });
    }
};
