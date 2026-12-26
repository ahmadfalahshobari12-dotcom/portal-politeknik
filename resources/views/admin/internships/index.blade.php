@extends('layouts.admin')

@section('title', 'Lowongan Magang')
@section('page-title', 'Lowongan Magang')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Lowongan Magang',
            'description' => 'Kelola lowongan magang dari mitra industri beserta status dan mode kerjanya.',
            'searchAction' => route('admin.internships.index'),
            'q' => $q,
            'placeholder' => 'Cari posisi atau mitra...',
            'createUrl' => route('admin.internships.create'),
            'createLabel' => 'Tambah Lowongan',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Posisi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Mitra</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Mode &amp; Lokasi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Batas Daftar</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Publikasi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($internships as $internship)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $internship->title }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $internship->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $internship->partner?->name ?? '-' }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">
                                {{ $internship->work_mode_label }}@if ($internship->location) &middot; {{ $internship->location }}@endif
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $internship->deadline?->format('d M Y') ?? '-' }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($internship->is_open)
                                    <x-status-badge :status="$internship->status" />
                                @else
                                    <x-status-badge :status="$internship->status" />
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($internship->is_published)
                                    <x-badge variant="teal">Terpublikasi</x-badge>
                                @else
                                    <x-badge variant="muted">Draf</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.internships.edit', $internship->id),
                                    'destroyUrl' => route('admin.internships.destroy', $internship->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada lowongan magang yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($internships->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $internships->links() }}</div>
        @endif
    </section>
@endsection
