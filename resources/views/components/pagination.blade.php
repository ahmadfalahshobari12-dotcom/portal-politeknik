@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 1);
        $end = min($last, $current + 1);

        if ($current <= 2) {
            $end = min($last, 3);
        }

        if ($current >= $last - 1) {
            $start = max(1, $last - 2);
        }

        $pages = $paginator->getUrlRange($start, $end);
        $base = 'inline-flex items-center justify-center gap-gutter-xs min-w-10 h-10 px-gutter-md rounded font-label text-label-md transition-colors duration-150';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md pt-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
            Menampilkan
            <span class="font-semibold text-light-on-surface">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-light-on-surface">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="{{ $base }} border border-light-outline-variant bg-light-surface-container-low text-light-outline cursor-not-allowed" aria-disabled="true">
                    <x-icon name="chevron_left" class="text-title-md" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-teal-accent hover:text-teal-deep">
                    <x-icon name="chevron_left" class="text-title-md" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                    <span class="sr-only sm:hidden">Halaman sebelumnya</span>
                </a>
            @endif

            @foreach ($pages as $page => $url)
                @if ($page === $current)
                    <span aria-current="page" class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded bg-deep-navy text-on-deep-navy font-label text-label-md tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:border-teal-accent hover:text-teal-deep font-label text-label-md tabular-nums transition-colors duration-150">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-teal-accent hover:text-teal-deep">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <span class="sr-only sm:hidden">Halaman berikutnya</span>
                    <x-icon name="chevron_right" class="text-title-md" />
                </a>
            @else
                <span class="{{ $base }} border border-light-outline-variant bg-light-surface-container-low text-light-outline cursor-not-allowed" aria-disabled="true">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <x-icon name="chevron_right" class="text-title-md" />
                </span>
            @endif
        </div>
    </nav>
@endif
