<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ArahKuliah') · ArahKuliah</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('Logo_icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    @if (auth()->check() && auth()->user()->isAdmin())
        <div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)]">
            <aside class="flex flex-col border-b border-slate-200 bg-white/80 p-4 sm:p-6 lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">
                <div class="flex items-center justify-between gap-4 lg:block">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                        <x-brand-logo variant="lockup" size="md" />
                    </a>
                    <button
                        type="button"
                        class="grid size-11 place-items-center rounded-xl border border-slate-200 bg-white text-ink lg:hidden"
                        aria-expanded="false"
                        aria-controls="admin-mobile-navigation"
                        aria-label="Buka menu navigasi"
                        data-mobile-menu-trigger
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>
                </div>
                <nav id="admin-mobile-navigation" class="mt-4 hidden grid gap-1 text-sm lg:mt-9 lg:block lg:flex-1 lg:space-y-2" data-mobile-menu>
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-ink' : 'text-slate-600 hover:bg-slate-50 hover:text-ink' }} rounded-xl px-4 py-3 font-medium transition lg:block" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('admin.courses.*') ? 'bg-slate-100 text-ink' : 'text-slate-600 hover:bg-slate-50 hover:text-ink' }} rounded-xl px-4 py-3 font-medium transition lg:block" href="{{ route('admin.courses.index') }}">Mata kuliah</a>
                    <a class="{{ request()->routeIs('admin.materials.*') ? 'bg-slate-100 text-ink' : 'text-slate-600 hover:bg-slate-50 hover:text-ink' }} rounded-xl px-4 py-3 font-medium transition lg:block" href="{{ route('admin.materials.index') }}">Materi</a>
                    <a class="{{ request()->routeIs('admin.users.*') ? 'bg-slate-100 text-ink' : 'text-slate-600 hover:bg-slate-50 hover:text-ink' }} rounded-xl px-4 py-3 font-medium transition lg:block" href="{{ route('admin.users.index') }}">Pengguna</a>
                    <a class="{{ request()->routeIs('admin.consultations.*') ? 'bg-slate-100 text-ink' : 'text-slate-600 hover:bg-slate-50 hover:text-ink' }} rounded-xl px-4 py-3 font-medium transition lg:block" href="{{ route('admin.consultations.index') }}">Log AI</a>
                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" class="mt-1 w-full rounded-xl px-4 py-3 text-left font-medium text-[#87553e] hover:bg-[#f7e9e2]">Keluar</button>
                    </form>
                </nav>
                <div class="relative mt-auto hidden border-t border-slate-200 pt-4 lg:block" data-account-menu>
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-2.5 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-left transition hover:bg-slate-50"
                        aria-expanded="false"
                        aria-haspopup="menu"
                        data-account-menu-trigger
                    >
                        <span class="flex min-w-0 items-center gap-2.5">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-[#edf1e8] text-sm font-semibold text-teal">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</span>
                        </span>
                        <svg class="size-4 shrink-0 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="absolute bottom-full left-0 right-0 z-30 mb-2 hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-md" role="menu" data-account-menu-dropdown>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-[#87553e] transition hover:bg-[#f7e9e2]" role="menuitem">
                                <span>Logout</span>
                                <span aria-hidden="true">↗</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="min-w-0">
                <header class="flex items-center justify-between px-4 py-5 sm:px-8 lg:px-10">
                </header>
                <main class="mx-auto max-w-7xl px-4 pb-10 sm:px-8 lg:px-10">
                    @if (session('success'))
                        <div class="mb-5 rounded-2xl bg-[#e8eee4] px-4 py-3 text-sm text-[#4c6546]" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="mb-5 rounded-2xl bg-[#f7e9e2] px-4 py-3 text-sm text-[#87553e]" role="alert">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl bg-[#f7e9e2] px-4 py-3 text-sm text-[#87553e]" role="alert">
                            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @elseif (auth()->check())
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-canvas/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-8">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center">
                    <x-brand-logo variant="lockup" size="sm" />
                </a>
                <button
                    type="button"
                    class="grid size-10 place-items-center rounded-xl border border-slate-200 bg-white text-ink md:hidden"
                    aria-expanded="false"
                    aria-controls="student-mobile-navigation"
                    aria-label="Buka menu navigasi"
                    data-mobile-menu-trigger
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
                <nav id="student-mobile-navigation" class="order-3 hidden w-full grid gap-1 rounded-2xl border border-slate-200 bg-white p-2 text-sm md:order-none md:flex md:w-auto md:items-center md:border-0 md:bg-transparent md:p-0" data-mobile-menu>
                    <a class="{{ request()->routeIs('dashboard') ? 'bg-slate-100 text-ink md:bg-white md:shadow-sm' : 'text-slate-600 hover:bg-slate-50 md:hover:bg-white/70' }} rounded-xl px-3 py-2.5 font-medium transition md:rounded-full md:py-2" href="{{ route('dashboard') }}">Beranda</a>
                    <a class="{{ request()->routeIs('courses.index', 'materials.index') ? 'bg-slate-100 text-ink md:bg-white md:shadow-sm' : 'text-slate-600 hover:bg-slate-50 md:hover:bg-white/70' }} rounded-xl px-3 py-2.5 font-medium transition md:rounded-full md:py-2" href="{{ route('courses.index') }}">Jelajah materi</a>
                    <a class="{{ request()->routeIs('consultations.index') ? 'bg-slate-100 text-ink md:bg-white md:shadow-sm' : 'text-slate-600 hover:bg-slate-50 md:hover:bg-white/70' }} rounded-xl px-3 py-2.5 font-medium transition md:rounded-full md:py-2" href="{{ route('consultations.index') }}">Riwayat</a>
                    <a class="btn-primary mt-1 w-full md:hidden" href="{{ route('consultations.create') }}">Tanya AI <span aria-hidden="true">↗</span></a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-quiet w-full justify-start px-3 py-2.5 md:w-auto md:justify-center md:py-2">Keluar</button>
                    </form>
                </nav>
                <div class="hidden items-center gap-2 md:flex">
                    <a class="btn-primary px-4 py-2 text-sm" href="{{ route('consultations.create') }}">Tanya AI <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-7xl px-4 py-7 sm:px-8 sm:py-10">
            @if (session('success'))
                <div class="mb-5 rounded-2xl bg-[#e8eee4] px-4 py-3 text-sm text-[#4c6546]" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-2xl bg-[#f7e9e2] px-4 py-3 text-sm text-[#87553e]" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-[#f7e9e2] px-4 py-3 text-sm text-[#87553e]" role="alert">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    @else
        <main class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-4 py-8 sm:px-8">
            <div class="w-full">
                @if ($errors->any())
                    <div class="mx-auto mb-5 max-w-2xl rounded-2xl bg-[#f7e9e2] px-4 py-3 text-sm text-[#87553e]" role="alert">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                        <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    @endif
</body>
</html>
