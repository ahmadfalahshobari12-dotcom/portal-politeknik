@extends('layouts.app')

@section('title', 'Mitra Industri — Politeknik Nusantara')
@section('meta_description', 'Direktori mitra industri Politeknik Nusantara untuk magang bersertifikat, rekrutmen lulusan, riset terapan, dan penyelarasan kurikulum.')

@php
    $hasFilter = $q !== '' || $sector !== '' || $cooperation !== '';
    $pillBase = 'px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-150';
    $activePill = 'bg-teal-deep text-on-teal-deep';
    $idlePill = 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-teal-accent';
@endphp

@section('content')
    <x-page-header
        title="Daftar Mitra Industri"
        description="Direktori perusahaan dan institusi mitra strategis Politeknik Nusantara dalam penyelenggaraan magang bersertifikat, rekrutmen lulusan, riset terapan, dan penyelarasan kurikulum."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Mitra Industri'],
        ]" />

    {{-- PENCARIAN & FILTER --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route('partners.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <div class="md:col-span-6">
                    <label for="partner-search" class="sr-only">Cari nama mitra industri</label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input id="partner-search" type="search" name="q" value="{{ $q }}" maxlength="100"
                               placeholder="Cari nama mitra industri..."
                               class="field pl-10 pr-gutter-md">
                    </div>
                </div>

                <div class="md:col-span-4">
                    <label for="partner-sector" class="block font-label text-label-md text-light-on-surface-variant mb-gutter-xs">Filter sektor industri</label>
                    <select id="partner-sector" name="sektor" class="field" onchange="this.form.submit()">
                        <option value="">Semua Sektor Industri</option>
                        @foreach ($sectorOptions as $key => $label)
                            <option value="{{ $key }}" @selected($sector === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($cooperation !== '')
                    <input type="hidden" name="kerja_sama" value="{{ $cooperation }}">
                @endif

                <div class="md:col-span-2 flex items-center gap-gutter-sm">
                    <button type="submit" class="btn btn-navy btn-md flex-1">Terapkan</button>
                </div>
            </form>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter jenis kerja sama">
                    <span class="font-label text-label-md text-light-on-surface-variant mr-gutter-xs">Jenis Kerja Sama:</span>
                    <a href="{{ route('partners.index', array_filter(['q' => $q, 'sektor' => $sector])) }}"
                       @if ($cooperation === '') aria-current="true" @endif
                       class="{{ $pillBase }} {{ $cooperation === '' ? $activePill : $idlePill }}">Semua</a>
                    @foreach ($cooperationOptions as $key => $item)
                        <a href="{{ route('partners.index', array_filter(['q' => $q, 'sektor' => $sector, 'kerja_sama' => $key])) }}"
                           @if ($cooperation === $key) aria-current="true" @endif
                           class="{{ $pillBase }} {{ $cooperation === $key ? $activePill : $idlePill }}">{{ $item['short'] }}</a>
                    @endforeach
                </div>

                <div class="flex items-center gap-gutter-md">
                    <span class="font-label text-label-md text-light-on-surface-variant tabular-nums" role="status">
                        {{ $resultCount }} dari {{ $totalAll }} Mitra Ditampilkan
                    </span>
                    @if ($hasFilter)
                        <a href="{{ route('partners.index') }}" class="font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 whitespace-nowrap">Reset Filter</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR MITRA --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @if ($partners->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($partners as $partner)
                        <x-partner-card :partner="$partner" />
                    @endforeach
                </div>

                <x-pagination :paginator="$partners" />
            @else
                <x-empty-state icon="search_off" title="Mitra Industri Tidak Ditemukan"
                               description="Coba ubah kata kunci pencarian atau setel ulang filter sektor dan jenis kerja sama.">
                    <a href="{{ route('partners.index') }}" class="btn btn-navy btn-md">Reset Filter</a>
                </x-empty-state>
            @endif

            <div class="card p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-teal-deep">Portal Karir &amp; Magang</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Temukan lowongan magang terbuka dari mitra industri kami</h2>
                </div>
                <a href="{{ route('internships.index') }}" class="btn btn-primary btn-md self-start sm:self-auto shrink-0">
                    <x-icon name="work" class="text-title-md" />
                    <span class="font-label text-label-lg font-bold">Lihat Lowongan Magang</span>
                </a>
            </div>
        </div>
    </section>
@endsection
