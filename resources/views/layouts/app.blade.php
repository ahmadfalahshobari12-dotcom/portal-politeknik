<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Politeknik Nusantara — Pendidikan Tinggi Vokasi')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Nusantara: program studi vokasi D3 dan D4, fasilitas praktik berstandar industri, mitra industri, lowongan magang bersertifikat, berita, dan pengumuman kampus.')">
    <meta name="theme-color" content="#0F2942">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-teal-surface selection:text-on-teal-surface">
    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-gutter-md focus:py-gutter-sm focus:rounded focus:bg-deep-navy focus:text-on-deep-navy focus:font-label focus:text-label-lg">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen flex flex-col overflow-x-clip">
        <x-navbar />

        <main id="konten" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>
