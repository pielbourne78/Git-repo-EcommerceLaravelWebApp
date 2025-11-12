<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-amber-400 leading-tight">
            ✦ Collectibles Manager Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Products -->
               <div class="bg-gradient-to-br from-gray-100 to-gray-200 border-2 border-amber-400 overflow-hidden shadow-lg sm:rounded-lg p-6 text-black">
                    <h3 class="text-lg font-semibold text-amber-600 mb-2">📦 Total Items</h3>
                    <p class="text-4xl font-bold text-black">{{ $totalProducts ?? 0 }}</p>
                    <p class="text-sm text-black mt-2">Collectibles in inventory</p>
                </div>


                <!-- Total Categories -->
               <div class="bg-gradient-to-br from-gray-100 to-gray-200 border-2 border-amber-400 overflow-hidden shadow-lg sm:rounded-lg p-6 text-black">
                    <h3 class="text-lg font-semibold text-amber-600 mb-2">🏷️ Categories</h3>
                    <p class="text-4xl font-bold text-black">{{ $totalCategories ?? 0 }}</p>
                    <p class="text-sm text-black mt-2">Memorabilia types</p>
                </div>


                <!-- Total Orders -->
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 border-2 border-amber-400 overflow-hidden shadow-lg sm:rounded-lg p-6 text-black">
                    <h3 class="text-lg font-semibold text-amber-600 mb-2">📋 Orders</h3>
                    <p class="text-4xl font-bold text-black">{{ $totalOrders ?? 0 }}</p>
                    <p class="text-sm text-black mt-2">Total transactions</p>
                </div>


                <!-- Total Customers -->
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 border-2 border-amber-400 overflow-hidden shadow-lg sm:rounded-lg p-6 text-black">
                    <h3 class="text-lg font-semibold text-amber-600 mb-2">👥 Collectors</h3>
                    <p class="text-4xl font-bold text-black">{{ $totalCustomers ?? 0 }}</p>
                    <p class="text-sm text-black mt-2">Active collectors</p>
                </div>


            <div class="mt-8 bg-gradient-to-br from-gray-800 to-gray-900 border-2 border-amber-400 overflow-hidden shadow-lg sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4 text-amber-400">⭐ Recent Orders</h3>
                @if ($recentOrders->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-700">
                            <thead class="bg-gray-700 border-b-2 border-amber-400">
                                <tr>
                                    <th class="py-3 px-4 text-left text-amber-400 font-bold">Order #</th>
                                    <th class="py-3 px-4 text-left text-amber-400 font-bold">Collector</th>
                                    <th class="py-3 px-4 text-left text-amber-400 font-bold">Total</th>
                                    <th class="py-3 px-4 text-left text-amber-400 font-bold">Status</th>
                                    <th class="py-3 px-4 text-left text-amber-400 font-bold">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-gray-700 border-b border-gray-700 transition-colors">
                                        <td class="py-3 px-4 text-gray-300 font-semibold">#{{ $order->id }}</td>
                                        <td class="py-3 px-4 text-gray-300">{{ $order->user->name ?? 'N/A' }}</td>
                                        <td class="py-3 px-4 text-amber-400 font-bold">${{ number_format($order->total_price, 2) }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                                @if ($order->status === 'completed') bg-green-900 text-green-300
                                                @elseif ($order->status === 'pending') bg-yellow-900 text-yellow-300
                                                @elseif ($order->status === 'processing') bg-blue-900 text-blue-300
                                                @elseif ($order->status === 'shipped') bg-purple-900 text-purple-300
                                                @else bg-red-900 text-red-300
                                                @endif
                                            ">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">No recent orders found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
