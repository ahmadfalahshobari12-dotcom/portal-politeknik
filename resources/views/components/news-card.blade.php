@props(['post'])

@php
    $isNews = $post->type === \App\Models\Post::TYPE_BERITA;
    $excerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($post->body)), 150);
    $publishedDate = ($post->published_at ?? $post->created_at)?->toDateString();
@endphp

<article {{ $attributes->class(['h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:border-teal-accent transition-colors duration-150']) }}>
    <div>
        @if ($post->image_url)
            <a href="{{ $post->url }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="w-full aspect-video object-cover">
            </a>
        @endif

        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                <x-badge :variant="$isNews ? 'teal' : 'amber'">{{ $post->type_label }}</x-badge>
                <time datetime="{{ $publishedDate }}" class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $post->date_short }}</time>
            </div>

            <h3 class="font-title text-title-lg text-light-on-surface mt-gutter-xs text-balance">
                <a href="{{ $post->url }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $post->title }}</a>
            </h3>

            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $excerpt }}</p>
        </div>
    </div>

    <div class="px-gutter-lg pb-gutter-lg pt-gutter-xs">
        <a href="{{ $post->url }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 rounded">
            <span>{{ $isNews ? 'Baca Selengkapnya' : 'Lihat Pengumuman' }}</span>
            <x-icon name="arrow_forward" class="text-title-md" />
        </a>
    </div>
</article>
