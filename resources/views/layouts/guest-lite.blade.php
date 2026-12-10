{{-- لایوت سبک برای صفحات Auth (لاگین، ثبت‌نام، بازیابی رمز) — سازگار با ساختار Breeze --}}
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ورود | پنل مدیریت</title>

    {{-- ═════════ CSS و فونت سلف‌هاست — بدون CDN خارجی ═════════ --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome/css/all.min.css') }}?v={{ filemtime(public_path('fonts/fontawesome/css/all.min.css')) }}">
</head>
<body class="relative min-h-screen bg-navy-900 font-sans text-slate-300 antialiased">

    {{-- افکت‌های پس‌زمینه --}}
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute inset-0"
             style="background-image: linear-gradient(rgba(148,163,184,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.05) 1px, transparent 1px); background-size: 44px 44px;"></div>
        <div class="absolute -top-32 -start-32 h-96 w-96 rounded-full bg-brand-500/15 blur-3xl"></div>
        <div class="absolute -bottom-32 -end-32 h-96 w-96 rounded-full bg-sky-500/10 blur-3xl"></div>
    </div>

    @yield('content')
</body>
</html>
