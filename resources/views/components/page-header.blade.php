@props(['title', 'description' => null, 'breadcrumbs' => []])

<section class="bg-deep-navy text-on-deep-navy py-section-sm lg:py-gutter-xl">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs text-primary-90">
            @foreach ($breadcrumbs as $crumb)
                @if (! empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}" class="font-label text-label-md hover:text-on-deep-navy transition-colors duration-150">{{ $crumb['label'] }}</a>
                @else
                    <span class="font-label text-label-md text-on-deep-navy" aria-current="page">{{ $crumb['label'] }}</span>
                @endif
                @unless ($loop->last)
                    <x-icon name="chevron_right" class="text-label-md text-primary-90/70" />
                @endunless
            @endforeach
        </nav>

        <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-deep-navy text-balance">{{ $title }}</h1>
            @if ($description)
                <p class="font-body text-body-lg text-primary-95 text-pretty">{{ $description }}</p>
            @endif
        </div>

        {{ $slot ?? '' }}
    </div>
</section>
