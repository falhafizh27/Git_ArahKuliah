@props([
    'variant' => 'lockup',
    'size' => 'md',
])

@php
    $blendClass = 'select-none object-contain brightness-[1.04] contrast-[1.08] mix-blend-multiply';

    $iconSizes = [
        'sm' => 'h-8 w-auto',
        'md' => 'h-9 w-auto',
        'lg' => 'h-12 w-auto',
    ];

    $kataSizes = [
        'sm' => 'h-7 w-auto',
        'md' => 'h-8 w-auto',
        'lg' => 'h-10 w-auto',
    ];

    $fullSizes = [
        'sm' => 'h-24 w-auto',
        'md' => 'h-32 w-auto',
        'lg' => 'h-40 w-auto',
    ];
@endphp

@if ($variant === 'full')
    <img
        src="{{ asset('Logo_full.png') }}"
        alt="ArahKuliah — Navigasi Pendidikan"
        {{ $attributes->class([$blendClass, $fullSizes[$size] ?? $fullSizes['md']]) }}
    >
@elseif ($variant === 'icon')
    <img
        src="{{ asset('Logo_icon.png') }}"
        alt="Ikon ArahKuliah"
        {{ $attributes->class([$blendClass, $iconSizes[$size] ?? $iconSizes['md']]) }}
    >
@elseif ($variant === 'kata')
    <img
        src="{{ asset('Logo_kata.png') }}"
        alt="ArahKuliah — Navigasi Pendidikan"
        {{ $attributes->class([$blendClass, $kataSizes[$size] ?? $kataSizes['md']]) }}
    >
@else
    <span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
        <img
            src="{{ asset('Logo_icon.png') }}"
            alt=""
            aria-hidden="true"
            class="{{ $blendClass }} {{ $iconSizes[$size] ?? $iconSizes['md'] }} shrink-0"
        >
        <img
            src="{{ asset('Logo_kata.png') }}"
            alt="ArahKuliah — Navigasi Pendidikan"
            class="{{ $blendClass }} {{ $kataSizes[$size] ?? $kataSizes['md'] }} shrink-0"
        >
    </span>
@endif
