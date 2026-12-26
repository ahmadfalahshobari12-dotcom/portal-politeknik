@extends('layouts.app')

@section('title', $program['jenjang'].' '.$program['name'].' — Politeknik Nusantara')
@section('meta_description', $program['description'])

@section('content')
    <x-breadcrumb-bar
        :back-url="route('study-programs.index')"
        back-label="Kembali ke Daftar Program Studi"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi', 'url' => route('study-programs.index')],
            ['label' => $program['jenjang'].' '.$program['name']],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- KONTEN UTAMA --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <header class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            <x-badge variant="navy">{{ $program['jenjang_label'] }}</x-badge>
                            <x-badge variant="teal">{{ $program['accreditation_detail'] ?? $program['accreditation'] }}</x-badge>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                            {{ $program['name'] }}
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            {{ $program['description'] }}
                        </p>
                    </header>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Kompetensi Lulusan &amp; Prospek Karier</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            @foreach ($program['careers'] as $career)
                                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                                    <h3 class="font-title text-title-md text-light-on-surface">{{ $career['title'] }}</h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $career['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Cara Belajar di {{ $program['name'] }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            Pembelajaran dirancang berbasis proyek industri dengan proporsi praktik laboratorium yang dominan. Setiap mahasiswa menyelesaikan studi kasus nyata dari mitra, mengikuti sertifikasi kompetensi, dan menjalani magang bersertifikat konversi 20 SKS sebelum lulus.
                        </p>
                        <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                            @foreach (['Praktikum laboratorium berbasis proyek industri', 'Sertifikasi kompetensi nasional dan industri', 'Magang bersertifikat bersama mitra resmi', 'Bimbingan karier dan portofolio sejak semester awal'] as $point)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-icon name="check_circle" class="text-title-md text-teal-deep mt-0.5" />
                                    <span class="font-body text-body-md">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                {{-- RINGKASAN AKADEMIK --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg w-full">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Informasi Akademik</h2>

                        <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                            <div class="pt-gutter-xs flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Gelar Lulusan</dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $program['degree'] }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Masa Studi</dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $program['duration'] }} ({{ $program['sks'] }})</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Rasio Praktik</dt>
                                <dd class="font-label text-label-lg text-teal-deep tabular-nums text-right">{{ $program['ratio'] }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Sertifikasi</dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $program['certification'] }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Akreditasi</dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $program['accreditation'] }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('internships.index') }}" class="btn btn-primary w-full px-gutter-lg py-gutter-sm text-label-lg">
                            <span>Lihat Lowongan Magang Terkait</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                    </div>
                </aside>
            </div>

            {{-- FASILITAS PENDUKUNG UTAMA --}}
            @if ($facility)
                <section class="card overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="lg:col-span-5">
                            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] }}"
                                 class="w-full h-full aspect-video lg:aspect-auto lg:min-h-[320px] object-cover" loading="lazy">
                        </div>
                        <div class="lg:col-span-7 p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap gap-gutter-xs">
                                <x-badge variant="navy">Fasilitas Pendukung Utama</x-badge>
                                <x-badge variant="muted">{{ $facility['category'] }}</x-badge>
                            </div>
                            <h2 class="font-headline text-headline-md text-light-on-surface text-balance">
                                {{ $facility['detail_title'] ?? $facility['name'] }}
                            </h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['description'] }}</p>

                            <div class="flex flex-wrap gap-x-gutter-md gap-y-gutter-sm text-light-on-surface tabular-nums">
                                @foreach ($facility['specs'] as $spec)
                                    <span class="inline-flex items-center gap-gutter-xs font-label text-label-md">
                                        <x-icon :name="$spec['icon']" class="text-teal-deep text-title-md" />
                                        {{ $spec['label'] }}
                                    </span>
                                @endforeach
                            </div>

                            <a href="{{ route('facilities.show', $facility['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded self-start">
                                <span>Lihat Detail Fasilitas</span>
                                <x-icon name="arrow_forward" class="text-title-md" />
                            </a>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </section>
@endsection
