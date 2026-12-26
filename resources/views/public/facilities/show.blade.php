@extends('layouts.app')

@section('title', $facility->name.' - Fasilitas Politeknik Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($facility->description, 150))

@section('content')
    <x-breadcrumb-bar
        :back-url="route('facilities.index')"
        back-label="Kembali ke Daftar Fasilitas"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas', 'url' => route('facilities.index')],
            ['label' => \Illuminate\Support\Str::limit($facility->name, 48)],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                    <article class="card overflow-hidden">
                        @if ($facility->image_url)
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}"
                                 class="w-full aspect-video object-cover">
                        @else
                            <div class="w-full aspect-video bg-teal-surface text-teal-deep flex items-center justify-center">
                                <x-icon name="apartment" class="text-[56px]" />
                            </div>
                        @endif

                        <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                <x-badge variant="teal">Fasilitas Kampus</x-badge>
                                <x-badge variant="muted">Sarana Praktik</x-badge>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance break-words">
                                {{ $facility->name }}
                            </h1>

                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">
                                {{ $facility->description }}
                            </p>
                        </div>
                    </article>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Pemanfaatan Fasilitas</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            Fasilitas ini digunakan untuk menunjang praktikum, proyek industri, dan kegiatan akademik mahasiswa Politeknik Nusantara. Mahasiswa dapat memanfaatkannya untuk memperkuat kompetensi praktik sebelum mengikuti magang bersertifikat.
                        </p>
                        <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                            @foreach (['Praktikum terjadwal sesuai program studi', 'Proyek kolaborasi bersama mitra industri', 'Kegiatan sertifikasi kompetensi dan pelatihan', 'Layanan pendukung kegiatan akademik mahasiswa'] as $point)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-icon name="check_circle" class="text-title-md text-teal-deep mt-0.5" />
                                    <span class="font-body text-body-md">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                <aside class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg w-full min-w-0">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Manfaatkan Fasilitas Ini</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Lihat program studi terkait dan peluang magang industri bagi mahasiswa.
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

                    @if ($others->isNotEmpty())
                        <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                            <h2 class="font-title text-title-lg text-light-on-surface">Fasilitas Lainnya</h2>
                            <div class="flex flex-col gap-gutter-sm">
                                @foreach ($others as $item)
                                    <a href="{{ route('facilities.show', $item->slug) }}"
                                       class="p-gutter-sm rounded border border-light-outline-variant bg-light-surface hover:border-teal-accent transition-colors duration-150 flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="" class="w-16 h-16 rounded object-cover shrink-0" loading="lazy">
                                        @else
                                            <span class="w-16 h-16 rounded bg-teal-surface text-teal-deep flex items-center justify-center shrink-0">
                                                <x-icon name="apartment" class="text-title-lg" />
                                            </span>
                                        @endif
                                        <span class="flex flex-col gap-gutter-xs min-w-0">
                                            <span class="font-label text-label-sm text-teal-deep">Fasilitas Kampus</span>
                                            <span class="font-title text-title-md text-light-on-surface leading-snug break-words">{{ $item->name }}</span>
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
