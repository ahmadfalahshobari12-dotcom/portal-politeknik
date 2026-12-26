@extends('layouts.app')

@section('title', $program->name.' - Politeknik Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($program->description, 150))

@section('content')
    <x-breadcrumb-bar
        :back-url="route('study-programs.index')"
        back-label="Kembali ke Daftar Program Studi"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi', 'url' => route('study-programs.index')],
            ['label' => \Illuminate\Support\Str::limit($program->name, 48)],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- KONTEN UTAMA --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                    <header class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            <x-badge variant="navy">{{ $program->degree_label }}</x-badge>
                            <x-badge variant="teal">{{ $program->accreditation ?: 'Terakreditasi' }}</x-badge>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance break-words">
                            {{ $program->name }}
                        </h1>

                        @if ($program->image_url)
                            <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full aspect-video object-cover rounded-md border border-light-outline-variant" loading="lazy">
                        @endif

                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">
                            {{ $program->description }}
                        </p>
                    </header>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Cara Belajar di {{ $program->name }}</h2>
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
                <aside class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg w-full min-w-0">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Informasi Akademik</h2>

                        <dl class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                            <div class="pt-gutter-xs flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Jenjang</dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $program->degree }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Gelar Lulusan</dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $program->degree_label }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Masa Studi</dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $program->duration ?: '-' }}</dd>
                            </div>
                            <div class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Akreditasi</dt>
                                <dd class="font-label text-label-lg text-teal-deep text-right">{{ $program->accreditation ?: '-' }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('internships.index') }}" class="btn btn-primary w-full px-gutter-lg py-gutter-sm text-label-lg">
                            <span>Lihat Lowongan Magang Terkait</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                        <a href="{{ route('study-programs.index') }}" class="btn btn-outline w-full px-gutter-lg py-gutter-sm text-label-lg">
                            <span>Program Studi Lainnya</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                    </div>
                </aside>
            </div>

            {{-- FASILITAS PENDUKUNG --}}
            @if ($facilities->isNotEmpty())
                <section class="flex flex-col gap-gutter-lg">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-teal-deep">Sarana Praktik</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Fasilitas Pendukung Pembelajaran</h2>
                        </div>
                        <a href="{{ route('facilities.index') }}" class="btn btn-outline btn-md self-start sm:self-auto">
                            <span class="font-label text-label-lg">Semua Fasilitas</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                        @foreach ($facilities as $facility)
                            <a href="{{ route('facilities.show', $facility->slug) }}" class="h-full card overflow-hidden flex flex-col hover:border-teal-accent transition-colors duration-150">
                                @if ($facility->image_url)
                                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full aspect-video object-cover" loading="lazy">
                                @else
                                    <span class="w-full aspect-video bg-teal-surface text-teal-deep flex items-center justify-center">
                                        <x-icon name="apartment" class="text-[40px]" />
                                    </span>
                                @endif
                                <span class="p-gutter-lg flex flex-col gap-gutter-xs">
                                    <span class="font-title text-title-md text-light-on-surface">{{ $facility->name }}</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 110) }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
@endsection
