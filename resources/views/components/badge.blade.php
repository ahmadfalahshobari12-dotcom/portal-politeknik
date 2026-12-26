@props(['variant' => 'navy', 'icon' => null])

@php
    $variants = [
        'teal' => 'bg-teal-surface text-on-teal-surface',
        'amber' => 'bg-amber-surface text-on-amber-surface',
        'navy' => 'bg-light-primary-container text-light-on-primary-container',
        'muted' => 'bg-light-surface-container-low text-light-on-surface-variant',
        'danger' => 'bg-error-surface text-light-error',
        'teal-solid' => 'bg-teal-deep text-on-teal-deep shadow-sm',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm whitespace-nowrap tabular-nums',
    $variants[$variant] ?? $variants['navy'],
]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="text-label-lg" />
    @endif
    {{ $slot }}
</span>
