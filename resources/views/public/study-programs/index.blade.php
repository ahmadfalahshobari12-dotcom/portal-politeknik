@extends('layouts.app')

@section('title', 'Program Studi - Politeknik Nusantara')
@section('meta_description', 'Program studi vokasi jenjang Diploma 3 (D3) dan Sarjana Terapan (D4) Politeknik Nusantara dengan kurikulum tersertifikasi industri.')

@section('content')
    <x-page-header
        title="Program Studi Politeknik Nusantara"
        description="Pilihan program pendidikan vokasi jenjang Diploma 3 (D3) dan Sarjana Terapan (D4) yang didukung fasilitas praktik berstandar industri."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi'],
        ]" />

    {{-- FILTER JENJANG --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter jenjang program studi">
                <a href="{{ route('study-programs.index') }}"
                   @if ($jenjang === '') aria-current="true" @endif
                   class="px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-150 {{ $jenjang === '' ? 'bg-deep-navy text-on-deep-navy' : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-teal-accent' }}">
                    Semua
                </a>
                @foreach ($jenjangOptions as $key => $label)
                    <a href="{{ route('study-programs.index', ['jenjang' => $key]) }}"
                       @if ($jenjang === $key) aria-current="true" @endif
                       class="px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-150 {{ $jenjang === $key ? 'bg-deep-navy text-on-deep-navy' : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-teal-accent' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <p class="font-label text-label-md text-light-on-surface-variant tabular-nums">
                {{ $programs->count() }} dari {{ $totalAll }} Program Studi Ditampilkan
            </p>
        </div>
    </section>

    {{-- DAFTAR PROGRAM STUDI --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @if ($programs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($programs as $program)
                        <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150 min-w-0">
                            <div class="flex flex-col gap-gutter-md">
                                <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                    <x-badge variant="navy">{{ $program->degree_label }}</x-badge>
                                    <x-badge variant="teal">{{ $program->accreditation ?: 'Terakreditasi' }}</x-badge>
                                </div>
                                @if ($program->image_url)
                                    <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full aspect-video object-cover rounded border border-light-outline-variant" loading="lazy">
                                @endif
                                <div class="flex items-start gap-gutter-sm">
                                    <x-icon :name="$program->degree === 'D4' ? 'engineering' : 'computer'" class="text-teal-deep text-headline-sm mt-0.5" />
                                    <h2 class="font-title text-title-lg text-light-on-surface text-balance break-words">
                                        <a href="{{ route('study-programs.show', $program->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $program->name }}</a>
                                    </h2>
                                </div>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                            </div>

                            <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $program->duration ?: 'Masa studi fleksibel' }}</span>
                                <a href="{{ route('study-programs.show', $program->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
                                    <span>Lihat Detail</span>
                                    <x-icon name="arrow_forward" class="text-title-md" />
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="school" title="Program studi tidak ditemukan"
                               description="Belum ada program studi untuk jenjang yang Anda pilih.">
                    <a href="{{ route('study-programs.index') }}" class="btn btn-navy btn-md">Tampilkan Semua Program Studi</a>
                </x-empty-state>
            @endif

            <div class="card p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-teal-deep">Sarana Praktik</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Lihat fasilitas laboratorium pendukung perkuliahan</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="btn btn-outline btn-md self-start sm:self-auto shrink-0">
                    <span class="font-label text-label-lg">Jelajahi Fasilitas</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        </div>
    </section>
@endsection
