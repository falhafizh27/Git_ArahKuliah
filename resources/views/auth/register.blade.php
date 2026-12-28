@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<section class="surface-card mx-auto max-w-2xl p-6 sm:p-10">
    <a href="{{ route('login') }}" class="inline-flex items-center">
        <x-brand-logo variant="lockup" size="md" />
    </a>
    <div class="mt-8">
        <p class="text-sm font-semibold text-teal">Bergabung dengan ArahKuliah</p>
        <h1 class="mt-2 font-display text-3xl font-semibold">Buat akun mahasiswa</h1>
        <p class="mt-2 text-sm text-slate-600">Lengkapi profil untuk memulai.</p>
    </div>
    <form class="mt-7 grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="sm:col-span-2">
            <label class="mb-2 block text-sm font-medium" for="name">Nama lengkap</label>
            <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        </div>
        <div class="sm:col-span-2">
            <label class="mb-2 block text-sm font-medium" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium" for="nim">NIM <span class="font-normal text-slate-500">(opsional)</span></label>
            <input class="form-control" id="nim" name="nim" value="{{ old('nim') }}">
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium" for="semester">Semester <span class="font-normal text-slate-500">(opsional)</span></label>
            <select class="form-control" id="semester" name="semester">
                <option value="">Pilih semester</option>
                @for ($semester = 1; $semester <= 14; $semester++)
                    <option value="{{ $semester }}" @selected(old('semester') == $semester)>Semester {{ $semester }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium" for="password">Kata sandi</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium" for="password_confirmation">Ulangi kata sandi</label>
            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button class="btn-primary min-h-12 sm:col-span-2">Buat akun</button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-600">Sudah terdaftar? <a class="font-semibold text-teal hover:underline" href="{{ route('login') }}">Masuk</a></p>
</section>
@endsection
