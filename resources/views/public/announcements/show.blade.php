@extends('layouts.app')

@section('title', $post->title.' - Pengumuman Politeknik Nusantara')
@section('meta_description', $post->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($post->body)), 150))

@section('content')
    <x-breadcrumb-bar
        :back-url="route('announcements.index')"
        back-label="Kembali ke Daftar Pengumuman"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => \Illuminate\Support\Str::limit($post->title, 48)],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- PENGUMUMAN UTAMA --}}
                <article class="lg:col-span-8 card overflow-hidden min-w-0">
                    @if ($post->image_url)
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
                             class="w-full aspect-video object-cover">
                    @endif

                    <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                        <header class="flex flex-col gap-gutter-sm border-b border-light-outline-variant pb-gutter-lg">
                            <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-gutter-xs">
                                <x-badge variant="amber">{{ $post->type_label }}</x-badge>
                                <time datetime="{{ ($post->published_at ?? $post->created_at)?->toDateString() }}" class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $post->date_long }}</time>
                                <span class="font-label text-label-md text-light-on-surface-variant">&middot; {{ $post->user?->name ?? 'Redaksi Kampus' }}</span>
                            </div>

                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance break-words">
                                {{ $post->title }}
                            </h1>

                            @if ($post->excerpt)
                                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $post->excerpt }}</p>
                            @endif
                        </header>

                        @php
                            $paragraphs = collect(preg_split('/\R{2,}/', trim($post->body)))->filter()->values();
                        @endphp
                        <div class="flex flex-col gap-gutter-md text-light-on-surface-variant max-w-prose">
                            @foreach ($paragraphs as $paragraph)
                                <p class="font-body {{ $loop->first ? 'text-body-lg text-light-on-surface' : 'text-body-md' }} text-pretty whitespace-pre-line">
                                    {{ $paragraph }}
                                </p>
                            @endforeach
                        </div>

                        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                            <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
                                <x-icon name="arrow_back" class="text-title-md" />
                                <span>Semua Pengumuman</span>
                            </a>
                            <span class="font-label text-label-sm text-light-on-surface-variant">{{ $post->user?->name ?? 'Redaksi Kampus' }}</span>
                        </footer>
                    </div>
                </article>

                {{-- SIDEBAR PUBLIKASI LAINNYA --}}
                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg w-full min-w-0">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Berita &amp; Pengumuman Lainnya</h2>
                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @forelse ($related as $item)
                                <a href="{{ $item->url }}" class="py-gutter-sm flex flex-col gap-gutter-xs group rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                                    <span class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-teal-deep tabular-nums">
                                        <time datetime="{{ ($item->published_at ?? $item->created_at)?->toDateString() }}">{{ $item->date_short }}</time>
                                        <span aria-hidden="true">&middot;</span>
                                        <span>{{ $item->type_label }}</span>
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface group-hover:text-teal-deep transition-colors duration-150 break-words">{{ $item->title }}</span>
                                </a>
                            @empty
                                <p class="font-body text-body-md text-light-on-surface-variant py-gutter-sm">Belum ada publikasi lainnya.</p>
                            @endforelse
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
