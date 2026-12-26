@extends('layouts.app')

@section('title', $post['title'].' — Pengumuman Politeknik Nusantara')
@section('meta_description', $post['excerpt'])

@section('content')
    <x-breadcrumb-bar
        :back-url="route('announcements.index')"
        back-label="Kembali ke Daftar Pengumuman"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => 'Detail Pengumuman'],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- PENGUMUMAN UTAMA --}}
                <article class="lg:col-span-8 card overflow-hidden">
                    @if ($post['image'])
                        <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}"
                             class="w-full aspect-video object-cover">
                    @endif

                    <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                        <header class="flex flex-col gap-gutter-sm border-b border-light-outline-variant pb-gutter-lg">
                            <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-gutter-xs">
                                <x-badge variant="amber">{{ $post['category'] }}</x-badge>
                                <time datetime="{{ $post['date'] }}" class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $post['date_long'] }}</time>
                                <span class="font-label text-label-md text-light-on-surface-variant">· {{ $post['author'] }}</span>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                                {{ $post['title'] }}
                            </h1>
                        </header>

                        <div class="flex flex-col gap-gutter-md text-light-on-surface-variant max-w-prose">
                            @foreach ($post['body'] as $paragraph)
                                <p class="font-body {{ $loop->first ? 'text-body-lg text-light-on-surface' : 'text-body-md' }} text-pretty">
                                    {{ $paragraph }}
                                </p>
                            @endforeach
                        </div>

                        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                            <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
                                <x-icon name="arrow_back" class="text-title-md" />
                                <span>Semua Pengumuman</span>
                            </a>
                            <span class="font-label text-label-sm text-light-on-surface-variant">{{ $post['author'] }}</span>
                        </footer>
                    </div>
                </article>

                {{-- SIDEBAR PUBLIKASI LAINNYA --}}
                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg w-full">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Berita &amp; Pengumuman Lainnya</h2>
                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @foreach ($related as $item)
                                <a href="{{ $item['url'] }}" class="py-gutter-sm flex flex-col gap-gutter-xs group rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                                    <span class="flex items-center gap-gutter-xs font-label text-label-sm text-teal-deep tabular-nums">
                                        <time datetime="{{ $item['date'] }}">{{ $item['date_short'] }}</time>
                                        <span aria-hidden="true">·</span>
                                        <span>{{ $item['type_label'] }}</span>
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface group-hover:text-teal-deep transition-colors duration-150">{{ $item['title'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="card p-gutter-lg flex flex-col gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-light-on-surface">Tautan Penting</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Lihat berita kegiatan kampus terbaru atau temukan posisi magang yang sedang dibuka.</p>
                        <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
                            <a href="{{ route('news.index') }}" class="btn btn-outline w-full py-gutter-sm text-label-md">
                                <span>Berita Kampus</span>
                                <x-icon name="newspaper" class="text-title-md" />
                            </a>
                            <a href="{{ route('internships.index') }}" class="btn btn-navy w-full py-gutter-sm text-label-md">
                                <span>Lowongan Magang</span>
                                <x-icon name="work" class="text-title-md" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
