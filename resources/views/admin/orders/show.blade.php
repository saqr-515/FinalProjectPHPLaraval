<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Order Details #{{ $order->id }}</h1>
        <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
        <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
        
        <h2 class="text-xl font-bold mt-6 mb-2">Items</h2>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Product</th>
                    <th class="border p-2 text-left">Quantity</th>
                    <th class="border p-2 text-left">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->products as $product)
                    <tr>
                        <td class="border p-2">{{ $product->name }}</td>
                        <td class="border p-2">{{ $product->pivot->quantity }}</td>
                        <td class="border p-2">${{ $product->pivot->price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-between items-center">
            <p class="text-xl font-bold">Total: ${{ $order->total_price }}</p>
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="border p-2 rounded">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            </form>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="mt-6 inline-block text-gray-500">← Back to Orders</a>
    </div>
</body>
</html>
