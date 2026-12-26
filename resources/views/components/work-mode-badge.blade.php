@props(['mode' => 'onsite'])

@php
    $modes = [
        'onsite' => ['label' => 'On-site', 'variant' => 'teal'],
        'hybrid' => ['label' => 'Hybrid', 'variant' => 'amber'],
        'remote' => ['label' => 'Remote', 'variant' => 'navy'],
    ];
    $item = $modes[$mode] ?? $modes['onsite'];
@endphp

<x-badge :variant="$item['variant']">{{ $item['label'] }}</x-badge>
