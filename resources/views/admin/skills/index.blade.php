@extends('layouts.admin')

@section('title', 'مهارت‌ها')
@section('page-title', 'مهارت‌ها')

@section('content')
    <div class="a-card">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 class="flex items-center gap-2 font-black text-slate-800">
                <i class="fa-solid fa-bolt text-brand-600"></i> لیست مهارت‌ها
                <span class="a-badge bg-slate-100 text-slate-500">{{ $items->count() }}</span>
            </h3>
            <a href="{{ route('admin.skills.create') }}" class="a-btn-primary !px-4 !py-2 text-xs">
                <i class="fa-solid fa-plus"></i> مهارت جدید
            </a>
        </div>

        {{-- گروه‌بندی بر اساس دسته — مطابق نمایش صفحه اصلی --}}
        @php
            $grouped = $items->groupBy('category');
        @endphp

        @forelse ($grouped as $category => $categoryItems)
            <div class="border-b border-slate-100 last:border-0">
                <div class="flex items-center gap-2 bg-slate-50 px-6 py-3">
                    <i class="fa-solid fa-layer-group text-xs text-slate-400"></i>
                    <p class="text-sm font-black text-slate-600">{{ $category }}</p>
                    <span class="a-badge bg-white text-slate-400">{{ $categoryItems->count() }} مهارت</span>
                </div>

                @foreach ($categoryItems as $item)
                    <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 px-6 py-4 transition hover:bg-slate-50">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <i class="fa-solid fa-code"></i>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="mb-1 flex flex-wrap items-center gap-2">
                                <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                @unless ($item->is_active)
                                    <span class="a-badge-off">غیرفعال</span>
                                @endunless
                            </div>
                            <p class="truncate text-xs text-slate-400">
                                @if (!is_null($item->level))
                                    سطح: {{ $item->level }}٪ (نوار پیشرفت)
                                @else
                                    بدون سطح (نمایش به‌صورت تگ)
                                @endif
                            </p>
                        </div>

                        @if (!is_null($item->level))
                            <div class="hidden w-40 sm:block">
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-brand-500" style="width: {{ $item->level }}%"></div>
                                </div>
                            </div>
                        @endif

                        <span class="a-badge bg-slate-100 text-slate-500">ترتیب: {{ $item->sort_order }}</span>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.skills.edit', $item) }}"
                               class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600 transition hover:bg-sky-100" title="ویرایش">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.skills.destroy', $item) }}"
                                  onsubmit="return confirm('آیا از حذف مهارت «{{ $item->name }}» مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-500 transition hover:bg-red-100" title="حذف">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="py-14 text-center">
                <i class="fa-regular fa-folder-open mb-3 block text-4xl text-slate-200"></i>
                <p class="mb-4 text-sm text-slate-400">هنوز مهارتی ثبت نشده است.</p>
                <a href="{{ route('admin.skills.create') }}" class="a-btn-primary !px-4 !py-2 text-xs">افزودن اولین مهارت</a>
            </div>
        @endforelse
    </div>

    <p class="mt-4 text-xs leading-relaxed text-slate-400">
        <i class="fa-solid fa-circle-info me-1"></i>
        اگر «سطح» برای مهارتی پر شود در صفحه اصلی با نوار پیشرفت و اگر خالی بماند به‌صورت تگ نمایش داده می‌شود.
        مهارت‌ها در صفحه اصلی بر اساس «دسته» گروه‌بندی می‌شوند.
    </p>
@endsection
