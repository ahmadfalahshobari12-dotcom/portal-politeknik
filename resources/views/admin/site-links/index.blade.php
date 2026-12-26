@extends('layouts.admin')

@section('title', 'Tautan Situs')
@section('page-title', 'Tautan Situs')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Tautan Situs',
            'description' => 'Kelola tautan sistem informasi, kontak kampus, dan media sosial di footer.',
            'searchAction' => route('admin.site-links.index'),
            'q' => $q,
            'placeholder' => 'Cari label atau URL...',
            'createUrl' => route('admin.site-links.create'),
            'createLabel' => 'Tambah Tautan',
        ])

        @php
            $categoryLabels = [
                \App\Models\SiteLink::CATEGORY_SISTEM_INFORMASI => 'Sistem Informasi',
                \App\Models\SiteLink::CATEGORY_KONTAK => 'Kontak Kampus',
                \App\Models\SiteLink::CATEGORY_SOSIAL => 'Media Sosial',
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Label</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">URL</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Kategori</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Urutan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($links as $link)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface whitespace-nowrap">{{ $link->label }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant break-all min-w-48">{{ $link->url ?: '-' }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap"><x-badge variant="navy">{{ $categoryLabels[$link->category] ?? $link->category }}</x-badge></td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $link->sort_order }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($link->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.site-links.edit', $link->id),
                                    'destroyUrl' => route('admin.site-links.destroy', $link->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada tautan yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($links->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $links->links() }}</div>
        @endif
    </section>
@endsection
