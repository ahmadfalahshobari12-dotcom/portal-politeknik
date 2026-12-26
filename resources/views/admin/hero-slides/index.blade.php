@extends('layouts.admin')

@section('title', 'Hero Slider')
@section('page-title', 'Hero Slider')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Hero Slide',
            'description' => 'Kelola banner utama dan sorotan informasi di halaman beranda.',
            'searchAction' => route('admin.hero-slides.index'),
            'q' => $q,
            'placeholder' => 'Cari judul slide...',
            'createUrl' => route('admin.hero-slides.create'),
            'createLabel' => 'Tambah Slide',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Gambar</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Judul</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Tombol</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Urutan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($slides as $slide)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($slide->image_url)
                                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-20 h-12 rounded object-cover border border-light-outline-variant">
                                @else
                                    <span class="font-body text-body-md text-light-on-surface-variant">-</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $slide->title }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $slide->subtitle }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $slide->button_text ?: '-' }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $slide->sort_order }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($slide->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.hero-slides.edit', $slide->id),
                                    'destroyUrl' => route('admin.hero-slides.destroy', $slide->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada hero slide yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($slides->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $slides->links() }}</div>
        @endif
    </section>
@endsection
