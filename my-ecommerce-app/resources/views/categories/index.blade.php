<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-black leading-tight">
            🏷️ Memorabilia Categories Management
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden border-2 border-amber-400 sm:rounded-lg">
                    <div class="p-6 text-black">
                        <h3 class="text-lg font-bold text-black mb-4">➕ Add New Category</h3>

                        @if ($errors->any())
                            <div class="mb-4 p-3 bg-red-900 border-l-4 border-red-500 text-black rounded">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-4 p-3 bg-green-900 border-l-4 border-green-500 text-black rounded">
                                ✓ {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.categories.store') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-semibold text-black mb-2">Category Name</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                                    class="w-full px-4 py-2 bg-gray-700 text-black border-2 border-gray-600 focus:border-amber-400 rounded-lg focus:outline-none transition-colors" 
                                    placeholder="e.g., Sports Cards, Vintage Collectibles, etc.">
                            </div>
                            <div class="flex items-center justify-end">
                                <button type="submit" class="bg-gradient-to-r from-amber-500 to-amber-400 text-black px-6 py-2 rounded-lg font-bold hover:from-amber-600 hover:to-amber-500 transition-all shadow-lg">
                                    ✓ Save Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden border-2 border-amber-400 sm:rounded-lg">
                    <div class="p-6 text-black">
                        <h3 class="text-lg font-bold text-black mb-4">📋 Existing Categories</h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-gray-900 border border-gray-700">
                                <thead class="bg-gray-700 border-b-2 border-amber-400">
                                    <tr>
                                        <th class="py-3 px-4 border-b text-left text-black font-bold">Category Name</th>
                                        <th class="py-3 px-4 border-b text-center text-black font-bold">Items</th>
                                        <th class="py-3 px-4 border-b text-center text-black font-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr class="hover:bg-gray-700 border-b border-gray-700 transition-colors">
                                            <td class="py-3 px-4 border-b text-black font-semibold">{{ $category->name }}</td>
                                            <td class="py-3 px-4 border-b text-center">
                                                <span class="bg-gray-700 text-black px-3 py-1 rounded-full text-sm font-bold">
                                                    {{ $category->products_count }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-b text-center">
                                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this category? (Products will remain)');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-black hover:text-gray-700 font-semibold transition-colors">🗑️ Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-8 px-4 border-b text-center text-black">No categories created yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
