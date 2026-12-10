<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // کاربر احرازشده‌ای که به صفحات guest سر می‌زند → داشبورد پنل
        // (پیش‌فرض فریم‌ورک route('home') است که اینجا به {locale} نیاز دارد و خطا می‌دهد)
        $middleware->redirectUsersTo('/admin');

        // مهمان‌ها به صفحه ورود
        $middleware->redirectGuestsTo('/login');

        // کش کامل صفحات فرانت — با هر تغییر در پنل خودکار بازسازی می‌شود
        $middleware->alias([
            'page-cache' => \App\Http\Middleware\CachePage::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
