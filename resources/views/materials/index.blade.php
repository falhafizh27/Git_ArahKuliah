@extends('layouts.app')

@section('title', 'Materi kuliah')

@section('content')
<div class="space-y-7">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-teal">Pustaka belajar</p>
            <h1 class="mt-2 font-display text-3xl font-semibold sm:text-4xl">Materi kuliah</h1>
            <p class="mt-2 text-slate-600">Baca ringkasan atau gunakan materi sebagai panduan belajar.</p>
        </div>
        <a class="btn-primary self-start sm:self-auto" href="{{ route('consultations.create') }}">Tanya AI tentang materi <span aria-hidden="true">↗</span></a>
    </header>

    <form class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_minmax(220px,0.8fr)_auto]" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari materi atau kata kunci">
        <select class="form-control" name="course_id">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary min-h-12" type="submit">Cari materi</button>
    </form>

    <div class="grid gap-4 lg:grid-cols-2">
        @forelse ($materials as $material)
            <article class="surface-card flex flex-col p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="rounded-full bg-[#edf1e8] px-3 py-1 font-semibold text-teal">{{ $material->course->code }}</span>
                    <span class="text-slate-500">{{ $material->course->name }} · Semester {{ $material->course->semester }}</span>
                </div>
                <h2 class="mt-4 font-display text-xl font-semibold">{{ $material->title }}</h2>
                @if ($material->summary_content)
                    <p class="mt-2 flex-1 whitespace-pre-line text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($material->summary_content, 500) }}</p>
                @endif
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-500">Diperbarui {{ $material->updated_at->format('d M Y') }}</span>
                    <div class="flex flex-wrap gap-2">
                        @if ($material->file_path)
                            <a class="btn-secondary px-3 py-2 text-xs" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($material->file_path) }}" target="_blank" rel="noopener">Buka PDF ↗</a>
                        @endif
                        <a class="btn-primary px-3 py-2 text-xs" href="{{ route('consultations.create', ['course_id' => $material->course_id]) }}">Tanya AI</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="surface-card p-10 text-center text-slate-600 lg:col-span-2">
                <p class="font-semibold">Materi belum ditemukan</p>
                <p class="mt-1 text-sm">Coba kata kunci atau mata kuliah yang berbeda.</p>
                <a class="btn-secondary mt-4" href="{{ route('materials.index') }}">Hapus filter</a>
            </div>
        @endforelse
    </div>
    <div>{{ $materials->links() }}</div>
</div>
@endsection
