<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') | @yield('title')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Vazirmatn, Tahoma, system-ui, sans-serif;
            background: #0b1220;
            color: #cbd5e1;
            text-align: center;
            padding: 24px;
        }
        .box { max-width: 480px; }
        .code {
            font-size: 96px;
            font-weight: 900;
            background: linear-gradient(90deg, #14b8a6, #38bdf8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.1;
            margin-bottom: 12px;
        }
        h1 { font-size: 22px; color: #f1f5f9; margin-bottom: 12px; }
        p  { font-size: 14px; line-height: 2; margin-bottom: 28px; }
        a {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 14px;
            background: #14b8a6;
            color: #071018;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            transition: background .2s;
        }
        a:hover { background: #2dd4bf; }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a href="{{ url('/fa') }}">@yield('back')</a>
    </div>
</body>
</html>
