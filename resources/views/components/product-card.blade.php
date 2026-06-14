@props([
    'name',
    'price',
    'unit' => 'kg',
    'description' => '',
    'image' => 'https://via.placeholder.com/300x200',
    'badge' => null,
])

<div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 flex flex-col">
    <div class="relative">
        <img src="{{ $image }}" class="w-full h-44 object-cover" alt="{{ $name }}">
        @if ($badge)
            <span class="absolute top-3 left-3 bg-green-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-bold text-lg text-gray-800">{{ $name }}</h3>
        <p class="text-green-600 font-semibold mt-1">₱{{ $price }} / {{ $unit }}</p>

        @if ($description)
            <p class="text-gray-500 text-sm mt-2 flex-1 line-clamp-2">{{ $description }}</p>
        @endif

        <button type="button" class="mt-4 w-full bg-green-500 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-green-600 active:bg-green-700 transition">
            Add to Cart
        </button>
    </div>
</div>
