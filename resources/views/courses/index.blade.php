@extends('layouts.app')

@section('title', 'Jelajah mata kuliah')

@section('content')
<div class="space-y-7">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-teal">Pilih jalur belajarmu</p>
            <h1 class="mt-2 font-display text-3xl font-semibold sm:text-4xl">Jelajah mata kuliah</h1>
            <p class="mt-2 text-slate-600">Temukan mata kuliah dan materi pendukung.</p>
        </div>
        <a class="btn-secondary self-start sm:self-auto" href="{{ route('materials.index') }}">Jelajah semua materi <span aria-hidden="true">→</span></a>
    </header>

    <form class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_220px_auto]" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode mata kuliah">
        <select class="form-control" name="semester">
            <option value="">Semua semester</option>
            @for ($semester = 1; $semester <= 14; $semester++)
                <option value="{{ $semester }}" @selected(request('semester') == $semester)>Semester {{ $semester }}</option>
            @endfor
        </select>
        <button class="btn-primary min-h-12" type="submit">Cari mata kuliah</button>
    </form>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <article class="surface-card flex flex-col p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <span class="rounded-full bg-[#edf1e8] px-3 py-1 text-xs font-semibold text-teal">{{ $course->code }}</span>
                    <span class="text-xs text-slate-500">Semester {{ $course->semester }}</span>
                </div>
                <h2 class="mt-5 font-display text-xl font-semibold">{{ $course->name }}</h2>
                <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $course->description ?: 'Materi dan konsultasi AI tersedia untuk mata kuliah ini.' }}</p>
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 text-sm">
                    <span class="text-slate-500">{{ $course->sks }} SKS · {{ $course->materials_count }} materi</span>
                    <div class="flex flex-wrap gap-2">
                        <a class="btn-secondary px-3 py-2 text-xs" href="{{ route('materials.index', ['course_id' => $course->id]) }}">Materi</a>
                        <a class="btn-primary px-3 py-2 text-xs" href="{{ route('consultations.create', ['course_id' => $course->id]) }}">Tanya AI</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="surface-card p-10 text-center text-slate-600 md:col-span-2 xl:col-span-3">
                <p class="font-semibold">Mata kuliah tidak ditemukan</p>
                <p class="mt-1 text-sm">Coba kata kunci atau semester yang berbeda.</p>
                <a class="btn-secondary mt-4" href="{{ route('courses.index') }}">Hapus filter</a>
            </div>
        @endforelse
    </div>
    <div>{{ $courses->links() }}</div>
</div>
@endsection
