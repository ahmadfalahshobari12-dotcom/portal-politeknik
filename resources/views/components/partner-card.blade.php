@props(['partner'])

@php
    $activeCount = $partner->active_internships_count ?? 0;
@endphp

<article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
    <div class="flex flex-col gap-gutter-md">
        <div class="flex items-start justify-between gap-gutter-sm">
            @if ($partner->logo_url)
                <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="w-14 h-14 rounded-md object-cover border border-light-outline-variant shrink-0" loading="lazy">
            @else
                <div class="w-14 h-14 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                    <span class="font-title text-title-lg">{{ $partner->initials }}</span>
                </div>
            @endif
            <x-badge variant="teal-solid" icon="work">{{ $activeCount }} Lowongan Aktif</x-badge>
        </div>

        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                <a href="{{ route('partners.show', $partner->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $partner->name }}</a>
            </h2>
            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant">
                <x-icon name="factory" class="text-title-md" />
                <span class="font-body text-body-md break-words">{{ $partner->sector }}</span>
            </div>
        </header>

        <div class="flex flex-wrap gap-gutter-xs">
            <x-badge variant="navy">{{ $partner->cooperation_type }}</x-badge>
        </div>

        @if ($partner->description)
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ \Illuminate\Support\Str::limit($partner->description, 140) }}</p>
        @endif
    </div>

    <footer class="pt-gutter-md border-t border-light-outline-variant">
        <a href="{{ route('partners.show', $partner->slug) }}" class="btn btn-navy w-full py-gutter-sm text-label-md">
            <span>Lihat Profil Mitra</span>
            <x-icon name="arrow_forward" class="text-title-md" />
        </a>
    </footer>
</article>
