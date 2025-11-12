<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Order #{{ $order->id }}</h1>

        <div class="mb-6">
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Total:</strong> ${{ number_format($order->total_price, 2) }}</p>
            <p><strong>Placed On:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>

        <h2 class="text-2xl font-semibold mb-3">Items</h2>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Product</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->products as $product)
                    <tr>
                        <td class="border p-2">{{ $product->name }}</td>
                        <td class="border p-2">{{ $product->pivot->quantity }}</td>
                        <td class="border p-2">${{ number_format($product->pivot->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('orders.index') }}" class="mt-6 inline-block bg-gray-700 text-white px-4 py-2 rounded">
            Back to Orders
        </a>
    </div>
</x-app-layout>
