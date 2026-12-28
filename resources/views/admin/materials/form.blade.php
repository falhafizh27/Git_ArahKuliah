@extends('layouts.app')

@section('title', $material->exists ? 'Edit materi' : 'Tambah materi')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <a class="btn-quiet px-0" href="{{ route('admin.materials.index') }}"><span aria-hidden="true">←</span> Kembali ke materi</a>
    <section class="surface-card p-5 sm:p-8">
        <div class="section-heading">
            <p class="text-sm font-semibold text-teal">Pustaka belajar</p>
            <h2 class="mt-1 font-display text-3xl font-semibold">{{ $material->exists ? 'Edit materi' : 'Tambah materi' }}</h2>
        </div>
        <form class="mt-7 space-y-5" method="POST" enctype="multipart/form-data" action="{{ $material->exists ? route('admin.materials.update', $material) : route('admin.materials.store') }}">
            @csrf
            @if ($material->exists)
                @method('PUT')
            @endif
            <div>
                <label class="mb-2 block text-sm font-medium" for="course_id">Mata kuliah</label>
                <select class="form-control" id="course_id" name="course_id" required>
                    <option value="">Pilih mata kuliah</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id', $material->course_id) == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="title">Judul materi</label>
                <input class="form-control" id="title" name="title" value="{{ old('title', $material->title) }}" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="summary_content">Ringkasan / isi materi</label>
                <textarea class="form-control min-h-40" id="summary_content" name="summary_content" placeholder="Tulis ringkasan materi yang bisa digunakan AI sebagai konteks.">{{ old('summary_content', $material->summary_content) }}</textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium" for="file">File PDF <span class="font-normal text-slate-500">(opsional, maksimal 10 MB)</span></label>
                <input class="block w-full rounded-2xl bg-slate-50 p-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-[#edf1e8] file:px-4 file:py-2 file:font-semibold file:text-teal" id="file" name="file" type="file" accept=".pdf,application/pdf">
                @if ($material->file_path)
                    <p class="mt-2 text-xs text-slate-500">PDF saat ini tersimpan. Unggah file baru jika ingin menggantinya.</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <button class="btn-primary min-h-12">Simpan materi</button>
                <a class="btn-secondary min-h-12" href="{{ route('admin.materials.index') }}">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection
