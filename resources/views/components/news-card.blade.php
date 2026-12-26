@props(['post'])

@php
    $isNews = $post['type'] === 'berita';
@endphp

<article {{ $attributes->class(['h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:border-teal-accent transition-colors duration-150']) }}>
    <div>
        @if ($post['image'])
            <a href="{{ $post['url'] }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}" loading="lazy" class="w-full aspect-video object-cover">
            </a>
        @endif

        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-badge :variant="$post['badge']">{{ $isNews ? 'Berita' : 'Pengumuman' }}</x-badge>
                <time datetime="{{ $post['date'] }}" class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $post['date_short'] }}</time>
            </div>

            <h3 class="font-title text-title-lg text-light-on-surface mt-gutter-xs text-balance">
                <a href="{{ $post['url'] }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $post['title'] }}</a>
            </h3>

            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
        </div>
    </div>

    <div class="px-gutter-lg pb-gutter-lg pt-gutter-xs">
        <a href="{{ $post['url'] }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
            <span>{{ $isNews ? 'Baca Selengkapnya' : 'Lihat Pengumuman' }}</span>
            <x-icon name="arrow_forward" class="text-title-md" />
        </a>
    </div>
</article>
