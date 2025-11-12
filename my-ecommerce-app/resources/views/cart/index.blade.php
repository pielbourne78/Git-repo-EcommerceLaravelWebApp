
<x-guest-layout>
    <div class="container mx-auto px-4 py-12">
        <div class="text-center mb-8">
            <h1 class="text-5xl font-bold text-amber-400 mb-2">Your Collection Cart</h1>
            <p class="text-gray-300">Review your selected memorabilia items</p>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-900 border-l-4 border-green-500 text-green-300 rounded">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-900 border-l-4 border-red-500 text-red-300 rounded">
                ✗ {{ session('error') }}
            </div>
        @endif

        @if (Cart::count() > 0)
            <div class="bg-gray-900 border-2 border-amber-400 shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full bg-gray-900">
                    <thead class="bg-gradient-to-r from-gray-800 to-gray-900 border-b-2 border-amber-400">
                        <tr>
                            <th class="py-4 px-6 text-left text-amber-400 font-bold">Collectible Item</th>
                            <th class="py-4 px-6 text-left text-amber-400 font-bold">Price</th>
                            <th class="py-4 px-6 text-center text-amber-400 font-bold">Quantity</th>
                            <th class="py-4 px-6 text-right text-amber-400 font-bold">Subtotal</th>
                            <th class="py-4 px-6 text-center text-amber-400 font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (Cart::content() as $item)
                            <tr class="border-b border-gray-700 hover:bg-gray-800 transition-colors">
                                <td class="py-4 px-6 text-gray-200 font-semibold">{{ $item->name }}</td>
                                <td class="py-4 px-6 text-amber-400 font-bold">${{ number_format($item->price, 2) }}</td>
                                <td class="py-4 px-6 text-center text-gray-300">
                                    <span class="bg-gray-700 px-3 py-1 rounded text-sm">{{ $item->qty }}</span>
                                </td>
                                <td class="py-4 px-6 text-right text-amber-400 font-bold">${{ number_format($item->subtotal, 2) }}</td>
                                <td class="py-4 px-6 text-center">
                                    <form action="{{ route('cart.destroy', $item->rowId) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors">
                                            🗑️ Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        <tr class="font-bold bg-gradient-to-r from-amber-900/30 to-gray-900 border-t-2 border-amber-400">
                            <p class="text-amber-400 font-bold mb-4">
                                🧮 Total Items in Collection: {{ $cartCount }}
                            </p>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-gray-800 px-6 py-4 flex justify-between items-center">
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear your entire collection cart?');" class="inline">
                        @csrf
                        @method('DELETE')
                      <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors">
                             🗑️ Clear Cart
                      </button>

                    </form>
                    
                    <a href="{{ route('checkout.index') }}" class="inline-block">
                       <button class="bg-gradient-to-r from-amber-500 to-amber-400 text-white py-2 px-8 rounded-lg font-bold hover:from-amber-600 hover:to-amber-500 transition-all shadow-lg hover:shadow-amber-400/50">
                            ✓ Proceed to Checkout
                        </button>
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-12 bg-gray-900 border-2 border-amber-400 rounded-lg">
                <p class="text-black-400 text-lg mb-4">📦 Your collection cart is empty.</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-gradient-to-r from-amber-500 to-amber-400 text-gray-900 py-2 px-6 rounded-lg font-bold hover:from-amber-600 hover:to-amber-500 transition-all">
                    Browse Collectibles
                </a>
            </div>
        @endif
    </div>
</x-guest-layout>
