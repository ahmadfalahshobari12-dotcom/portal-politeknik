@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
    @php
        $modeLabels = [
            \App\Models\Internship::WORK_MODE_ONSITE => 'On-site',
            \App\Models\Internship::WORK_MODE_HYBRID => 'Hybrid',
            \App\Models\Internship::WORK_MODE_REMOTE => 'Remote',
        ];
    @endphp

    <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Lowongan Aktif</span>
                <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['internships'] }}</span>
            </div>
            <span class="w-11 h-11 rounded bg-teal-surface text-teal-deep flex items-center justify-center shrink-0">
                <x-icon name="work" class="text-headline-sm" />
            </span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Mitra Industri</span>
                <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['partners'] }}</span>
            </div>
            <span class="w-11 h-11 rounded bg-light-primary-container text-deep-navy flex items-center justify-center shrink-0">
                <x-icon name="handshake" class="text-headline-sm" />
            </span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita &amp; Pengumuman</span>
                <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['posts'] }}</span>
            </div>
            <span class="w-11 h-11 rounded bg-teal-surface text-teal-deep flex items-center justify-center shrink-0">
                <x-icon name="newspaper" class="text-headline-sm" />
            </span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">Program Studi</span>
                <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['studyPrograms'] }}</span>
            </div>
            <span class="w-11 h-11 rounded bg-light-primary-container text-deep-navy flex items-center justify-center shrink-0">
                <x-icon name="school" class="text-headline-sm" />
            </span>
        </article>
    </section>

    <section aria-label="Lowongan Magang Terbaru" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-lg text-light-on-surface">Lowongan Magang Terbaru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Ringkasan lowongan magang yang terdaftar dari mitra industri kampus.
                </p>
            </div>
            <a href="{{ route('admin.internships.index') }}" class="btn btn-outline btn-md shrink-0">
                <x-icon name="arrow_forward" class="text-title-md" />
                <span>Kelola Lowongan</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Posisi Magang</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Mitra Industri</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Mode &amp; Lokasi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Batas Daftar</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($recentInternships as $internship)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $internship->title }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">
                                {{ $internship->partner?->name ?? '-' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">
                                {{ $modeLabels[$internship->work_mode] ?? $internship->work_mode }}
                                @if ($internship->location)
                                    • {{ $internship->location }}
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $internship->deadline?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($internship->status === \App\Models\Internship::STATUS_OPEN)
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-teal-surface text-on-teal-surface font-label text-label-sm">Dibuka</span>
                                @else
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm">Ditutup</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada lowongan magang yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
