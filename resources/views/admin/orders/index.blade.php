<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-2xl font-bold mb-6">Manage Orders</h1>
    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-3 text-left">Order ID</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-b">
                    <td class="p-3">#{{ $order->id }}</td>
                    <td class="p-3">{{ $order->user->name }}</td>
                    <td class="p-3">${{ $order->total_price }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-sm {{ $order->status == 'completed' ? 'bg-green-200' : ($order->status == 'pending' ? 'bg-yellow-200' : 'bg-red-200') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="p-3">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-500">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $orders->links() }}</div>
</body>
</html>
