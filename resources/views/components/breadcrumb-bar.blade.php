@props(['breadcrumbs' => [], 'backUrl' => null, 'backLabel' => 'Kembali ke Daftar'])

<section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-md">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-wrap items-center justify-between gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs text-light-on-surface-variant min-w-0">
            @foreach ($breadcrumbs as $crumb)
                @if (! empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}" class="font-label text-label-md hover:text-deep-navy transition-colors duration-150">{{ $crumb['label'] }}</a>
                @else
                    <span class="font-label text-label-md text-light-on-surface" aria-current="page">{{ $crumb['label'] }}</span>
                @endif
                @unless ($loop->last)
                    <x-icon name="chevron_right" class="text-label-md" />
                @endunless
            @endforeach
        </nav>

        @if ($backUrl)
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-teal-deep hover:text-deep-navy transition-colors duration-150 shrink-0">
                <x-icon name="arrow_back" class="text-title-md" />
                <span>{{ $backLabel }}</span>
            </a>
        @endif
    </div>
</section>
