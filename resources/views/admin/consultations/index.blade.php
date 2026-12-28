@extends('layouts.app')

@section('title', 'Log konsultasi AI')

@section('content')
@php
    $hasFilters = request()->filled('q') || request()->filled('course_id') || request()->filled('date') || $sort === 'oldest';
    $baseQuery = array_filter([
        'q' => request('q'),
        'course_id' => request('course_id'),
        'date' => $selectedDate,
        'sort' => $sort,
    ], fn ($value) => $value !== null && $value !== '');
@endphp

<div class="space-y-6">
    <header class="page-heading flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <h1 class="font-display text-3xl font-semibold tracking-tight">Log AI</h1>

        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 shadow-sm">
                <span class="size-2 rounded-full bg-teal" aria-hidden="true"></span>
                <span class="tabular-nums text-ink">{{ number_format($totalLogs) }}</span>
                <span class="font-medium text-slate-500">Total</span>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 shadow-sm">
                <span class="text-[#c48b2d]" aria-hidden="true">★</span>
                <span class="tabular-nums text-ink">{{ number_format($ratedCount) }}</span>
                <span class="font-medium text-slate-500">Diulas</span>
            </div>
            @if ($averageRating !== null)
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#f7eee2] px-3.5 py-2 tabular-nums text-[#875f24]">
                    <span aria-hidden="true">★</span>
                    <span>{{ number_format((float) $averageRating, 1) }}/5</span>
                </div>
            @endif
        </div>
    </header>

    <section class="surface-card overflow-hidden">
        <form class="grid gap-3 p-4 sm:p-5 lg:grid-cols-[minmax(0,1fr)_175px_220px_auto]" method="GET" action="{{ route('admin.consultations.index') }}">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari pertanyaan atau kategori...">
            <input class="form-control" type="date" name="date" value="{{ $selectedDate }}" aria-label="Filter tanggal">
            <select class="form-control" name="course_id" aria-label="Filter mata kuliah">
                <option value="">Semua mata kuliah</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} · {{ $course->name }}</option>
                @endforeach
            </select>
            <input type="hidden" name="sort" value="{{ $sort }}">
            <button class="btn-primary min-h-12 px-6" type="submit">Terapkan</button>
        </form>

        <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 bg-slate-50/70 px-4 py-3 sm:px-5">
            <span class="mr-1 text-xs font-semibold uppercase tracking-wide text-slate-400">Urut</span>
            <a
                href="{{ route('admin.consultations.index', array_merge($baseQuery, ['sort' => 'latest'])) }}"
                class="{{ $sort === 'latest' ? 'bg-teal text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-ink' }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-semibold transition"
            >
                <span aria-hidden="true">↓</span>
                <span>Terbaru</span>
            </a>
            <a
                href="{{ route('admin.consultations.index', array_merge($baseQuery, ['sort' => 'oldest'])) }}"
                class="{{ $sort === 'oldest' ? 'bg-teal text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-ink' }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-semibold transition"
            >
                <span aria-hidden="true">↑</span>
                <span>Terlama</span>
            </a>

            @if ($courses->isNotEmpty())
                <span class="mx-1 hidden h-4 w-px bg-slate-200 sm:inline-block" aria-hidden="true"></span>
                <span class="mr-1 text-xs font-semibold uppercase tracking-wide text-slate-400">Matkul</span>
                @foreach ($courses->take(6) as $course)
                    @php
                        $isActiveCourse = (string) request('course_id') === (string) $course->id;
                        $courseQuery = $isActiveCourse
                            ? collect($baseQuery)->except('course_id')->all()
                            : array_merge($baseQuery, ['course_id' => $course->id]);
                    @endphp
                    <a
                        href="{{ route('admin.consultations.index', $courseQuery) }}"
                        class="{{ $isActiveCourse ? 'bg-ink text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-ink' }} inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold transition"
                    >
                        {{ $course->code }}
                    </a>
                @endforeach
            @endif

            @if ($selectedDate)
                <a
                    href="{{ route('admin.consultations.index', collect($baseQuery)->except('date')->all()) }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#edf1e8] px-3 py-1.5 text-xs font-semibold text-teal transition hover:bg-[#dfe7dc]"
                >
                    <span>{{ \Illuminate\Support\Carbon::parse($selectedDate)->format('d M Y') }}</span>
                    <span aria-hidden="true">×</span>
                </a>
            @endif

            @if ($hasFilters)
                <a href="{{ route('admin.consultations.index') }}" class="ml-auto inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-semibold text-clay transition hover:bg-[#f7e9e2]">
                    <span>Reset</span>
                    <span aria-hidden="true">×</span>
                </a>
            @endif
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-2" aria-label="Daftar log konsultasi">
        @forelse ($consultations as $consultation)
            <article class="surface-card flex h-full flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                {{-- Header: Siapa & Mata kuliah --}}
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-3.5">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-[#edf1e8] text-xs font-bold text-teal" aria-hidden="true">
                            {{ strtoupper(mb_substr($consultation->user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ $consultation->user->name }}</p>
                            <p class="truncate text-xs tabular-nums text-slate-500">{{ $consultation->created_at->format('d M Y · H:i') }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-[#edf1e8] px-3 py-1 text-xs font-semibold text-teal" title="{{ $consultation->course->name }}">
                        {{ $consultation->course->code }}
                    </span>
                </div>

                {{-- Body: Pertanyaan & Review --}}
                <div class="flex flex-1 flex-col gap-4 p-5">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pertanyaan</p>
                        <p class="mt-1.5 line-clamp-3 text-[15px] font-medium leading-6 text-ink">{{ $consultation->question }}</p>
                        @if ($consultation->category_tag)
                            <span class="mt-2.5 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">#{{ $consultation->category_tag }}</span>
                        @endif
                    </div>

                    <div class="mt-auto rounded-2xl {{ $consultation->feedback ? 'bg-[#fbf7ef] ring-1 ring-inset ring-[#eadbc0]' : 'bg-slate-50 ring-1 ring-inset ring-slate-200/70' }} px-4 py-3">
                        @if ($consultation->feedback)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#9c7838]">Ulasan</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#875f24]" aria-label="Rating {{ $consultation->feedback->rating }} dari 5">
                                    <span class="tracking-tight text-[#c48b2d]" aria-hidden="true">{{ str_repeat('★', $consultation->feedback->rating) }}{{ str_repeat('☆', max(0, 5 - $consultation->feedback->rating)) }}</span>
                                    <span class="tabular-nums">{{ $consultation->feedback->rating }}/5</span>
                                </span>
                            </div>
                            @if ($consultation->feedback->comment)
                                <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-slate-700">{{ $consultation->feedback->comment }}</p>
                            @endif
                        @else
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ulasan</span>
                                <span class="text-xs font-medium text-slate-500">Belum ada ulasan</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Footer: Mata kuliah & Aksi --}}
                <div class="flex flex-col items-stretch justify-between gap-3 border-t border-slate-100 px-5 py-3 sm:flex-row sm:items-center">
                    <span class="min-w-0 break-words text-xs text-slate-500 sm:truncate">{{ $consultation->course->name }}</span>
                    <a class="btn-secondary w-full shrink-0 px-4 py-2 text-xs sm:w-auto" href="{{ route('consultations.show', $consultation) }}">
                        <span>Lihat jawaban</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="surface-card col-span-full p-10 text-center">
                <p class="font-medium text-ink">Tidak ada log ditemukan.</p>
                @if ($hasFilters)
                    <a class="btn-secondary mt-4 px-4 py-2 text-xs" href="{{ route('admin.consultations.index') }}">Reset filter</a>
                @endif
            </div>
        @endforelse
    </section>

    <div>{{ $consultations->links() }}</div>
</div>
@endsection
