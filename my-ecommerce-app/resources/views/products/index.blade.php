<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-black leading-tight">
            ✦ Collectibles Inventory Management
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden border-2 border-amber-400 sm:rounded-lg">
                <div class="p-6 text-black">

                    <div class="flex justify-end mb-6">
                        <a href="{{ route('admin.products.create') }}">
                            <button class="bg-gradient-to-r from-amber-500 to-amber-400 text-black px-6 py-2 rounded-lg font-bold hover:from-amber-600 hover:to-amber-500 transition-all shadow-lg hover:shadow-amber-400/50">
                                ➕ Add New Collectible
                            </button>
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-900 border-l-4 border-green-500 text-black rounded">
                            ✓ {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-gray-900 border border-gray-700 text-black">
                            <thead class="bg-gray-700 border-b-2 border-amber-400">
                                <tr class="bg-gradient-to-br from-gray-100 to-gray-200">
                                    <th class="py-3 px-4 border-b text-left font-bold text-black">Item Name</th>
                                    <th class="py-3 px-4 border-b text-left font-bold text-black">Price</th>
                                    <th class="py-3 px-4 border-b text-center font-bold text-black">Stock</th>
                                    <th class="py-3 px-4 border-b text-center font-bold text-black">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr class="hover:bg-gray-700 border-b border-gray-700 transition-colors">
                                        <td class="py-3 px-4 border-b font-semibold text-black">{{ $product->name }}</td>
                                        <td class="py-3 px-4 border-b font-bold text-black">${{ number_format($product->price, 2) }}</td>
                                        <td class="py-3 px-4 border-b text-center">
                                            <span class="bg-gray-700 text-black px-3 py-1 rounded-full text-sm font-bold">
                                                {{ $product->stock }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 border-b text-center space-x-2">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="font-semibold transition-colors text-black hover:text-black">✏️ Edit</a>
                                            
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this collectible?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold transition-colors text-black hover:text-black">🗑️ Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 px-4 border-b text-center text-black">No collectibles in inventory.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
