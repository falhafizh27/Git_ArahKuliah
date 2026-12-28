@extends('layouts.app')

@section('title', 'Kelola pengguna')

@section('content')
<div class="space-y-6">
    <header class="page-heading">
        <h2 class="mt-2 font-display text-3xl font-semibold">Pengguna</h2>
        <p class="mt-2 text-slate-600">Kelola akses dan peran anggota ArahKuliah.</p>
    </header>
    <form class="surface-card flex flex-col gap-3 p-4 sm:flex-row" method="GET">
        <input class="form-control flex-1" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIM">
        <button class="btn-secondary min-h-12" type="submit">Cari pengguna</button>
    </form>

    <div class="grid gap-3">
        @forelse ($users as $user)
            <article class="surface-card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                <div class="flex min-w-0 items-center gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#edf1e8] font-semibold text-teal">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <h3 class="truncate font-semibold">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs font-normal text-slate-500">(Anda)</span>@endif</h3>
                        <p class="truncate text-sm text-slate-600">{{ $user->email }}</p>
                        <p class="mt-1 text-xs text-slate-500">NIM {{ $user->nim ?: '—' }} · Semester {{ $user->semester ?: '—' }}</p>
                    </div>
                </div>
                <form class="flex flex-wrap items-center gap-2" method="POST" action="{{ route('admin.users.role', $user) }}">
                    @csrf
                    @method('PATCH')
                    <select class="form-control min-h-11 w-auto min-w-32" name="role_id" @disabled($user->is(auth()->user()))>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    @unless ($user->is(auth()->user()))
                        <button class="btn-primary min-h-11">Simpan peran</button>
                    @endunless
                </form>
            </article>
        @empty
            <div class="surface-card p-8 text-center text-slate-600">Pengguna tidak ditemukan.</div>
        @endforelse
    </div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
