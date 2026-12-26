@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Politeknik Nusantara')
@section('meta_description', 'Fasilitas praktik Politeknik Nusantara: laboratorium otomasi & robotika, pusat komputasi & keamanan siber, serta perpustakaan dan ruang kolaborasi.')

@section('content')
    <x-page-header
        title="Fasilitas Kampus"
        description="Sarana praktik dan penunjang akademik berstandar industri yang mendukung pembelajaran berbasis proyek di Politeknik Nusantara."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas'],
        ]" />

    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:border-teal-accent transition-colors duration-150">
                        <a href="{{ route('facilities.show', $facility['slug']) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] }}"
                                 class="w-full aspect-video object-cover" loading="lazy">
                        </a>

                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                            <div class="flex items-center justify-between gap-gutter-xs">
                                <x-badge :variant="$facility['badge']">{{ $facility['category'] }}</x-badge>
                            </div>

                            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                                <a href="{{ route('facilities.show', $facility['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $facility['name'] }}</a>
                            </h2>

                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['summary'] }}</p>

                            <ul class="flex flex-col gap-gutter-xs pt-gutter-xs text-light-on-surface-variant">
                                @foreach ($facility['specs'] as $spec)
                                    <li class="flex items-center gap-gutter-xs">
                                        <x-icon :name="$spec['icon']" class="text-title-md text-teal-deep" />
                                        <span class="font-label text-label-md">{{ $spec['label'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="px-gutter-lg pb-gutter-lg pt-gutter-xs">
                            <a href="{{ route('facilities.show', $facility['slug']) }}" class="btn btn-navy w-full py-gutter-sm text-label-md">
                                <span>Lihat Detail Fasilitas</span>
                                <x-icon name="arrow_forward" class="text-title-md" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="card p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-teal-deep">Pendidikan Vokasi Terapan</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Temukan program studi yang menggunakan fasilitas ini</h2>
                </div>
                <a href="{{ route('study-programs.index') }}" class="btn btn-outline btn-md self-start sm:self-auto shrink-0">
                    <span class="font-label text-label-lg">Lihat Program Studi</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        </div>
    </section>
@endsection
