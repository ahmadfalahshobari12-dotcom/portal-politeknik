@props(['partner'])

<article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
    <div class="flex flex-col gap-gutter-md">
        <div class="flex items-start justify-between gap-gutter-sm">
            <div class="w-14 h-14 rounded-md {{ $partner['initials_class'] }} flex items-center justify-center shrink-0">
                <span class="font-title text-title-lg">{{ $partner['initials'] }}</span>
            </div>
            <x-badge variant="teal-solid" icon="work">{{ $partner['active_vacancies'] }} Lowongan Aktif</x-badge>
        </div>

        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                <a href="{{ route('partners.show', $partner['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $partner['short_name'] }}</a>
            </h2>
            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant">
                <x-icon name="location_on" class="text-title-md" />
                <span class="font-body text-body-md">{{ $partner['city'] }}</span>
            </div>
        </header>

        <div class="flex flex-wrap gap-gutter-xs">
            <x-badge variant="navy">{{ $partner['sector_label'] }}</x-badge>
            @foreach ($partner['cooperation_items'] as $cooperation)
                <x-badge :variant="$cooperation['badge']">{{ $cooperation['short'] }}</x-badge>
            @endforeach
        </div>
    </div>

    <footer class="pt-gutter-md border-t border-light-outline-variant">
        <a href="{{ route('partners.show', $partner['slug']) }}" class="btn btn-navy w-full py-gutter-sm text-label-md">
            <span>Lihat Profil Mitra</span>
            <x-icon name="arrow_forward" class="text-title-md" />
        </a>
    </footer>
</article>
