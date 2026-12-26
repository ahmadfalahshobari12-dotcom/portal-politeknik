@extends('layouts.admin')

@section('title', 'Fasilitas')
@section('page-title', 'Fasilitas')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Fasilitas Kampus',
            'description' => 'Kelola data fasilitas kampus beserta deskripsi dan gambarnya.',
            'searchAction' => route('admin.facilities.index'),
            'q' => $q,
            'placeholder' => 'Cari nama fasilitas...',
            'createUrl' => route('admin.facilities.create'),
            'createLabel' => 'Tambah Fasilitas',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Gambar</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Fasilitas</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Urutan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($facility->image_url)
                                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-20 h-12 rounded object-cover border border-light-outline-variant">
                                @else
                                    <span class="font-body text-body-md text-light-on-surface-variant">-</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $facility->name }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($facility->description, 110) }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $facility->sort_order }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($facility->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.facilities.edit', $facility->id),
                                    'destroyUrl' => route('admin.facilities.destroy', $facility->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $facilities->links() }}</div>
        @endif
    </section>
@endsection
