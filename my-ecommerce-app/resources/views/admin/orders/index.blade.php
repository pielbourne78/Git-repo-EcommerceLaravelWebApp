<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Orders</h1>

        @if(session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())
            <p class="text-gray-500">No orders found.</p>
        @else
            <table class="w-full border-collapse border border-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2">Order ID</th>
                        <th class="border p-2">Customer</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Total</th>
                        <th class="border p-2">Placed On</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $order->id }}</td>
                            <td class="border p-2">{{ $order->user->name ?? 'N/A' }}</td>
                            <td class="border p-2 capitalize">{{ $order->status }}</td>
                            <td class="border p-2">${{ number_format($order->total_price, 2) }}</td>
                            <td class="border p-2">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="border p-2">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $orders->links() }} {{-- Pagination links --}}
            </div>
        @endif
    </div>
</x-app-layout>
