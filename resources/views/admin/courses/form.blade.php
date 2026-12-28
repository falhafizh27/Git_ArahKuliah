@extends('layouts.app')

@section('title', $course->exists ? 'Edit mata kuliah' : 'Tambah mata kuliah')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <a class="btn-quiet px-0" href="{{ route('admin.courses.index') }}"><span aria-hidden="true">←</span> Kembali ke mata kuliah</a>
    <section class="surface-card p-5 sm:p-8">
        <div class="section-heading">
            <p class="text-sm font-semibold text-teal">Informasi akademik</p>
            <h2 class="mt-1 font-display text-3xl font-semibold">{{ $course->exists ? 'Edit mata kuliah' : 'Tambah mata kuliah' }}</h2>
        </div>
        <form class="mt-7 grid gap-5 sm:grid-cols-2" method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
            @csrf
            @if ($course->exists)
                @method('PUT')
            @endif
            <div>
                <label class="mb-2 block text-sm font-medium" for="code">Kode</label>
                <input class="form-control" id="code" name="code" value="{{ old('code', $course->code) }}" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="name">Nama mata kuliah</label>
                <input class="form-control" id="name" name="name" value="{{ old('name', $course->name) }}" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="semester">Semester</label>
                <input class="form-control" id="semester" name="semester" type="number" min="1" max="14" value="{{ old('semester', $course->semester) }}" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="sks">Jumlah SKS</label>
                <input class="form-control" id="sks" name="sks" type="number" min="1" max="8" value="{{ old('sks', $course->sks) }}" required>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-2 block text-sm font-medium" for="description">Deskripsi</label>
                <textarea class="form-control min-h-32" id="description" name="description">{{ old('description', $course->description) }}</textarea>
            </div>
            <div class="flex flex-wrap gap-2 sm:col-span-2">
                <button class="btn-primary min-h-12">Simpan mata kuliah</button>
                <a class="btn-secondary min-h-12" href="{{ route('admin.courses.index') }}">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection
