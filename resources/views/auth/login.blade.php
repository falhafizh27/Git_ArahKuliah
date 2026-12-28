@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="surface-card mx-auto grid max-w-5xl overflow-hidden md:grid-cols-[0.95fr_1.05fr]">
    <section class="relative flex min-h-28 items-center justify-center overflow-hidden bg-[#edf1e8] p-4 md:min-h-[560px] md:p-10">
        <div class="absolute -right-16 -top-20 size-64 rounded-full bg-white/40" aria-hidden="true"></div>
        <div class="absolute -bottom-24 -left-12 size-56 rounded-full bg-[#d8dfcf]" aria-hidden="true"></div>
        <a href="{{ route('login') }}" class="relative inline-flex h-fit w-fit items-center justify-center md:hidden">
            <x-brand-logo variant="kata" size="md" />
        </a>
        <a href="{{ route('login') }}" class="relative hidden h-fit w-fit items-center justify-center md:inline-flex">
            <x-brand-logo variant="full" size="lg" />
        </a>


    </section>

    <section class="p-6 sm:p-10 md:p-12">
        <div class="max-w-md">
        
            <h2 class="mt-2 font-display text-3xl font-semibold">Masuk ke akun</h2>
            <form class="mt-8 space-y-5" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div>
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label class="text-sm font-medium" for="password">Kata sandi</label>
                    </div>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600"><input class="size-4 rounded border-slate-300 text-teal focus:ring-teal" type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="btn-primary min-h-12 w-full">Masuk</button>
            </form>
            <p class="mt-7 text-center text-sm text-slate-600">Belum punya akun? <a class="font-semibold text-teal hover:underline" href="{{ route('register') }}">Daftar sekarang</a></p>
        </div>
    </section>
</div>
@endsection
