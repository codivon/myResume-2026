@extends('layouts.admin')

@section('title', 'حساب کاربری مدیر')
@section('page-title', 'حساب کاربری مدیر')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">

        {{-- ═════════════ اطلاعات حساب ═════════════ --}}
        <form method="POST" action="{{ route('admin.profile.update') }}" class="a-card h-fit p-6">
            @csrf
            @method('PUT')

            <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-user-pen text-brand-600"></i> اطلاعات مدیر
            </h3>
            <p class="mb-5 text-xs text-slate-400">نام و ایمیلی که در پنل مدیریت استفاده می‌شود.</p>

            <div class="mb-6 flex items-center gap-4 rounded-2xl bg-slate-50 p-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-brand-400 to-sky-500 text-xl font-black text-navy-950">
                    {{ mb_substr($user->name ?? 'A', 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate font-black text-slate-800">{{ $user->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="a-label">نام <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="a-input" required maxlength="120">
                    @error('name')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">ایمیل <span class="text-red-500">*</span></label>
                    <input type="email" name="email" dir="ltr" value="{{ old('email', $user->email) }}" class="a-input" required>
                    <p class="a-hint">با همین ایمیل وارد پنل می‌شوید — دقت کنید.</p>
                    @error('email')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="a-btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> ذخیره اطلاعات
                </button>
            </div>
        </form>

        {{-- ═════════════ تغییر رمز عبور ═════════════ --}}
        <form method="POST" action="{{ route('admin.profile.password') }}" class="a-card h-fit p-6">
            @csrf
            @method('PUT')

            <h3 class="mb-1 flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-shield-halved text-brand-600"></i> تغییر رمز عبور
            </h3>
            <p class="mb-5 text-xs text-slate-400">پس از تغییر رمز، در همین نشست لاگین می‌مانید؛ ورود بعدی با رمز جدید انجام می‌شود.</p>

            <div class="space-y-4">
                <div>
                    <label class="a-label">رمز عبور فعلی <span class="text-red-500">*</span></label>
                    <input type="password" name="current_password" class="a-input" required autocomplete="current-password">
                    @error('current_password', 'passwordUpdate')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">رمز عبور جدید <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="a-input" required autocomplete="new-password">
                    <p class="a-hint">حداقل ۸ کاراکتر — ترکیب حرف، عدد و نماد توصیه می‌شود.</p>
                    @error('password', 'passwordUpdate')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="a-label">تکرار رمز عبور جدید <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" class="a-input" required autocomplete="new-password">
                    @error('password_confirmation', 'passwordUpdate')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between gap-3">
                <p class="flex items-center gap-2 text-xs text-slate-400">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    آخرین تغییر: {{ $user->updated_at?->format('Y/m/d') ?? '—' }}
                </p>
                <button type="submit" class="a-btn-primary">
                    <i class="fa-solid fa-key"></i> تغییر رمز
                </button>
            </div>
        </form>
    </div>
@endsection
