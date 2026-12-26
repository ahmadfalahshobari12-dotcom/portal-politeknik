@extends('layouts.app')

@section('title', $facility['name'].' — Fasilitas Politeknik Nusantara')
@section('meta_description', $facility['summary'])

@section('content')
    <x-breadcrumb-bar
        :back-url="route('facilities.index')"
        back-label="Kembali ke Daftar Fasilitas"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas', 'url' => route('facilities.index')],
            ['label' => $facility['name']],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <article class="card overflow-hidden">
                        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] }}"
                             class="w-full aspect-video object-cover">

                        <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                <x-badge :variant="$facility['badge']">{{ $facility['category'] }}</x-badge>
                                <x-badge variant="muted">Fasilitas Kampus</x-badge>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                                {{ $facility['detail_title'] ?? $facility['name'] }}
                            </h1>

                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                                {{ $facility['description'] }}
                            </p>
                        </div>
                    </article>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Spesifikasi &amp; Jam Operasional</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                            @foreach ($facility['specs'] as $spec)
                                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                                    <span class="w-10 h-10 rounded bg-teal-surface text-teal-deep flex items-center justify-center shrink-0">
                                        <x-icon :name="$spec['icon']" class="text-title-lg" />
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface tabular-nums">{{ $spec['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <aside class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg w-full">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Manfaatkan Fasilitas Ini</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Fasilitas ini digunakan dalam praktikum program studi vokasi Politeknik Nusantara. Lihat program studi terkait dan peluang magang industri bagi mahasiswa.
                        </p>
                        <a href="{{ route('study-programs.index') }}" class="btn btn-navy w-full py-gutter-sm text-label-lg">
                            <span>Lihat Program Studi</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                        <a href="{{ route('internships.index') }}" class="btn btn-outline w-full py-gutter-sm text-label-lg">
                            <span>Lowongan Magang</span>
                            <x-icon name="work" class="text-title-md" />
                        </a>
                    </div>

                    @if (count($others) > 0)
                        <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                            <h2 class="font-title text-title-lg text-light-on-surface">Fasilitas Lainnya</h2>
                            <div class="flex flex-col gap-gutter-sm">
                                @foreach ($others as $item)
                                    <a href="{{ route('facilities.show', $item['slug']) }}"
                                       class="p-gutter-sm rounded border border-light-outline-variant bg-light-surface hover:border-teal-accent transition-colors duration-150 flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                                        <img src="{{ asset($item['image']) }}" alt="" class="w-16 h-16 rounded object-cover shrink-0" loading="lazy">
                                        <span class="flex flex-col gap-gutter-xs min-w-0">
                                            <span class="font-label text-label-sm text-teal-deep">{{ $item['category'] }}</span>
                                            <span class="font-title text-title-md text-light-on-surface leading-snug">{{ $item['name'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
