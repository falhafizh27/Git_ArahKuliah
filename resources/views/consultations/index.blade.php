@extends('layouts.app')

@section('title', 'Riwayat konsultasi')

@section('content')
<div class="space-y-7">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-teal">Ruang refleksi belajar</p>
            <h1 class="mt-2 font-display text-3xl font-semibold sm:text-4xl">Riwayat konsultasi</h1>
            <p class="mt-2 text-slate-600">Temukan kembali jawaban dan rekomendasi yang pernah kamu simpan.</p>
        </div>
        <a class="btn-primary self-start sm:self-auto" href="{{ route('consultations.create') }}">Konsultasi baru <span aria-hidden="true">+</span></a>
    </header>

    <form class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_260px_auto]" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari kata dalam pertanyaan">
        <select class="form-control" name="course_id">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary min-h-12" type="submit">Cari riwayat</button>
    </form>

    <div class="grid gap-3">
        @forelse ($consultations as $consultation)
            <article class="surface-card flex min-w-0 flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                <div class="min-w-0 w-full">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-[#edf1e8] px-3 py-1 text-xs font-semibold text-teal">{{ $consultation->course->code }}</span>
                        <span class="text-sm text-slate-600">{{ $consultation->course->name }}</span>
                        @if ($consultation->category_tag)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">#{{ $consultation->category_tag }}</span>
                        @endif
                    </div>
                    <p class="mt-3 line-clamp-2 break-words font-medium sm:truncate">{{ $consultation->question }}</p>
                    <span class="mt-1 block text-xs text-slate-500">{{ $consultation->created_at->format('d M Y, H:i') }}</span>
                </div>
                <a class="btn-secondary w-full shrink-0 sm:w-auto" href="{{ route('consultations.show', $consultation) }}">Baca jawaban <span aria-hidden="true">→</span></a>
            </article>
        @empty
            <div class="surface-card p-10 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-[#edf1e8] text-xl text-teal" aria-hidden="true">✦</span>
                <p class="mt-4 font-semibold">Belum ada riwayat yang cocok</p>
                <p class="mt-1 text-sm text-slate-600">Mulai konsultasi baru atau ubah filter pencarian.</p>
                <a class="btn-primary mt-5" href="{{ route('consultations.create') }}">Mulai konsultasi</a>
            </div>
        @endforelse
    </div>
    <div>{{ $consultations->links() }}</div>
</div>
@endsection
