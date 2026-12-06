@props([
    'state' => 'gray',
])

@php
    $color = match($state) {
        'vacant' => 'success',
        'occupied' => 'danger',
        'booked' => 'info',
        'partial' => 'warning',
        'paid' => 'success',
        'unpaid' => 'danger',
        default => 'gray',
    };
@endphp

<span class="status-glow-dot {{ $color }}"></span>
