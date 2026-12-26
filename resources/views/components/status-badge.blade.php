@props(['status' => 'open'])

<x-badge :variant="$status === 'open' ? 'teal' : 'danger'">
    {{ $status === 'open' ? 'Dibuka' : 'Ditutup' }}
</x-badge>
