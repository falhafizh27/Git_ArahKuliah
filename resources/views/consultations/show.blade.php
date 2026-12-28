@extends('layouts.app')

@section('title', 'Hasil konsultasi')

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <header class="flex flex-wrap items-center justify-between gap-3">
        <a class="btn-quiet px-0" href="{{ auth()->user()->isAdmin() ? route('admin.consultations.index') : route('consultations.index') }}"><span aria-hidden="true">←</span> Kembali ke riwayat</a>
        <span class="text-sm text-slate-500">{{ $consultation->created_at->format('d M Y, H:i') }}</span>
    </header>

    <article class="surface-card p-5 sm:p-8 lg:p-10">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-[#edf1e8] px-3 py-1 text-xs font-semibold text-teal">{{ $consultation->course->code }}</span>
            <span class="text-sm text-slate-600">{{ $consultation->course->name }}</span>
            @if ($consultation->category_tag)
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">#{{ $consultation->category_tag }}</span>
            @endif
        </div>

        <section class="mt-7">
            <div class="section-heading">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaanmu</p>
                <h1 class="mt-1 font-display text-2xl font-semibold">Yang ingin dipahami</h1>
            </div>
            <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $consultation->question }}</p>
        </section>

        <section class="mt-8 rounded-[1.5rem] bg-[#edf1e8] p-5 sm:p-7">
            <div class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-full bg-white text-lg text-teal" aria-hidden="true">✦</span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">ArahKuliah AI</p>
                    <h2 class="font-display text-xl font-semibold">Analisis &amp; rekomendasi</h2>
                </div>
            </div>
            <div class="markdown-content mt-5">{!! $answerHtml !!}</div>
        </section>

        <div class="mt-6 flex flex-col justify-between gap-3 rounded-2xl bg-[#f7eee2] p-4 sm:flex-row sm:items-center">
            <p class="text-sm leading-6 text-[#765b44]">Gunakan jawaban sebagai pendamping belajar dan cocokkan dengan bahan ajar resmi.</p>
            <a class="btn-secondary shrink-0" href="{{ auth()->user()->isAdmin() ? route('admin.consultations.index') : route('consultations.create', ['course_id' => $consultation->course_id]) }}">Lanjut belajar <span aria-hidden="true">→</span></a>
        </div>
    </article>

    @unless (auth()->user()->isAdmin())
        <form class="surface-card p-5 sm:p-7" method="POST" action="{{ route('consultations.feedback', $consultation) }}">
            @csrf
            <div class="section-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-display text-xl font-semibold">Apakah jawaban ini membantu?</h2>
                    <p class="mt-1 text-sm text-slate-600">Penilaianmu membantu kami meningkatkan layanan.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <select class="form-control min-h-11 w-auto min-w-36" name="rating" required>
                        <option value="">Nilai jawaban</option>
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <option value="{{ $rating }}" @selected(old('rating', $consultation->feedback?->rating) == $rating)>{{ $rating }} / 5</option>
                        @endfor
                    </select>
                    <button class="btn-primary min-h-11">Kirim</button>
                </div>
            </div>
            <input class="form-control mt-3" name="comment" value="{{ old('comment', $consultation->feedback?->comment) }}" placeholder="Komentar opsional">
        </form>
    @endunless
</div>
@endsection
