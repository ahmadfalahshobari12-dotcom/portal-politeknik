@extends('layouts.app')

@section('title', $partner['short_name'].' — Mitra Industri Politeknik Nusantara')
@section('meta_description', 'Profil mitra industri '.$partner['legal_name'].': ruang lingkup kerja sama, bidang fokus, dan lowongan magang aktif.')

@section('content')
    <x-breadcrumb-bar
        :back-url="route('partners.index')"
        back-label="Kembali ke Daftar Mitra"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Mitra Industri', 'url' => route('partners.index')],
            ['label' => $partner['short_name']],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            {{-- KARTU PROFIL PERUSAHAAN --}}
            <article class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-lg min-w-0">
                        <div class="w-20 h-20 rounded-md {{ $partner['initials_class'] }} flex items-center justify-center shrink-0">
                            <span class="font-headline text-headline-md">{{ $partner['initials'] }}</span>
                        </div>

                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                <x-badge variant="navy">{{ $partner['sector_label'] }}</x-badge>
                                <x-badge variant="teal" icon="work" class="tabular-nums">{{ $partner['active_vacancies'] }} Lowongan Aktif</x-badge>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                                {{ $partner['legal_name'] }}
                            </h1>

                            <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-xs text-light-on-surface-variant">
                                <span class="inline-flex items-center gap-gutter-xs">
                                    <x-icon name="location_on" class="text-title-md" />
                                    <span class="font-body text-body-md">{{ $partner['city'] }}</span>
                                </span>
                                <span class="inline-flex items-center gap-gutter-xs tabular-nums">
                                    <x-icon name="handshake" class="text-title-md" />
                                    <span class="font-body text-body-md">Mitra Strategis sejak {{ $partner['since'] }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ $partner['website'] }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-navy btn-md w-full sm:w-auto">
                            <span class="font-label text-label-lg">Kunjungi Website Resmi</span>
                            <x-icon name="open_in_new" class="text-title-md" />
                        </a>
                    </div>
                </div>

                {{-- BADGE JENIS KERJA SAMA --}}
                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-label text-label-md text-light-on-surface-variant mr-gutter-xs">Ruang Lingkup Kerja Sama:</span>
                    @foreach ($partner['cooperation_items'] as $cooperation)
                        <x-badge :variant="$cooperation['badge']" :icon="$cooperation['icon']">{{ $cooperation['label'] }}</x-badge>
                    @endforeach
                </div>
            </article>

            {{-- DESKRIPSI & INFORMASI MITRA --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <section class="lg:col-span-8 card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Deskripsi Kerja Sama</h2>

                    @foreach ($partner['description'] as $paragraph)
                        <p class="font-body {{ $loop->first ? 'text-body-lg' : 'text-body-md' }} text-light-on-surface-variant text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm">
                        @foreach ($partner['metrics'] as $metric)
                            <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                                <span class="font-title text-title-lg text-teal-deep tabular-nums">{{ $metric['value'] }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $metric['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <aside class="lg:col-span-4 card p-gutter-lg flex flex-col gap-gutter-md self-start w-full">
                    <h2 class="font-title text-title-lg text-light-on-surface">Informasi Mitra</h2>

                    <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                        <div class="pt-gutter-xs flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Kantor Operasional</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $partner['office'] }}</dd>
                        </div>
                        <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Bidang Fokus Magang</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $partner['focus'] }}</dd>
                        </div>
                        <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Program Studi Sasaran</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $partner['target_programs'] }}</dd>
                        </div>
                        <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Website Resmi</dt>
                            <dd class="font-body text-body-md text-teal-deep break-all">
                                <a href="{{ $partner['website'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-deep-navy transition-colors duration-150 rounded">{{ $partner['website'] }}</a>
                            </dd>
                        </div>
                    </dl>
                </aside>
            </div>

            {{-- LOWONGAN MAGANG DI MITRA INI --}}
            <section class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-teal-deep">Peluang Penempatan Terbuka</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Lowongan Magang di Mitra Ini</h2>
                    </div>
                    <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">
                        {{ count($vacancies) }} Posisi Aktif Tersedia
                    </span>
                </div>

                @if (count($vacancies) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($vacancies as $job)
                            <article class="h-full flex flex-col justify-between card p-gutter-lg gap-gutter-md hover:border-teal-accent transition-colors duration-150">
                                <div class="flex flex-col gap-gutter-md">
                                    <div class="flex items-center justify-between gap-gutter-xs">
                                        <x-work-mode-badge :mode="$job['mode']" />
                                        <x-badge variant="navy" class="tabular-nums">{{ $job['quota_label'] }}</x-badge>
                                    </div>

                                    <header class="flex flex-col gap-gutter-xs">
                                        <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                                            <a href="{{ route('internships.show', $job['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job['title'] }}</a>
                                        </h3>
                                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $job['summary'] }}</p>
                                    </header>

                                    <div class="flex flex-wrap gap-x-gutter-md gap-y-gutter-xs text-light-on-surface-variant">
                                        <span class="inline-flex items-center gap-gutter-xs">
                                            <x-icon name="location_on" class="text-title-md" />
                                            <span class="font-body text-body-md">{{ $job['location_full'] }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-gutter-xs tabular-nums">
                                            <x-icon name="event" class="text-title-md" />
                                            <span class="font-body text-body-md">Batas: {{ $job['deadline_short'] }}</span>
                                        </span>
                                    </div>
                                </div>

                                <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-md text-teal-deep">Konversi 20 SKS</span>
                                    <a href="{{ route('internships.show', $job['slug']) }}" class="btn btn-primary btn-sm">
                                        <span>Lihat Detail Lowongan</span>
                                        <x-icon name="arrow_forward" class="text-title-md" />
                                    </a>
                                </footer>
                            </article>
                        @endforeach
                    </div>
                @else
                    <x-empty-state icon="work_off" title="Belum Ada Lowongan Aktif"
                                   description="Saat ini belum ada posisi magang terbuka di mitra ini. Jelajahi lowongan dari mitra industri lainnya.">
                        <a href="{{ route('internships.index') }}" class="btn btn-navy btn-md">Lihat Semua Lowongan</a>
                    </x-empty-state>
                @endif
            </section>
        </div>
    </section>
@endsection
