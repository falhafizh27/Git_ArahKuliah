@extends('layouts.app')

@section('title', 'Kelola mata kuliah')

@section('content')
<div class="space-y-6">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
       
            <h2 class="mt-2 font-display text-3xl font-semibold">Mata kuliah</h2>
        </div>
        <a class="btn-primary self-start sm:self-auto" href="{{ route('admin.courses.create') }}">Tambah mata kuliah <span aria-hidden="true">+</span></a>
    </header>
    <form class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_220px_auto]" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode">
        <select class="form-control" name="semester">
            <option value="">Semua semester</option>
            @for ($semester = 1; $semester <= 14; $semester++)
                <option value="{{ $semester }}" @selected(request('semester') == $semester)>Semester {{ $semester }}</option>
            @endfor
        </select>
        <button class="btn-secondary min-h-12" type="submit">Cari</button>
    </form>

    <div class="grid gap-3">
        @forelse ($courses as $course)
            <article class="surface-card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-[#edf1e8] px-3 py-1 text-xs font-semibold text-teal">{{ $course->code }}</span>
                        <span class="text-xs text-slate-500">Semester {{ $course->semester }}</span>
                    </div>
                    <h3 class="mt-2 font-semibold">{{ $course->name }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $course->sks }} SKS · {{ $course->materials_count }} materi</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a class="btn-secondary" href="{{ route('admin.courses.edit', $course) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Hapus mata kuliah ini beserta materi dan riwayat konsultasi terkait?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-quiet text-clay">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="surface-card p-8 text-center text-slate-600">Belum ada mata kuliah.</div>
        @endforelse
    </div>
    <div>{{ $courses->links() }}</div>
</div>
@endsection
