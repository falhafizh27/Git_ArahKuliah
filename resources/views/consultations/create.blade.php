@extends('layouts.app')

@section('title', 'Konsultasi AI')

@section('content')
<div class="space-y-8">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
  
            <h1 class="mt-2 font-display text-3xl font-semibold sm:text-4xl">Apa yang ingin kamu pahami?</h1>
        </div>

    </header>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <form class="flex min-h-[420px] flex-col gap-6 rounded-[1.75rem] border border-slate-200 bg-white p-5 sm:p-6" method="POST" action="{{ route('consultations.store') }}" data-ai-stream-form>
            @csrf
            <div class="flex items-center gap-3 border-b border-slate-200 pb-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-[#edf1e8] text-teal" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaan baru</p>
                    <h2 class="mt-0.5 font-display text-xl font-semibold">Tentang mata kuliah</h2>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink" for="course_id">Pilih mata kuliah</label>
                <div class="relative">
                    <select class="form-control min-h-14 appearance-none rounded-2xl bg-white pr-12 font-medium shadow-sm" id="course_id" name="course_id" required>
                        <option value="">Pilih mata kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id', request('course_id')) == $course->id)>{{ $course->code }} · {{ $course->name }} — Semester {{ $course->semester }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-4 top-1/2 size-5 -translate-y-1/2 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </div>
                @if ($courses->isEmpty())
                    <p class="mt-2 text-sm text-clay">Belum ada mata kuliah. Silakan kembali nanti atau hubungi administrator.</p>
                @endif
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between gap-3">
                    <label class="text-sm font-semibold" for="question">Pertanyaanmu</label>
                    <span class="text-xs text-slate-500">Maksimal 4.000 karakter</span>
                </div>
                <textarea class="form-control min-h-44 resize-y rounded-2xl bg-slate-50 leading-6" id="question" name="question" maxlength="4000" placeholder="Ceritakan konsep atau tugas yang ingin kamu pahami..." required>{{ old('question') }}</textarea>
            </div>

            <div>
                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Mulai dari contoh</p>
                <div class="flex flex-wrap gap-2">
                    <button class="btn-secondary px-3 py-2 text-xs" type="button" data-question-suggestion="Jelaskan konsep dasar mata kuliah ini secara sederhana.">Konsep dasar</button>
                    <button class="btn-secondary px-3 py-2 text-xs" type="button" data-question-suggestion="Berikan contoh sederhana dan jelaskan langkah-langkahnya.">Contoh &amp; langkah</button>
                    <button class="btn-secondary px-3 py-2 text-xs" type="button" data-question-suggestion="Apa saja hal utama yang perlu saya pelajari dari topik ini?">Poin penting</button>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs leading-5 text-slate-500">Jawaban dibuat AI. Periksa kembali dengan materi dan arahan dosen.</p>
                <button class="btn-primary min-h-12 w-full shrink-0 sm:w-auto" type="submit" @disabled($courses->isEmpty())>Tanya AI <span aria-hidden="true">↗</span></button>
            </div>
        </form>

        <section class="flex min-h-[420px] flex-col justify-between overflow-hidden rounded-[1.75rem] border border-[#d8dfcf] bg-[#edf1e8] p-5 sm:p-6" data-ai-stream-panel aria-live="polite">
            <div class="min-h-0 grow">
                <div class="flex h-72 items-center justify-center" data-ai-stream-empty>
                    <div class="flex max-w-xs flex-col items-center text-center">
                        <x-brand-logo variant="icon" size="lg" class="h-16 w-16 opacity-20" />
                        <p class="mt-4 font-display text-lg font-semibold text-ink">Siap membantu belajarmu</p>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Ajukan pertanyaan dan jawaban AI akan ditampilkan di sini.</p>
                    </div>
                </div>

                <div class="hidden" data-ai-stream-skeleton role="status" aria-label="AI sedang menyusun jawaban">
                    <div class="flex min-h-72 flex-col items-center justify-center gap-4">
                        <x-brand-logo variant="icon" size="lg" class="h-16 w-16 animate-pulse opacity-35" />
                        <p class="text-sm font-medium text-slate-600">Menyiapkan jawaban...</p>
                    </div>
                </div>

                <p class="hidden rounded-xl border border-[#d8dfcf] bg-white/60 px-4 py-3 text-sm text-slate-700" data-ai-stream-status></p>
                <div class="markdown-content hidden max-h-80 overflow-y-auto overscroll-contain rounded-2xl border border-[#d8dfcf] bg-white/75 p-5 pr-3" data-ai-stream-output></div>
            </div>

            <div class="flex flex-wrap items-center gap-2 border-t border-[#cbd5c3]/70 pt-4">
                <a class="btn-primary hidden" data-ai-stream-link href="#">Buka jawaban tersimpan <span aria-hidden="true">→</span></a>
                <button class="btn-secondary hidden" type="button" data-ai-stream-reset>Tanya lagi</button>
                <span class="rounded-full bg-white/80 px-3 py-1.5 text-xs font-medium text-slate-700">Kontekstual</span>
                <span class="rounded-full bg-white/80 px-3 py-1.5 text-xs font-medium text-slate-700">Ringkas &amp; jelas</span>
            </div>
        </section>
    </div>

    <section aria-labelledby="faq-heading">
        <div class="section-heading mb-4">
            <p class="text-sm font-semibold text-teal">Butuh bantuan?</p>
            <h2 class="mt-1 font-display text-2xl font-semibold" id="faq-heading">Pertanyaan umum</h2>
        </div>
        <div class="grid gap-3 md:grid-cols-2">
            <details class="surface-card group p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                    Bagaimana cara mengajukan pertanyaan yang baik?
                    <span class="text-xl text-teal transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-slate-600">Sebutkan topik, bagian yang membingungkan, dan jenis bantuan yang kamu inginkan.</p>
            </details>
            <details class="surface-card group p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                    Apakah pertanyaan dasar boleh diajukan?
                    <span class="text-xl text-teal transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-slate-600">Boleh. Konsep dasar dan prasyarat tetap relevan jika membantu memahami mata kuliah yang dipilih.</p>
            </details>
            <details class="surface-card group p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                    Dari mana AI mendapatkan konteks?
                    <span class="text-xl text-teal transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-slate-600">AI menggunakan deskripsi mata kuliah dan ringkasan materi yang tersedia. Verifikasi jawaban dengan sumber resmi.</p>
            </details>
            <details class="surface-card group p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                    Di mana melihat jawaban sebelumnya?
                    <span class="text-xl text-teal transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-slate-600">Buka menu Riwayat atau pilih tombol hasil tersimpan setelah AI selesai menjawab.</p>
            </details>
        </div>
    </section>
</div>
@endsection
