<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Categories') }}
            </h2>
            <p class="text-sm text-gray-500">Browse products by category</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ([
                    ['name' => 'Fruits', 'count' => 24, 'color' => 'bg-red-100 text-red-600', 'icon' => '🍎'],
                    ['name' => 'Vegetables', 'count' => 32, 'color' => 'bg-green-100 text-green-600', 'icon' => '🥕'],
                    ['name' => 'Dairy', 'count' => 12, 'color' => 'bg-blue-100 text-blue-600', 'icon' => '🥛'],
                    ['name' => 'Grains', 'count' => 18, 'color' => 'bg-amber-100 text-amber-600', 'icon' => '🌾'],
                    ['name' => 'Meat', 'count' => 15, 'color' => 'bg-rose-100 text-rose-600', 'icon' => '🥩'],
                    ['name' => 'Seafood', 'count' => 10, 'color' => 'bg-cyan-100 text-cyan-600', 'icon' => '🐟'],
                    ['name' => 'Snacks', 'count' => 28, 'color' => 'bg-orange-100 text-orange-600', 'icon' => '🍿'],
                    ['name' => 'Beverages', 'count' => 20, 'color' => 'bg-purple-100 text-purple-600', 'icon' => '🥤'],
                ] as $category)
                    <a href="{{ route('products') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full flex items-center justify-center text-2xl {{ $category['color'] }}">
                                {{ $category['icon'] }}
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-800 group-hover:text-green-600 transition">{{ $category['name'] }}</h3>
                                <p class="text-sm text-gray-500">{{ $category['count'] }} products</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
