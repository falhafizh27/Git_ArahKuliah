@extends('layouts.app')

@section('title', 'Dashboard mahasiswa')

@section('content')
<div class="space-y-9">
    <section class="page-heading flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight sm:text-4xl">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-slate-600">Pilih langkah kecil untuk belajar hari ini.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a class="btn-primary" href="{{ route('consultations.create') }}">Mulai konsultasi <span aria-hidden="true">↗</span></a>
            <a class="btn-secondary" href="{{ route('courses.index') }}">Jelajahi mata kuliah</a>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan aktivitas">
        <article class="surface-card flex min-h-44 flex-col justify-between p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-600">Mata kuliah</p>
                    <p class="mt-2 font-display text-4xl font-semibold tracking-tight text-ink">{{ $courseCount }}</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-[#edf1e8] text-teal" aria-hidden="true">✦</span>
            </div>
            <div class="mt-5 border-t border-slate-200 pt-4">
                <p class="text-xs text-slate-500">Mata kuliah tersedia untuk dipelajari</p>
                <a class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-teal hover:underline" href="{{ route('courses.index') }}">Lihat katalog <span aria-hidden="true">→</span></a>
            </div>
        </article>
        <article class="surface-card flex min-h-44 flex-col justify-between p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-600">Konsultasi tersimpan</p>
                    <p class="mt-2 font-display text-4xl font-semibold tracking-tight text-ink">{{ $consultationCount }}</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-[#edf1e8] text-clay" aria-hidden="true">↗</span>
            </div>
            <div class="mt-5 border-t border-slate-200 pt-4">
                <p class="text-xs text-slate-500">Percakapan dan jawaban AI Anda</p>
                <a class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-teal hover:underline" href="{{ route('consultations.index') }}">Buka riwayat <span aria-hidden="true">→</span></a>
            </div>
        </article>
        <article class="surface-card flex min-h-44 flex-col justify-between p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-600">Semester saat ini</p>
                    <p class="mt-2 font-display text-4xl font-semibold tracking-tight text-ink">{{ auth()->user()->semester ?: '—' }}</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-[#ece7d7] text-teal" aria-hidden="true">✧</span>
            </div>
            <div class="mt-5 border-t border-slate-200 pt-4">
                <p class="text-xs text-slate-500">Informasi akademik profil Anda</p>
                <span class="mt-2 inline-flex text-sm font-semibold text-slate-700">Perbarui jika berubah</span>
            </div>
        </article>
    </section>

    <section class="relative overflow-hidden rounded-[2rem] bg-[#edf1e8] p-6 sm:p-9">
        <div class="absolute -right-14 -top-20 size-64 rounded-full bg-white/40" aria-hidden="true"></div>
        <div class="relative flex flex-col justify-between gap-7 md:flex-row md:items-center">
            <div class="max-w-2xl">
          
                <h2 class="mt-4 font-display text-2xl font-semibold sm:text-3xl">Materi terasa sulit?</h2>
                <p class="mt-2 leading-7 text-slate-700">Tanyakan konsep, minta contoh, atau susun langkah belajar yang sesuai mata kuliahmu.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a class="btn-primary" href="{{ route('consultations.create') }}">Tanya AI <span aria-hidden="true">↗</span></a>
                <a class="btn-secondary bg-white/80" href="{{ route('materials.index') }}">Cari materi</a>
            </div>
        </div>
    </section>

    <section>
        <div class="section-heading mb-4 flex flex-wrap items-end justify-between gap-3">
            <div><h2 class="font-display text-2xl font-semibold">Aktivitas terbaru</h2><p class="mt-1 text-sm text-slate-600">Lanjutkan dari percakapan terakhirmu.</p></div>
            <a class="btn-quiet" href="{{ route('consultations.index') }}">Semua riwayat <span aria-hidden="true">→</span></a>
        </div>
        @if ($consultations->isEmpty())
            <div class="surface-card p-8 text-center sm:p-10">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-[#edf1e8] text-xl text-teal" aria-hidden="true">✦</span>
                <p class="mt-4 font-semibold">Belum ada konsultasi</p>
                <p class="mt-1 text-sm text-slate-600">Mulai dengan satu pertanyaan tentang mata kuliahmu.</p>
                <a class="btn-primary mt-5" href="{{ route('consultations.create') }}">Ajukan pertanyaan</a>
            </div>
        @else
            <div class="grid gap-3">
                @foreach ($consultations as $consultation)
                    <article class="surface-card flex min-w-0 flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                        <div class="min-w-0 w-full">
                            <span class="text-xs font-semibold uppercase tracking-wide text-teal">{{ $consultation->course->code }} · {{ $consultation->course->name }}</span>
                            <p class="mt-1 line-clamp-2 break-words font-medium sm:truncate">{{ $consultation->question }}</p>
                            <span class="mt-1 block text-xs text-slate-500">{{ $consultation->created_at->format('d M Y') }}</span>
                        </div>
                        <a class="btn-secondary w-full shrink-0 sm:w-auto" href="{{ route('consultations.show', $consultation) }}">Buka jawaban <span aria-hidden="true">→</span></a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
