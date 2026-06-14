@props(['label', 'value', 'color' => 'green'])

@php
    $colors = [
        'green' => 'bg-green-100 text-green-600',
        'blue' => 'bg-blue-100 text-blue-600',
        'amber' => 'bg-amber-100 text-amber-600',
        'purple' => 'bg-purple-100 text-purple-600',
    ];
@endphp

<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $value }}</p>
        </div>
        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $colors[$color] ?? $colors['green'] }}">
            {{ $icon ?? '' }}
        </div>
    </div>
</div>
