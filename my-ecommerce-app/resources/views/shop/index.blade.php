<x-guest-layout>
    <div class="container mx-auto px-4 py-12">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4 text-amber-400">Collectibles Marketplace</h1>
            <p class="text-gray-300 text-lg">Discover rare memorabilia & authentic collectibles</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p class="col-span-full text-center text-black-500 text-xl py-12">No collectibles found at the moment.</p>
            @endforelse
        </div>
        

        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>
</x-guest-layout>
