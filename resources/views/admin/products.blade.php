<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>
            <p class="text-sm text-gray-500">Browse fresh groceries and add to cart</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="flex w-full max-w-2xl">
                <input
                    type="text"
                    placeholder="Search groceries, fruits, vegetables..."
                    class="flex-1 min-w-0 border border-gray-300 border-r-0 px-4 py-2.5 rounded-l-full focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                >
                <button type="button" class="bg-green-600 text-white px-6 py-2.5 rounded-r-full hover:bg-green-700 transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <x-product-card
                    name="Apple"
                    price="120"
                    description="Fresh red apples directly from farm."
                    badge="Fruits"
                    image="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=400&h=300&fit=crop"
                />

                <x-product-card
                    name="Banana"
                    price="65"
                    description="Sweet ripe bananas, perfect for smoothies."
                    badge="Fruits"
                    image="https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=400&h=300&fit=crop"
                />

                <x-product-card
                    name="Tomato"
                    price="45"
                    unit="pack"
                    description="Juicy red tomatoes for cooking and salads."
                    badge="Vegetables"
                    image="https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=400&h=300&fit=crop"
                />

                <x-product-card
                    name="Carrot"
                    price="55"
                    description="Crunchy orange carrots, rich in vitamins."
                    badge="Vegetables"
                    image="https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=400&h=300&fit=crop"
                />

                <x-product-card
                    name="Milk"
                    price="85"
                    unit="liter"
                    description="Fresh whole milk from local dairy farms."
                    badge="Dairy"
                    image="https://images.unsplash.com/photo-1563636619-e9143da7973b?w=400&h=300&fit=crop"
                />

                <x-product-card
                    name="Rice"
                    price="52"
                    unit="kg"
                    description="Premium long grain rice, great for daily meals."
                    badge="Grains"
                    image="https://images.unsplash.com/photo-1586201375767-2fcfef297240?w=400&h=300&fit=crop"
                />
            </div>
        </div>
    </div>
</x-app-layout>
