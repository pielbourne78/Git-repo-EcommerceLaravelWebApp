<div class="bg-gradient-to-br from-gray-900 to-gray-800 border-2 border-amber-400 rounded-lg shadow-lg overflow-hidden hover:shadow-xl hover:shadow-amber-400/50 transition-all duration-300 transform hover:scale-105">
    <div class="relative overflow-hidden">
        <a href="#">
            <img class="h-48 w-full object-cover hover:scale-110 transition-transform duration-300" 
                 src="{{ $product->image ? asset('storage/' . $product->image) : 'https://m.media-amazon.com/images/I/61qTVArqrpL._AC_UF1000,1000_QL80_.jpg' }}" 
                 alt="{{ $product->name }}">
        </a>
        <div class="absolute top-3 right-3 bg-amber-400 text-black-900 px-3 py-1 rounded-full text-xs font-bold">
            COLLECTIBLE
        </div>
    </div>
    <div class="p-5">
        <div class="mb-2">
            <p class="text-xs text-amber-400 font-semibold tracking-wider uppercase">{{ $product->category->name ?? 'Uncategorized' }}</p>
        </div>
        <h3 class="text-lg font-bold text-white mb-2 line-clamp-2">{{ $product->name }}</h3>
        
        <div class="flex items-center justify-between mb-4">
            <p class="text-2xl font-bold text-amber-400">${{ number_format($product->price, 2) }}</p>
            <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded">
                @if ($product->stock > 0)
                    <span class="text-green-400 font-semibold">In Stock ({{ $product->stock }})</span>
                @else
                    <span class="text-red-400 font-semibold">Sold Out</span>
                @endif
            </span>
        </div>

        <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-400 text-gray-900 py-2 px-4 rounded-lg font-bold hover:from-amber-600 hover:to-amber-500 transition-all duration-200 shadow-lg hover:shadow-amber-400/50">
                ★ Add to Collection
            </button>
        </form>
    </div>
</div>