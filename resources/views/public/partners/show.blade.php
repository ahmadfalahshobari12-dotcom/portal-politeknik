@extends('layouts.app')

@section('title', $partner->name.' - Mitra Industri Politeknik Nusantara')
@section('meta_description', 'Profil mitra industri '.$partner->name.': sektor '.$partner->sector.', jenis kerja sama '.$partner->cooperation_type.', dan lowongan magang aktif.')

@section('content')
    <x-breadcrumb-bar
        :back-url="route('partners.index')"
        back-label="Kembali ke Daftar Mitra"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Mitra Industri', 'url' => route('partners.index')],
            ['label' => \Illuminate\Support\Str::limit($partner->name, 48)],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            {{-- KARTU PROFIL PERUSAHAAN --}}
            <article class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg min-w-0">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-lg min-w-0">
                        @if ($partner->logo_url)
                            <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="w-20 h-20 rounded-md object-cover border border-light-outline-variant shrink-0">
                        @else
                            <div class="w-20 h-20 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                <span class="font-headline text-headline-md">{{ $partner->initials }}</span>
                            </div>
                        @endif

                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                <x-badge variant="navy">{{ $partner->sector }}</x-badge>
                                <x-badge variant="teal" icon="work" class="tabular-nums">{{ $partner->active_internships_count }} Lowongan Aktif</x-badge>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance break-words">
                                {{ $partner->name }}
                            </h1>

                            <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-xs text-light-on-surface-variant">
                                <span class="inline-flex items-center gap-gutter-xs">
                                    <x-icon name="handshake" class="text-title-md" />
                                    <span class="font-body text-body-md">Jenis Kerja Sama: {{ $partner->cooperation_type }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    @if ($partner->website)
                        <div class="shrink-0">
                            <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer"
                               class="btn btn-navy btn-md w-full sm:w-auto">
                                <span class="font-label text-label-lg">Kunjungi Website Resmi</span>
                                <x-icon name="open_in_new" class="text-title-md" />
                            </a>
                        </div>
                    @endif
                </div>
            </article>

            {{-- DESKRIPSI & INFORMASI MITRA --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <section class="lg:col-span-8 card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md min-w-0">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Deskripsi Kerja Sama</h2>

                    @php
                        $descriptionParagraphs = collect(preg_split('/\R{2,}/', trim((string) $partner->description)))->filter()->values();
                    @endphp
                    @forelse ($descriptionParagraphs as $paragraph)
                        <p class="font-body {{ $loop->first ? 'text-body-lg' : 'text-body-md' }} text-light-on-surface-variant text-pretty whitespace-pre-line">
                            {{ $paragraph }}
                        </p>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Deskripsi kerja sama belum tersedia.</p>
                    @endforelse
                </section>

                <aside class="lg:col-span-4 card p-gutter-lg flex flex-col gap-gutter-md self-start w-full min-w-0">
                    <h2 class="font-title text-title-lg text-light-on-surface">Informasi Mitra</h2>

                    <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                        <div class="pt-gutter-xs flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Sektor Industri</dt>
                            <dd class="font-body text-body-md text-light-on-surface break-words">{{ $partner->sector }}</dd>
                        </div>
                        <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Jenis Kerja Sama</dt>
                            <dd class="font-body text-body-md text-light-on-surface break-words">{{ $partner->cooperation_type }}</dd>
                        </div>
                        @if ($partner->email)
                            <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Email Resmi</dt>
                                <dd class="font-body text-body-md text-teal-deep break-all">
                                    <a href="mailto:{{ $partner->email }}" class="hover:text-deep-navy transition-colors duration-150 rounded">{{ $partner->email }}</a>
                                </dd>
                            </div>
                        @endif
                        @if ($partner->phone)
                            <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Telepon</dt>
                                <dd class="font-body text-body-md text-light-on-surface break-words">{{ $partner->phone }}</dd>
                            </div>
                        @endif
                        @if ($partner->website)
                            <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Website Resmi</dt>
                                <dd class="font-body text-body-md text-teal-deep break-all">
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="hover:text-deep-navy transition-colors duration-150 rounded">{{ $partner->website }}</a>
                                </dd>
                            </div>
                        @endif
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
                        {{ $vacancies->count() }} Posisi Aktif Tersedia
                    </span>
                </div>

                @if ($vacancies->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($vacancies as $job)
                            @php
                                $deadline = $job->deadline?->copy()->locale('id')->translatedFormat('d M Y') ?? '-';
                            @endphp
                            <article class="h-full flex flex-col justify-between card p-gutter-lg gap-gutter-md hover:border-teal-accent transition-colors duration-150 min-w-0">
                                <div class="flex flex-col gap-gutter-md">
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                        <x-work-mode-badge :mode="$job->work_mode" />
                                        <x-status-badge :status="$job->status" />
                                    </div>

                                    <header class="flex flex-col gap-gutter-xs">
                                        <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                                            <a href="{{ route('internships.show', $job->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job->title }}</a>
                                        </h3>
                                        <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($job->description, 150) }}</p>
                                    </header>

                                    <div class="flex flex-col gap-gutter-xs text-light-on-surface-variant">
                                        <span class="inline-flex items-center gap-gutter-xs">
                                            <x-icon name="location_on" class="text-title-md" />
                                            <span class="font-body text-body-md break-words">{{ $job->location ?: 'Lokasi belum diinformasikan' }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-gutter-xs tabular-nums">
                                            <x-icon name="event" class="text-title-md" />
                                            <span class="font-body text-body-md">Batas: {{ $deadline }}</span>
                                        </span>
                                    </div>
                                </div>

                                <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-md text-teal-deep">{{ $job->duration ?: 'Magang Bersertifikat' }}</span>
                                    <a href="{{ route('internships.show', $job->slug) }}" class="btn btn-primary btn-sm">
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
