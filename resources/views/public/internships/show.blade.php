@extends('layouts.app')

@section('title', $job->title.' - Lowongan Magang Politeknik Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($job->description, 150))

@section('content')
    <x-breadcrumb-bar
        :back-url="route('internships.index')"
        back-label="Kembali ke Daftar Lowongan"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Lowongan Magang', 'url' => route('internships.index')],
            ['label' => \Illuminate\Support\Str::limit($job->title, 48)],
        ]" />

    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- KOLOM KIRI: DESKRIPSI TUGAS & PERSYARATAN --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0 w-full">
                    <header class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            <x-status-badge :status="$job->status" />
                            <x-work-mode-badge :mode="$job->work_mode" />
                            <x-badge variant="muted">Magang Bersertifikat</x-badge>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance break-words">
                            {{ $job->title }}
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            {{ $job->description }}
                        </p>
                    </header>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Persyaratan Pelamar</h2>
                        @php
                            $requirements = collect(preg_split('/\R/', trim((string) $job->requirements)))
                                ->map(fn ($line) => ltrim(trim($line), "-*• \t"))
                                ->filter()
                                ->values();
                        @endphp
                        @if ($requirements->isNotEmpty())
                            <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                                @foreach ($requirements as $item)
                                    <li class="flex items-start gap-gutter-sm">
                                        <x-icon name="arrow_right" class="text-title-md text-deep-navy mt-0.5" />
                                        <span class="font-body text-body-md break-words">{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="font-body text-body-md text-light-on-surface-variant">Persyaratan khusus belum diinformasikan oleh mitra.</p>
                        @endif
                    </section>

                    <section class="card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Informasi Program Magang</h2>
                        <ul class="flex flex-col gap-gutter-sm text-light-on-surface-variant">
                            @foreach (['Program magang bersertifikat dengan konversi 20 SKS', 'Pembimbingan langsung oleh praktisi mitra industri', 'Penilaian kinerja dan portofolio selama masa magang', 'Sertifikat kompetensi bagi peserta yang menyelesaikan program'] as $point)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-icon name="check_circle" class="text-title-md text-teal-deep mt-0.5" />
                                    <span class="font-body text-body-md">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                {{-- KOLOM KANAN: KARTU RINGKASAN STICKY --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-24 w-full min-w-0">
                    <div class="card p-gutter-lg flex flex-col gap-gutter-lg">
                        {{-- IDENTITAS MITRA & STATUS --}}
                        <div class="flex items-start justify-between gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                @if ($job->partner->logo_url)
                                    <img src="{{ $job->partner->logo_url }}" alt="Logo {{ $job->partner->name }}" class="w-12 h-12 rounded-md object-cover border border-light-outline-variant shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                        <span class="font-title text-title-md">{{ $job->partner->initials }}</span>
                                    </div>
                                @endif
                                <div class="flex flex-col min-w-0">
                                    <a href="{{ route('partners.show', $job->partner->slug) }}" class="font-title text-title-md text-light-on-surface hover:text-teal-deep transition-colors duration-150 text-balance rounded break-words">{{ $job->partner->name }}</a>
                                    <span class="font-label text-label-sm text-light-on-surface-variant break-words">{{ $job->partner->sector }}</span>
                                </div>
                            </div>
                            <x-status-badge :status="$job->status" class="shrink-0" />
                        </div>

                        {{-- RINGKASAN DETAIL --}}
                        <dl class="flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="location_on" class="text-title-md" />
                                    <span class="font-body text-body-md">Lokasi</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right break-words">{{ $job->location ?: '-' }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="laptop_mac" class="text-title-md" />
                                    <span class="font-body text-body-md">Mode Kerja</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $job->work_mode_label }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="schedule" class="text-title-md" />
                                    <span class="font-body text-body-md">Durasi</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $job->duration ?: '-' }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                <dt class="flex items-center gap-gutter-xs text-light-on-surface-variant shrink-0">
                                    <x-icon name="event" class="text-title-md" />
                                    <span class="font-body text-body-md">Batas Pendaftaran</span>
                                </dt>
                                <dd class="font-label text-label-lg text-light-on-surface tabular-nums text-right">{{ $job->deadline?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}</dd>
                            </div>
                        </dl>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                            @if (! $job->is_open)
                                <button type="button" disabled aria-disabled="true" class="btn btn-disabled btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                </button>
                                <p class="p-gutter-sm rounded bg-amber-surface text-on-amber-surface font-label text-label-md text-center">
                                    Pendaftaran lowongan ini telah ditutup.
                                </p>
                            @elseif ($job->apply_url)
                                <a href="{{ $job->apply_url }}" target="_blank" rel="noopener noreferrer"
                                   class="btn btn-primary btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                    <x-icon name="open_in_new" class="text-title-md" />
                                    <span class="sr-only">(dibuka di situs resmi mitra)</span>
                                </a>
                                <p class="p-gutter-sm rounded bg-teal-surface text-on-teal-surface font-label text-label-md text-center break-words">
                                    Lamaran Anda diteruskan ke situs resmi mitra: {{ $job->apply_url }}
                                </p>
                            @elseif ($job->apply_email)
                                <a href="mailto:{{ $job->apply_email }}" class="btn btn-primary btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                </a>
                                <p class="p-gutter-sm rounded bg-teal-surface text-on-teal-surface font-label text-label-md text-center break-words">
                                    Kirim lamaran melalui email resmi mitra: {{ $job->apply_email }}
                                </p>
                            @else
                                <button type="button" disabled aria-disabled="true" class="btn btn-disabled btn-lg w-full">
                                    <x-icon name="send" class="text-title-md" />
                                    <span class="font-label text-label-lg font-bold">Lamar Sekarang</span>
                                </button>
                                <p class="p-gutter-sm rounded bg-teal-surface text-on-teal-surface font-label text-label-md text-center">
                                    Informasi pendaftaran dapat diperoleh melalui kontak resmi mitra.
                                </p>
                            @endif

                            <a href="{{ route('partners.show', $job->partner->slug) }}" class="btn btn-outline w-full py-gutter-sm text-label-md">
                                <span>Lihat Profil Mitra</span>
                                <x-icon name="arrow_forward" class="text-title-md" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- LOWONGAN LAIN DI MITRA YANG SAMA --}}
            @if ($otherVacancies->isNotEmpty())
                <div class="mt-gutter-xl flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-teal-deep">Peluang Lainnya</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Lowongan Aktif Lain di {{ $job->partner->name }}</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($otherVacancies as $other)
                            <article class="card p-gutter-lg flex flex-col justify-between gap-gutter-md min-w-0">
                                <div class="flex flex-col gap-gutter-sm">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-work-mode-badge :mode="$other->work_mode" />
                                        <x-badge variant="navy">{{ $other->duration ?: 'Magang' }}</x-badge>
                                    </div>
                                    <h3 class="font-title text-title-lg text-light-on-surface">
                                        <a href="{{ route('internships.show', $other->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $other->title }}</a>
                                    </h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($other->description, 150) }}</p>
                                </div>
                                <a href="{{ route('internships.show', $other->slug) }}" class="btn btn-outline btn-sm self-start">
                                    <span>Lihat Detail</span>
                                    <x-icon name="arrow_forward" class="text-title-md" />
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
