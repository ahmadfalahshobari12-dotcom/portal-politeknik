@extends('layouts.app')

@section('title', 'Lowongan Magang Industri - Politeknik Nusantara')
@section('meta_description', 'Lowongan magang bersertifikat konversi 20 SKS dari perusahaan mitra resmi Politeknik Nusantara. Filter berdasarkan mitra dan mode kerja.')

@php
    $hasFilter = $q !== '' || $partnerSlug !== '' || $mode !== '' || $status !== 'open';
    $pillBase = 'px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-150';
    $activePill = 'bg-teal-deep text-on-teal-deep';
    $idlePill = 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-teal-accent';
    $baseQuery = array_filter([
        'q' => $q,
        'mitra' => $partnerSlug,
        'status' => $status === 'open' ? null : $status,
    ], fn ($value) => $value !== '' && $value !== null);
@endphp

@section('content')
    <x-page-header
        title="Lowongan Magang Industri"
        description="Jelajahi peluang penempatan magang bersertifikat konversi 20 SKS dari perusahaan mitra resmi Politeknik Nusantara."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Lowongan Magang'],
        ]" />

    {{-- PENCARIAN & FILTER --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route('internships.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <div class="md:col-span-4 min-w-0">
                    <label for="job-search" class="sr-only">Cari judul posisi atau nama mitra</label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input id="job-search" type="search" name="q" value="{{ $q }}" maxlength="100"
                               placeholder="Cari judul posisi atau nama mitra..."
                               class="field pl-10 pr-gutter-md">
                    </div>
                </div>

                <div class="md:col-span-3 min-w-0">
                    <label for="job-partner" class="sr-only">Filter mitra industri</label>
                    <select id="job-partner" name="mitra" class="field" onchange="this.form.submit()">
                        <option value="">Semua Mitra Industri</option>
                        @foreach ($partnerOptions as $slug => $name)
                            <option value="{{ $slug }}" @selected($partnerSlug === $slug)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 min-w-0">
                    <label for="job-status" class="sr-only">Filter status lowongan</label>
                    <select id="job-status" name="status" class="field" onchange="this.form.submit()">
                        @foreach ($statusOptions as $key => $item)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($mode !== '')
                    <input type="hidden" name="mode" value="{{ $mode }}">
                @endif

                <div class="md:col-span-3 flex flex-wrap items-center gap-gutter-sm">
                    <button type="submit" class="btn btn-navy btn-md flex-1">Terapkan Filter</button>
                    @if ($hasFilter)
                        <a href="{{ route('internships.index') }}" class="btn btn-outline btn-md">Reset</a>
                    @endif
                </div>
            </form>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter mode kerja">
                    <span class="font-label text-label-md text-light-on-surface-variant mr-gutter-xs">Mode Kerja:</span>
                    <a href="{{ route('internships.index', $baseQuery) }}"
                       @if ($mode === '') aria-current="true" @endif
                       class="{{ $pillBase }} {{ $mode === '' ? $activePill : $idlePill }}">Semua</a>
                    @foreach ($modeOptions as $key => $item)
                        <a href="{{ route('internships.index', $baseQuery + ['mode' => $key]) }}"
                           @if ($mode === $key) aria-current="true" @endif
                           class="{{ $pillBase }} {{ $mode === $key ? $activePill : $idlePill }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums" role="status">
                    {{ $resultCount }} dari {{ $totalAll }} Lowongan Ditampilkan
                </span>
            </div>
        </div>
    </section>

    {{-- DAFTAR LOWONGAN --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @if ($jobs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($jobs as $job)
                        <x-internship-card :job="$job" variant="detailed" />
                    @endforeach
                </div>

                <x-pagination :paginator="$jobs" />
            @else
                <x-empty-state icon="work_off" title="Lowongan Magang Tidak Ditemukan"
                               description="Ubah kata kunci pencarian atau setel ulang filter mitra dan mode kerja.">
                    <a href="{{ route('internships.index') }}" class="btn btn-navy btn-md">Reset Filter</a>
                </x-empty-state>
            @endif
        </div>
    </section>
@endsection
