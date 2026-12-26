@extends('layouts.app')

@section('title', 'Profil Institusi — Politeknik Nusantara')
@section('meta_description', 'Profil Politeknik Nusantara: sambutan direktur, sejarah singkat, visi, dan misi pendidikan tinggi vokasi.')

@section('content')
    <x-page-header
        title="Profil Politeknik Nusantara"
        description="Mengenal lebih dekat kepemimpinan, perjalanan sejarah, serta visi dan misi kami dalam memajukan pendidikan tinggi vokasi di Indonesia."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil Institusi'],
        ]" />

    {{-- 1. SAMBUTAN DIREKTUR LENGKAP --}}
    <section class="py-section-sm lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28">
                    <figure class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-sm mx-auto lg:max-w-none">
                        <img src="{{ asset($director['image']) }}" alt="{{ $director['image_alt'] }}"
                             class="w-full aspect-[3/4] object-cover object-top">
                        <figcaption class="p-gutter-md bg-light-surface border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-title text-title-md text-light-on-surface">{{ $director['name'] }}</span>
                            <span class="font-label text-label-md text-teal-deep">{{ $director['role'] }}</span>
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-teal-deep">Sambutan Direktur</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                        {{ $director['profile_title'] }}
                    </h2>

                    <div class="flex flex-col gap-gutter-md text-light-on-surface-variant max-w-prose">
                        @foreach ($director['greeting'] as $paragraph)
                            <p class="font-body {{ $loop->first ? 'text-body-lg text-light-on-surface' : 'text-body-md' }} text-pretty">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SEJARAH SINGKAT --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-section-title eyebrow="Perjalanan Institusi" title="Sejarah Singkat" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($history as $item)
                    <article class="h-full card p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="font-title text-title-lg text-teal-deep tabular-nums">{{ $item['period'] }}</span>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. VISI & MISI --}}
    <section class="py-section-sm lg:py-section bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="rounded-lg bg-deep-navy text-on-deep-navy p-gutter-xl lg:p-section-sm flex flex-col gap-gutter-md">
                <div class="inline-flex items-center gap-gutter-xs self-start px-gutter-sm py-gutter-xs rounded-full bg-teal-deep text-on-teal-deep">
                    <x-icon name="visibility" class="text-label-md" />
                    <span class="font-label text-label-md">Visi Politeknik Nusantara</span>
                </div>
                <blockquote class="font-headline text-headline-md text-on-deep-navy max-w-4xl text-balance">
                    “{{ $vision }}”
                </blockquote>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <x-section-title eyebrow="Komitmen Strategis" title="Misi Institusi" size="md" />

                <ol class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                    @foreach ($missions as $mission)
                        <li class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
                            <span class="w-9 h-9 rounded-full bg-deep-navy text-on-deep-navy flex items-center justify-center shrink-0 font-title text-title-md tabular-nums">
                                {{ $loop->iteration }}
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $mission['title'] }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $mission['description'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
@endsection
