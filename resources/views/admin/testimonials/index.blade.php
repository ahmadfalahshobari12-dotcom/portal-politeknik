@extends('layouts.admin')

@section('title', 'Testimoni')
@section('page-title', 'Testimoni')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        @include('admin.partials.index-header', [
            'title' => 'Daftar Testimoni',
            'description' => 'Kelola testimoni mahasiswa, alumni, dan mitra industri.',
            'searchAction' => route('admin.testimonials.index'),
            'q' => $q,
            'placeholder' => 'Cari nama atau kutipan...',
            'createUrl' => route('admin.testimonials.create'),
            'createLabel' => 'Tambah Testimoni',
        ])

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Peran & Instansi</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Kutipan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Urutan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($testimonials as $testimonial)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                <span class="font-title text-title-md text-light-on-surface block">{{ $testimonial->name }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">
                                {{ $testimonial->role ?: '-' }}@if ($testimonial->company) &middot; {{ $testimonial->company }}@endif
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant min-w-64">{{ \Illuminate\Support\Str::limit($testimonial->quote, 110) }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $testimonial->sort_order }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($testimonial->is_active)
                                    <x-badge variant="teal">Aktif</x-badge>
                                @else
                                    <x-badge variant="muted">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                @include('admin.partials.actions', [
                                    'editUrl' => route('admin.testimonials.edit', $testimonial->id),
                                    'destroyUrl' => route('admin.testimonials.destroy', $testimonial->id),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada testimoni yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($testimonials->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">{{ $testimonials->links() }}</div>
        @endif
    </section>
@endsection
