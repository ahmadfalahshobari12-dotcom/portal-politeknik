<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — Politeknik Nusantara</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    @php
        $user = auth()->user();
        $initials = collect(preg_split('/\s+/', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $allNavItems = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'roles' => ['admin', 'editor']],
            ['label' => 'Hero Slider', 'icon' => 'view_carousel', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*', 'roles' => ['admin']],
            ['label' => 'Halaman / Visi-Misi', 'icon' => 'account_balance', 'route' => 'admin.pages.index', 'active' => 'admin.pages.*', 'roles' => ['admin']],
            ['label' => 'Berita & Pengumuman', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'roles' => ['admin']],
            ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'roles' => ['admin']],
            ['label' => 'Testimoni', 'icon' => 'format_quote', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'roles' => ['admin']],
            ['label' => 'Tautan', 'icon' => 'link', 'route' => 'admin.site-links.index', 'active' => 'admin.site-links.*', 'roles' => ['admin']],
            ['label' => 'Mitra Industri', 'icon' => 'handshake', 'route' => 'admin.partners.index', 'active' => 'admin.partners.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Lowongan Magang', 'icon' => 'work', 'route' => 'admin.internships.index', 'active' => 'admin.internships.*', 'roles' => ['admin', 'editor']],
            ['label' => 'Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'roles' => ['admin']],
        ];

        $navItems = array_filter($allNavItems, fn ($item) => in_array($user->role, $item['roles'], true));
    @endphp

    <div class="min-h-screen flex overflow-x-clip">
        {{-- Backdrop drawer mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-deep-navy/50 lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" aria-label="Navigasi Panel Admin"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-deep-navy text-on-deep-navy flex flex-col shrink-0 transition-transform duration-200 ease-out -translate-x-full lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-16 px-gutter-md border-b border-primary-20 flex items-center justify-between shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-accent">
                    <span class="w-9 h-9 rounded bg-teal-accent text-on-teal-accent flex items-center justify-center shrink-0">
                        <x-icon name="school" class="text-title-lg" />
                    </span>
                    <span class="flex flex-col">
                        <span class="font-title text-title-md text-on-deep-navy leading-tight">Politeknik Nusantara</span>
                        <span class="font-label text-label-sm text-primary-90">Panel Admin</span>
                    </span>
                </a>
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu sidebar"
                        class="lg:hidden w-8 h-8 rounded flex items-center justify-center text-primary-90 hover:bg-primary-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-accent">
                    <x-icon name="close" class="text-title-lg" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto py-gutter-md px-gutter-sm flex flex-col gap-gutter-xs" aria-label="Menu Panel Admin">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif
                       class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-teal-deep text-on-teal-deep' : 'text-primary-90 hover:bg-primary-20 hover:text-on-deep-navy' }}">
                        <x-icon :name="$item['icon']" class="text-title-md shrink-0" />
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-gutter-sm border-t border-primary-20 flex flex-col gap-gutter-xs">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-primary-90 hover:bg-primary-20 hover:text-on-deep-navy font-label text-label-md transition-colors duration-150">
                    <x-icon name="open_in_new" class="text-title-md shrink-0" />
                    <span>Lihat Portal Publik</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded text-primary-90 hover:bg-primary-20 hover:text-on-deep-navy font-label text-label-md transition-colors duration-150">
                        <x-icon name="logout" class="text-title-md shrink-0" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl flex items-center justify-between gap-gutter-md sticky top-0 z-30">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu sidebar"
                            class="lg:hidden w-9 h-9 rounded border border-light-outline-variant flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low shrink-0">
                        <x-icon name="menu" class="text-title-lg" />
                    </button>
                    <h1 class="font-title text-title-lg text-light-on-surface truncate">@yield('page-title', 'Dashboard Admin')</h1>
                </div>

                <div class="flex items-center gap-gutter-sm shrink-0">
                    <div class="hidden sm:flex flex-col items-end min-w-0">
                        <span class="font-label text-label-lg text-light-on-surface truncate max-w-48">{{ $user->name }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant truncate max-w-48">{{ $user->email }}</span>
                    </div>
                    <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-teal-surface text-on-teal-surface font-label text-label-sm" title="Peran pengguna">
                        <span class="w-2 h-2 rounded-full bg-teal-accent" aria-hidden="true"></span>
                        {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                    </span>
                    <span class="w-9 h-9 rounded-full bg-deep-navy text-on-deep-navy flex items-center justify-center font-label text-label-md shrink-0" aria-hidden="true">
                        {{ $initials }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div class="rounded bg-teal-surface text-on-teal-surface px-gutter-md py-gutter-sm flex items-center gap-gutter-sm" role="status">
                        <x-icon name="check_circle" class="text-title-md shrink-0" />
                        <span class="font-body text-body-md">{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded bg-amber-surface text-on-amber-surface px-gutter-md py-gutter-sm flex items-center gap-gutter-sm" role="alert">
                        <x-icon name="error" class="text-title-md shrink-0" />
                        <span class="font-body text-body-md">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
