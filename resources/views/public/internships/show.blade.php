@extends('layouts.app')

@section('title', $job['title'].' — Lowongan Magang Politeknik Nusantara')
@section('meta_description', $job['summary'])

@section('content')
    <x-breadcrumb-bar
        :back-url="route('internships.index')"
        back-label="Kembali ke Daftar Lowongan"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Lowongan Magang', 'url' => route('internships.index')],
            ['label' => $job['title']],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- KOLOM KIRI: DESKRIPSI TUGAS & PERSYARATAN --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0 w-full">
                    <header class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            <x-status-badge :status="$job['status']" />
                            <x-badge variant="muted">Konversi 20 SKS · Magang Bersertifikat</x-badge>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                            {{ $job['title'] }}
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            {{ $job['intro'] }}
                        </p>
                    </header>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Deskripsi Tugas</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            {{ $job['description_intro'] }}
                        </p>
                        <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                            @foreach ($job['responsibilities'] as $item)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-icon name="check_circle" class="text-title-md text-teal-deep mt-0.5" />
                                    <span class="font-body text-body-md">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Persyaratan Pelamar</h2>
                        <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                            @foreach ($job['requirements'] as $item)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-icon name="arrow_right" class="text-title-md text-deep-navy mt-0.5" />
                                    <span class="font-body text-body-md">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                {{-- KOLOM KANAN: KARTU RINGKASAN STICKY --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-24 w-full min-w-0">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-lg">
                        {{-- IDENTITAS MITRA & STATUS --}}
                        <div class="flex items-center justify-between gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                <div class="w-12 h-12 rounded-md {{ $job['partner']['initials_class'] }} flex items-center justify-center shrink-0">
                                    <span class="font-title text-title-md">{{ $job['partner']['initials'] }}</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <a href="{{ route('partners.show', $job['partner']['slug']) }}" class="font-title text-title-md text-light-on-surface hover:text-teal-deep transition-colors duration-150 text-balance rounded">{{ $job['partner']['short_name'] }}</a>
                                    <span class="font-label text-label-sm text-light-on-surface-variant">{{ $job['partner']['sector_label'] }}</span>
                                </div>
                            </div>
                            <x-status-badge :status="$job['status']" class="shrink-0" />
                        </div>

                        {{-- RINGKASAN DETAIL --}}
                        <dl class="flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="location_on" class="text-title-md" />
                                    <span class="font-body text-body-md">Lokasi</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $job['location_full'] }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="laptop_mac" class="text-title-md" />
                                    <span class="font-body text-body-md">Mode Kerja</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $job['mode_label'] }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="schedule" class="text-title-md" />
                                    <span class="font-body text-body-md">Durasi</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $job['duration'] }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="group" class="text-title-md" />
                                    <span class="font-body text-body-md">Kuota</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $job['quota_full'] }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="payments" class="text-title-md" />
                                    <span class="font-body text-body-md">Uang Saku</span>
                                </dt>
                                <dd class="font-label text-label-lg text-teal-deep tabular-nums text-right">{{ $job['allowance_full'] }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="event" class="text-title-md" />
                                    <span class="font-body text-body-md">{{ $job['is_open'] ? 'Batas Pendaftaran' : 'Ditutup Sejak' }}</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $job['deadline_long'] }}</dd>
                            </div>
                        </dl>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                            @if ($job['is_open'] && $job['apply_href'])
                                <a href="{{ $job['apply_href'] }}"
                                   @if ($job['apply_external']) target="_blank" rel="noopener noreferrer" @endif
                                   class="btn btn-primary btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                    @if ($job['apply_external'])
                                        <x-icon name="open_in_new" class="text-title-md" />
                                    @endif
                                    <span class="sr-only">(dibuka di kanal resmi mitra)</span>
                                </a>

                                <p class="p-gutter-sm rounded bg-teal-surface text-on-teal-surface font-label text-label-md text-center break-words">
                                    @if ($job['apply_external'])
                                        Lamaran Anda diteruskan ke situs resmi mitra: {{ $job['apply_channel'] }}.
                                    @else
                                        Kirim lamaran melalui email resmi mitra: {{ $job['apply_channel'] }}.
                                    @endif
                                </p>
                            @else
                                <button type="button" disabled aria-disabled="true"
                                        class="btn btn-disabled btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                </button>

                                <p class="p-gutter-sm rounded bg-error-surface text-light-error font-label text-label-md text-center">
                                    Pendaftaran lowongan ini telah ditutup pada {{ $job['deadline_long'] }}.
                                </p>
                            @endif

                            <a href="{{ route('partners.show', $job['partner']['slug']) }}"
                               class="btn btn-outline w-full py-gutter-sm text-label-md">
                                <span>Lihat Profil Mitra</span>
                                <x-icon name="arrow_forward" class="text-title-md" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- LOWONGAN LAIN DI MITRA YANG SAMA --}}
            @if (count($otherVacancies) > 0)
                <div class="mt-gutter-xl flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-teal-deep">Peluang Lainnya</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Lowongan Aktif Lain di {{ $job['partner']['short_name'] }}</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($otherVacancies as $other)
                            <article class="card p-gutter-lg flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-work-mode-badge :mode="$other['mode']" />
                                        <x-badge variant="navy" class="tabular-nums">{{ $other['quota_label'] }}</x-badge>
                                    </div>
                                    <h3 class="font-title text-title-lg text-light-on-surface">
                                        <a href="{{ route('internships.show', $other['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $other['title'] }}</a>
                                    </h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $other['summary'] }}</p>
                                </div>
                                <a href="{{ route('internships.show', $other['slug']) }}" class="btn btn-outline btn-sm self-start">
                                    <span>Lihat Detail</span>
                                    <x-icon name="arrow_forward" class="text-title-md" />
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
