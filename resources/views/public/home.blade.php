@extends('layouts.app')

@section('title', 'Politeknik Nusantara — Cetak Talenta Vokasi Siap Kerja & Berdaya Saing Global')

@section('content')
    {{-- 1. HERO SLIDER (Alpine.js) --}}
    <section aria-label="Sorotan Utama Politeknik Nusantara" class="relative bg-deep-navy text-on-deep-navy overflow-hidden" x-data="heroSlider">
        <div class="relative min-h-[480px] lg:min-h-[560px] flex items-center">
            @foreach ($heroSlides as $index => $slide)
                <div data-hero-slide
                     class="absolute inset-0 transition-opacity duration-[250ms] ease-surface-enter"
                     :class="current === {{ $index }} ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                    <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}"
                         class="w-full h-full object-cover object-center"
                         @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-deep-navy via-deep-navy/85 to-deep-navy/35"></div>
                </div>
            @endforeach

            <div class="relative z-10 w-full max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg pt-section-sm pb-24 lg:py-section">
                <div class="grid max-w-2xl">
                    @foreach ($heroSlides as $index => $slide)
                        <div x-show="current === {{ $index }}" x-transition.opacity.duration.250ms
                             class="col-start-1 row-start-1 flex flex-col gap-gutter-lg">
                            <div class="inline-flex items-center gap-gutter-xs self-start px-gutter-sm py-gutter-xs rounded-full bg-teal-deep text-on-teal-deep">
                                <x-icon name="verified" class="text-label-md" />
                                <span class="font-label text-label-md">{{ $slide['badge'] }}</span>
                            </div>

                            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-deep-navy text-balance">
                                {{ $slide['title'] }}
                            </h1>

                            <p class="font-body text-body-lg text-primary-95 max-w-prose text-pretty">
                                {{ $slide['subtitle'] }}
                            </p>

                            <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md pt-gutter-xs">
                                <a href="{{ route('internships.index') }}" class="btn btn-primary btn-lg w-full sm:w-auto">
                                    <x-icon name="work" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Cari Lowongan Magang</span>
                                </a>
                                <a href="{{ route('study-programs.index') }}" class="btn btn-lg w-full sm:w-auto border border-primary-90/40 bg-primary-20/80 text-on-deep-navy hover:bg-primary-30 focus-visible:ring-on-deep-navy">
                                    <span class="font-label text-label-lg">Program Studi</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="absolute inset-x-0 bottom-0 z-10 pointer-events-none">
                <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg pb-gutter-lg flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm pointer-events-auto">
                        @foreach ($heroSlides as $index => $slide)
                            <button type="button" @click="go({{ $index }})" aria-label="Slide {{ $index + 1 }}"
                                    class="h-2 rounded-full transition-all duration-150"
                                    :class="current === {{ $index }} ? 'w-8 bg-amber-cta' : 'w-3 bg-primary-90/40 hover:bg-primary-90'"></button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-gutter-sm pointer-events-auto">
                        <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary-20/80 border border-primary-90/30 text-on-deep-navy hover:bg-primary-30 transition-colors duration-150">
                            <x-icon name="chevron_left" class="text-title-md" />
                        </button>
                        <button type="button" @click="next()" aria-label="Slide berikutnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary-20/80 border border-primary-90/30 text-on-deep-navy hover:bg-primary-30 transition-colors duration-150">
                            <x-icon name="chevron_right" class="text-title-md" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN DIREKTUR --}}
    <section id="profil" class="py-section-sm lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-sm mx-auto lg:max-w-none">
                        <img src="{{ asset($director['image']) }}" alt="{{ $director['image_alt'] }}"
                             class="w-full aspect-[3/4] object-cover object-top" loading="lazy">
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-teal-deep">Sambutan Direktur</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                            {{ $director['home_title'] }}
                        </h2>
                    </div>

                    <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                        {{ $director['home_excerpt'] }}
                    </p>

                    <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
                        <span class="font-title text-title-md text-light-on-surface">{{ $director['name'] }}</span>
                        <span class="font-body text-body-md text-light-on-surface-variant">{{ $director['role'] }}</span>
                    </div>

                    <div class="pt-gutter-sm">
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
                            <span>Selengkapnya</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROGRAM STUDI UNGGULAN --}}
    <section id="program-studi" class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-section-title eyebrow="Pendidikan Vokasi Terapan" title="Program Studi Unggulan"
                             description="Pilihan jenjang Diploma 3 (D3) dan Sarjana Terapan (D4) dengan kurikulum tersertifikasi industri." />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($featuredPrograms as $program)
                    <a href="{{ route('study-programs.show', $program['slug']) }}"
                       class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-badge variant="navy">{{ $program['jenjang_label'] }}</x-badge>
                                <x-icon :name="$program['icon']" class="text-teal-deep text-headline-sm" />
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['home_summary'] }}</p>
                        </div>
                        <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-xs">
                            <x-badge variant="teal">{{ $program['accreditation'] }}</x-badge>
                            <x-icon name="arrow_forward" class="text-light-on-surface-variant text-title-md" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. MITRA INDUSTRI UNGGULAN --}}
    <section id="mitra-magang" class="py-section-sm lg:py-section bg-light-surface-container-lowest border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <span class="font-label text-label-md text-teal-deep">Jejaring Kemitraan Nasional</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Mitra Industri Unggulan</h2>
                </div>
                <a href="{{ route('partners.index') }}" class="btn btn-outline btn-md self-start sm:self-auto">
                    <span class="font-label text-label-lg">Lihat Semua Mitra</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-md items-stretch">
                @foreach ($partners as $partner)
                    <a href="{{ route('partners.show', $partner['slug']) }}"
                       class="h-full bg-light-surface border border-light-outline-variant rounded-md p-gutter-md flex flex-col items-center justify-center text-center gap-gutter-sm hover:border-teal-accent transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                        <span class="w-12 h-12 rounded-md {{ $partner['initials_class'] }} flex items-center justify-center shrink-0">
                            <span class="font-title text-title-md">{{ $partner['initials'] }}</span>
                        </span>
                        <span class="font-label text-label-lg text-light-on-surface leading-snug">{{ $partner['short_name'] }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">{{ $partner['sector_label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. LOWONGAN MAGANG TERBARU --}}
    <section id="lowongan-magang" class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-section-title eyebrow="Portal Karir & Magang Mahasiswa" title="Lowongan Magang Terbaru"
                             description="Program magang bersertifikat konversi 20 SKS untuk mahasiswa aktif semester 5 hingga 7." />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($latestInternships as $job)
                    <x-internship-card :job="$job" />
                @endforeach
            </div>

            <div class="flex justify-center">
                <a href="{{ route('internships.index') }}" class="btn btn-outline btn-md">
                    <span class="font-label text-label-lg">Lihat Semua Lowongan</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        </div>
    </section>

    {{-- 6. BERITA & PENGUMUMAN TERBARU --}}
    <section id="berita" class="py-section-sm lg:py-section bg-light-surface-container-lowest border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div class="flex items-end justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-teal-deep">Kabar Kampus</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="font-label text-label-lg text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded shrink-0">Semua Berita</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($latestNews as $post)
                            <x-news-card :post="$post" />
                        @endforeach
                    </div>
                </div>

                <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    <div class="flex items-end justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-teal-deep">Informasi Akademik</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="font-label text-label-lg text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded shrink-0">Arsip</a>
                    </div>

                    <div class="bg-light-surface border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                        @foreach ($latestAnnouncements as $post)
                            <a href="{{ $post['url'] }}" class="p-gutter-md flex items-start gap-gutter-md hover:bg-light-surface-container-low transition-colors duration-150 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-deep-navy">
                                <span class="px-gutter-sm py-gutter-xs rounded {{ $loop->first ? 'bg-deep-navy text-on-deep-navy' : 'bg-light-primary-container text-light-on-primary-container' }} text-center shrink-0 tabular-nums">
                                    <span class="block font-title text-title-md leading-none">{{ $post['day'] }}</span>
                                    <span class="block font-label text-label-sm mt-1">{{ $post['month'] }}</span>
                                </span>
                                <span class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-title text-title-md text-light-on-surface">{{ $post['title'] }}</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $post['excerpt'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. TESTIMONI MAHASISWA & ALUMNI --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <span class="font-label text-label-md text-teal-deep">Cerita Lulusan &amp; Mahasiswa</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Testimoni Mahasiswa &amp; Alumni</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($testimonials as $testimonial)
                    <figure class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md shadow-sm">
                        <blockquote class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            “{{ $testimonial['quote'] }}”
                        </blockquote>
                        <figcaption class="flex items-center gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                            <span class="w-11 h-11 rounded-full {{ $testimonial['initials_class'] }} flex items-center justify-center shrink-0">
                                <span class="font-label text-label-md">{{ $testimonial['initials'] }}</span>
                            </span>
                            <span class="flex flex-col min-w-0">
                                <span class="font-title text-title-md text-light-on-surface">{{ $testimonial['name'] }}</span>
                                <span class="font-label text-label-sm text-teal-deep">{{ $testimonial['role'] }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FASILITAS KAMPUS --}}
    <section id="fasilitas" class="py-section-sm lg:py-section bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <span class="font-label text-label-md text-teal-deep">Sarana Praktik Berstandar Industri</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Fasilitas Kampus</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded self-start sm:self-auto">
                    <span>Jelajahi Semua Fasilitas</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($featuredFacilities as $facility)
                    <article class="h-full flex flex-col bg-light-surface border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:border-teal-accent transition-colors duration-150">
                        <a href="{{ route('facilities.show', $facility['slug']) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] }}"
                                 class="w-full aspect-video object-cover" loading="lazy">
                        </a>
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
                            <h3 class="font-title text-title-lg text-light-on-surface">
                                <a href="{{ route('facilities.show', $facility['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $facility['name'] }}</a>
                            </h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                            <a href="{{ route('facilities.show', $facility['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded mt-gutter-xs self-start">
                                <span>Lihat Detail Fasilitas</span>
                                <x-icon name="arrow_forward" class="text-title-md" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
