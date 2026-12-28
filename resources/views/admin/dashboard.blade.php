@extends('layouts.app')

@section('title', 'Dashboard admin')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <section class="relative overflow-hidden rounded-[1.75rem] border border-[#d8dfcf] bg-[#edf1e8] p-5 sm:p-7 lg:p-8">
        <div class="absolute -right-16 -top-20 size-56 rounded-full bg-white/55" aria-hidden="true"></div>
        <div class="relative flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
               
                <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight sm:text-4xl">Dashboard ArahKuliah</h1>   
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                <a class="btn-primary justify-center px-4" href="{{ route('admin.courses.create') }}">
                    <span aria-hidden="true">+</span>
                    <span>Mata kuliah</span>
                </a>
                <a class="btn-secondary justify-center bg-white/80 px-4" href="{{ route('admin.materials.create') }}">
                    <span aria-hidden="true">+</span>
                    <span>Materi</span>
                </a>
            </div>
        </div>
    </section>

    @php
        $statCards = [
            [
                'label' => 'Pengguna',
                'count' => $userCount,
                'description' => 'Akun terdaftar',
                'route' => 'admin.users.index',
                'bg' => 'bg-[#edf1e8]',
                'accent' => 'text-teal',
                'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            ],
            [
                'label' => 'Mata kuliah',
                'count' => $courseCount,
                'description' => 'Katalog aktif',
                'route' => 'admin.courses.index',
                'bg' => 'bg-[#ece7d7]',
                'accent' => 'text-teal',
                'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
            ],
            [
                'label' => 'Materi',
                'count' => $materialCount,
                'description' => 'Materi tersedia',
                'route' => 'admin.materials.index',
                'bg' => 'bg-[#edf1e8]',
                'accent' => 'text-clay',
                'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>',
            ],
            [
                'label' => 'Konsultasi AI',
                'count' => $consultationCount,
                'description' => 'Percakapan tercatat',
                'route' => 'admin.consultations.index',
                'bg' => 'bg-[#edf1e8]',
                'accent' => 'text-teal',
                'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
            ],
        ];
    @endphp

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik">
        @foreach ($statCards as $card)
            <a href="{{ route($card['route']) }}" class="group surface-card flex min-h-40 flex-col justify-between p-5 transition duration-200 hover:-translate-y-1 hover:border-[#cbd4c1] hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-600">{{ $card['label'] }}</p>
                        <p class="mt-2 font-display text-4xl font-semibold tracking-tight tabular-nums text-ink">{{ number_format($card['count']) }}</p>
                    </div>
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl {{ $card['bg'] }} {{ $card['accent'] }}" aria-hidden="true">
                        {!! $card['icon'] !!}
                    </span>
                </div>
                <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                    <span class="text-xs text-slate-500">{{ $card['description'] }}</span>
                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold {{ $card['accent'] }} group-hover:underline">
                        <span>Buka</span>
                        <span aria-hidden="true">→</span>
                    </span>
                </div>
            </a>
        @endforeach
    </section>

    <section aria-labelledby="quick-actions-heading">
        <div class="mb-3 flex items-center justify-between gap-3">
            <div>
          
                <h2 class="mt-1 font-display text-2xl font-semibold" id="quick-actions-heading">Aksi cepat</h2>
            </div>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <a class="group flex items-center gap-3 rounded-2xl border border-[#d8dfcf] bg-[#edf1e8] p-4 transition hover:-translate-y-0.5 hover:border-teal/40" href="{{ route('admin.courses.create') }}">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white text-teal" aria-hidden="true">+</span>
                <span class="min-w-0">
                    <span class="block font-semibold text-ink">Tambah mata kuliah</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Buat data akademik baru</span>
                </span>
            </a>
            <a class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal/40" href="{{ route('admin.materials.create') }}">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#edf1e8] text-teal" aria-hidden="true">+</span>
                <span class="min-w-0">
                    <span class="block font-semibold text-ink">Unggah materi</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Tambah pustaka belajar</span>
                </span>
            </a>
            <a class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal/40" href="{{ route('admin.users.index') }}">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#ece7d7] text-teal" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 11a4 4 0 0 0 0-8"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-semibold text-ink">Kelola pengguna</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Atur peran akun</span>
                </span>
            </a>
            <a class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-teal/40" href="{{ route('admin.consultations.index') }}">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#edf1e8] text-teal" aria-hidden="true">AI</span>
                <span class="min-w-0">
                    <span class="block font-semibold text-ink">Lihat log AI</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Tinjau konsultasi terbaru</span>
                </span>
            </a>
        </div>
    </section>

    <section>
        <div class="section-heading mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h2 class="font-display text-2xl font-semibold">Konsultasi terbaru</h2>
                <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold tabular-nums text-teal">{{ $recentConsultations->count() }}</span>
            </div>
            <a class="btn-quiet px-3 py-2 text-sm" href="{{ route('admin.consultations.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>

        <div class="grid gap-3">
            @forelse ($recentConsultations as $consultation)
                <article class="surface-card flex min-w-0 flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                    <div class="flex min-w-0 w-full items-start gap-3.5">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#edf1e8] text-sm font-semibold text-teal" aria-hidden="true">
                            {{ strtoupper(mb_substr($consultation->user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-semibold text-ink">{{ $consultation->user->name }}</span>
                                <span class="rounded-full bg-[#edf1e8] px-2.5 py-0.5 font-semibold text-teal">{{ $consultation->course->code }}</span>
                                @if ($consultation->feedback)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#ece7d7] px-2.5 py-0.5 font-semibold text-teal" title="Ulasan mahasiswa">
                                        <span aria-hidden="true">★</span>
                                        <span class="tabular-nums">{{ $consultation->feedback->rating }}/5</span>
                                    </span>
                                @endif
                                <span class="text-slate-500">{{ $consultation->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="mt-1.5 line-clamp-2 break-words text-sm font-medium text-ink sm:truncate">{{ $consultation->question }}</p>
                        </div>
                    </div>
                    <a class="btn-secondary w-full shrink-0 px-4 py-2 text-xs sm:w-auto" href="{{ route('consultations.show', $consultation) }}">Detail <span aria-hidden="true">→</span></a>
                </article>
            @empty
                <div class="surface-card p-8 text-center text-sm text-slate-500">Belum ada konsultasi.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
