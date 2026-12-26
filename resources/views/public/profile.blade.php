@extends('layouts.app')

@section('title', 'Profil Institusi - Politeknik Nusantara')
@section('meta_description', 'Profil Politeknik Nusantara: sambutan direktur, sejarah singkat, visi, dan misi pendidikan tinggi vokasi.')

@section('content')
    <x-page-header
        title="Profil Politeknik Nusantara"
        description="Mengenal lebih dekat kepemimpinan, perjalanan sejarah, serta visi dan misi kami dalam memajukan pendidikan tinggi vokasi di Indonesia."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil Institusi'],
        ]" />

    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @forelse ($pages as $page)
                @php
                    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $page->body)))->filter()->values();
                @endphp
                <article class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md min-w-0">
                    <header class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
                        <span class="font-label text-label-md text-teal-deep">Profil Institusi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                            {{ $page->title }}
                        </h2>
                        @if ($page->meta_description)
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                                {{ $page->meta_description }}
                            </p>
                        @endif
                    </header>

                    <div class="flex flex-col gap-gutter-md max-w-prose text-light-on-surface-variant">
                        @foreach ($paragraphs as $paragraph)
                            <p class="font-body {{ $loop->first ? 'text-body-lg text-light-on-surface' : 'text-body-md' }} text-pretty whitespace-pre-line">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </article>
            @empty
                <x-empty-state icon="info" title="Halaman Profil Belum Tersedia"
                               description="Informasi profil institusi akan segera dipublikasikan.">
                    <a href="{{ route('home') }}" class="btn btn-navy btn-md">Kembali ke Beranda</a>
                </x-empty-state>
            @endforelse

            @if ($pages->isNotEmpty())
                <div class="card p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-teal-deep">Jelajahi Portal</span>
                        <h2 class="font-title text-title-lg text-light-on-surface">Temukan program studi dan peluang magang industri</h2>
                    </div>
                    <div class="flex flex-wrap gap-gutter-sm">
                        <a href="{{ route('study-programs.index') }}" class="btn btn-outline btn-md">
                            <span class="font-label text-label-lg">Program Studi</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </a>
                        <a href="{{ route('internships.index') }}" class="btn btn-primary btn-md">
                            <x-icon name="work" class="text-title-md" />
                            <span class="font-label text-label-lg font-bold">Lowongan Magang</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
