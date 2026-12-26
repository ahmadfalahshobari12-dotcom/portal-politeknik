@props(['icon' => 'search_off', 'title' => 'Data tidak ditemukan', 'description' => null])

<div class="card p-gutter-xl flex flex-col items-center text-center gap-gutter-sm">
    <span class="w-14 h-14 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface-variant">
        <x-icon :name="$icon" class="text-headline-md" />
    </span>
    <h3 class="font-title text-title-lg text-light-on-surface">{{ $title }}</h3>
    @if ($description)
        <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">{{ $description }}</p>
    @endif
    @if (trim((string) ($slot ?? '')) !== '')
        <div class="pt-gutter-xs">
            {{ $slot }}
        </div>
    @endif
</div>
