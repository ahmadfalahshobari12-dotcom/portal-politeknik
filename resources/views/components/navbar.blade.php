@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => 'home'],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => 'profile'],
        ['label' => 'Program Studi', 'url' => route('study-programs.index'), 'active' => 'study-programs.*'],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => 'facilities.*'],
        ['label' => 'Mitra', 'url' => route('partners.index'), 'active' => 'partners.*'],
        ['label' => 'Magang', 'url' => route('internships.index'), 'active' => 'internships.*'],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => 'news.*'],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => 'announcements.*'],
    ];
@endphp

<div x-data="mobileDrawer" @keydown.escape.window="hide()">
    <header class="sticky top-0 z-40 bg-light-surface-container-lowest/95 backdrop-blur border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy" aria-label="Politeknik Nusantara — Beranda">
                <span class="w-10 h-10 rounded bg-deep-navy text-on-deep-navy flex items-center justify-center shrink-0">
                    <x-icon name="school" class="text-title-lg" />
                </span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-surface leading-none">Politeknik Nusantara</span>
                    <span class="font-label text-label-sm text-teal-deep mt-1">Pendidikan Tinggi Vokasi</span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-gutter-md 2xl:gap-gutter-lg">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ $item['url'] }}"
                       @if ($isActive) aria-current="page" @endif
                       class="font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ $isActive ? 'text-teal-deep' : 'text-light-on-surface-variant hover:text-deep-navy' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-gutter-sm shrink-0">
                <a href="{{ route('internships.index') }}" class="btn btn-primary btn-md hidden xl:inline-flex whitespace-nowrap">Lowongan Magang</a>

                <button type="button" @click="show()" :aria-expanded="open.toString()" aria-controls="mobile-drawer" aria-label="Buka menu navigasi"
                        class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-150">
                    <x-icon name="menu" class="text-title-lg" />
                </button>
            </div>
        </div>
    </header>

    <div x-show="open" x-cloak x-transition.opacity.duration.200ms @click="hide()"
         class="fixed inset-0 z-50 bg-deep-navy/60 xl:hidden" aria-hidden="true"></div>

    <aside id="mobile-drawer" x-show="open" x-cloak aria-label="Menu Navigasi Mobile"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="translate-x-full"
           class="fixed top-0 right-0 z-50 w-72 max-w-[85vw] h-dvh bg-light-surface-container-lowest border-l border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-lg overflow-y-auto xl:hidden">
        <div class="flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-md">
                <span class="font-title text-title-md text-light-on-surface">Menu Kampus</span>
                <button type="button" @click="hide()" aria-label="Tutup menu navigasi"
                        class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-150">
                    <x-icon name="close" class="text-title-lg" />
                </button>
            </div>

            <nav class="flex flex-col gap-gutter-sm" aria-label="Navigasi Mobile">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ $item['url'] }}" @click="hide()" @if ($isActive) aria-current="page" @endif
                       class="px-gutter-sm py-gutter-sm rounded font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-teal-surface text-on-teal-surface' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <a href="{{ route('internships.index') }}" @click="hide()" class="btn btn-primary btn-lg w-full">Lowongan Magang</a>
    </aside>
</div>
