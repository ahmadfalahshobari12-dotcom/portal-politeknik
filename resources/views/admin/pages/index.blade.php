@extends('layouts.admin')

@section('title', 'Halaman / Visi-Misi')
@section('page-title', 'Halaman / Visi-Misi')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Halaman Profil',
            'description' => 'Kelola halaman profil institusi, visi-misi, sejarah, dan sambutan direktur.',
            'searchAction' => route('admin.pages.index'),
            'q' => $q,
            'placeholder' => 'Cari judul atau slug...',
            'createUrl' => route('admin.pages.create'),
            'createLabel' => 'Tambah Halaman',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Judul</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Slug</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Diperbarui</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($pages as $page)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $page->title }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($page->meta_description ?: $page->body, 100) }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $page->slug }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($page->is_published)
                                    <x-badge variant="teal">Terpublikasi</x-badge>
                                @else
                                    <x-badge variant="muted">Draf</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $page->updated_at?->format('d M Y') }}</td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.pages.edit', $page->id),
                                    'destroyUrl' => route('admin.pages.destroy', $page->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada halaman yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pages->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $pages->links() }}</div>
        @endif
    </section>
@endsection
