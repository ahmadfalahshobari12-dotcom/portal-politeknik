@extends('layouts.admin')

@section('title', 'Program Studi')
@section('page-title', 'Program Studi')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Program Studi',
            'description' => 'Kelola daftar program studi D3 dan D4 Politeknik Nusantara.',
            'searchAction' => route('admin.study-programs.index'),
            'q' => $q,
            'placeholder' => 'Cari nama atau jenjang...',
            'createUrl' => route('admin.study-programs.create'),
            'createLabel' => 'Tambah Prodi',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Program Studi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Jenjang</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Masa Studi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Akreditasi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($programs as $program)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $program->name }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $program->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap"><x-badge variant="navy">{{ $program->degree }}</x-badge></td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $program->duration ?: '-' }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $program->accreditation ?: '-' }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($program->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.study-programs.edit', $program->id),
                                    'destroyUrl' => route('admin.study-programs.destroy', $program->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada program studi yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($programs->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $programs->links() }}</div>
        @endif
    </section>
@endsection
