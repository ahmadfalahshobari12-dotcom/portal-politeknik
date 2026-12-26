@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('page-title', 'Berita & Pengumuman')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Berita & Pengumuman',
            'description' => 'Kelola berita dan pengumuman kampus untuk halaman publik.',
            'searchAction' => route('admin.posts.index'),
            'q' => $q,
            'placeholder' => 'Cari judul atau isi...',
            'createUrl' => route('admin.posts.create'),
            'createLabel' => 'Tambah Publikasi',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Judul</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Jenis</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Penulis</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Tanggal Terbit</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md min-w-56">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $post->title }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $post->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                <x-badge :variant="$post->type === 'berita' ? 'teal' : 'amber'">{{ $post->type_label }}</x-badge>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $post->user?->name ?? '-' }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $post->published_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($post->is_published)
                                    <x-badge variant="teal">Terpublikasi</x-badge>
                                @else
                                    <x-badge variant="muted">Draf</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.posts.edit', $post->id),
                                    'destroyUrl' => route('admin.posts.destroy', $post->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada publikasi yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $posts->links() }}</div>
        @endif
    </section>
@endsection
