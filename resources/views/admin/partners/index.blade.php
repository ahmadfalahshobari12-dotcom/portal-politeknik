@extends('layouts.admin')

@section('title', 'Mitra Industri')
@section('page-title', 'Mitra Industri')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Mitra Industri',
            'description' => 'Kelola data mitra industri, sektor, dan jenis kerja sama.',
            'searchAction' => route('admin.partners.index'),
            'q' => $q,
            'placeholder' => 'Cari mitra atau sektor...',
            'createUrl' => route('admin.partners.create'),
            'createLabel' => 'Tambah Mitra',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Mitra</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Sektor</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Jenis Kerja Sama</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Lowongan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($partners as $partner)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $partner->name }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $partner->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $partner->sector }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $partner->cooperation_type }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $partner->internships_count }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($partner->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.partners.edit', $partner->id),
                                    'destroyUrl' => route('admin.partners.destroy', $partner->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada mitra industri yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($partners->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $partners->links() }}</div>
        @endif
    </section>
@endsection
