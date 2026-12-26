@props(['eyebrow' => null, 'title', 'description' => null, 'size' => 'lg'])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs max-w-2xl">
        @if ($eyebrow)
            <span class="font-label text-label-md text-teal-deep">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline {{ $size === 'lg' ? 'text-headline-lg-mobile lg:text-headline-lg' : 'text-headline-md' }} text-light-on-surface text-balance">
            {{ $title }}
        </h2>
    </div>

    <div class="flex flex-col sm:items-end gap-gutter-md shrink-0">
        @if ($description)
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md sm:text-left">{{ $description }}</p>
        @endif
        @isset($action)
            {{ $action }}
        @endisset
    </div>
</div>
