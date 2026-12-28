@extends('layouts.app')

@section('title', 'Kelola materi')

@section('content')
<div class="space-y-6">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
          
            <h2 class="mt-2 font-display text-3xl font-semibold">Materi kuliah</h2>
        </div>
        <a class="btn-primary self-start sm:self-auto" href="{{ route('admin.materials.create') }}">Tambah materi <span aria-hidden="true">+</span></a>
    </header>
    <form class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_minmax(220px,0.8fr)_auto]" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari judul materi">
        <select class="form-control" name="course_id">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
            @endforeach
        </select>
        <button class="btn-secondary min-h-12" type="submit">Cari</button>
    </form>

    <div class="grid gap-3">
        @forelse ($materials as $material)
            <article class="surface-card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                <div class="min-w-0">
                    <h3 class="font-semibold">{{ $material->title }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $material->course->code }} · {{ $material->course->name }}</p>
                    <span class="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $material->file_path ? 'PDF terlampir' : 'Ringkasan teks' }}</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a class="btn-secondary" href="{{ route('admin.materials.edit', $material) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-quiet text-clay">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="surface-card p-8 text-center text-slate-600">Belum ada materi.</div>
        @endforelse
    </div>
    <div>{{ $materials->links() }}</div>
</div>
@endsection
