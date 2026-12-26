@extends('layouts.app')

@section('title', 'Berita Kampus — Politeknik Nusantara')
@section('meta_description', 'Berita terkini seputar prestasi mahasiswa, kerja sama industri, kegiatan akademik, dan fasilitas Politeknik Nusantara.')

@section('content')
    <x-page-header
        :title="'Berita & Pengumuman Kampus'"
        description="Informasi terkini seputar prestasi mahasiswa, kerja sama industri, jadwal akademik, serta pengumuman resmi Politeknik Nusantara."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]" />

    {{-- TAB & PENCARIAN --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
                <nav aria-label="Kategori publikasi" class="flex flex-wrap items-center gap-gutter-xs">
                    <a href="{{ route('news.index') }}" aria-current="page"
                       class="px-gutter-md py-gutter-xs rounded-full bg-deep-navy text-on-deep-navy font-label text-label-md transition-colors duration-150">Berita</a>
                    <a href="{{ route('announcements.index') }}"
                       class="px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-teal-accent font-label text-label-md transition-colors duration-150">Pengumuman</a>
                </nav>

                <form method="GET" action="{{ route('news.index') }}" role="search" class="w-full lg:max-w-md">
                    <label for="news-search" class="sr-only">Cari berita</label>
                    <div class="flex items-center gap-gutter-sm">
                        <div class="relative flex-1 min-w-0">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                            <input id="news-search" type="search" name="q" value="{{ $q }}" maxlength="100"
                                   placeholder="Cari berita..."
                                   class="field pl-10 pr-gutter-md">
                        </div>
                        <button type="submit" class="btn btn-navy btn-md shrink-0">Cari</button>
                        @if ($q !== '')
                            <a href="{{ route('news.index') }}" class="btn btn-outline btn-md shrink-0" aria-label="Reset pencarian">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <p class="font-label text-label-md text-light-on-surface-variant tabular-nums" role="status">
                @if ($q !== '')
                    {{ $resultCount }} berita ditemukan untuk “{{ $q }}” dari {{ $totalAll }} berita
                @else
                    {{ $totalAll }} berita tersedia
                @endif
            </p>
        </div>
    </section>

    {{-- DAFTAR BERITA --}}
    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @if ($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($news as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <x-pagination :paginator="$news" />
            @else
                <x-empty-state icon="search_off" title="Berita Tidak Ditemukan"
                               description="Coba gunakan kata kunci lain atau tampilkan seluruh berita kampus.">
                    <a href="{{ route('news.index') }}" class="btn btn-navy btn-md">Reset Pencarian</a>
                </x-empty-state>
            @endif
        </div>
    </section>
@endsection
