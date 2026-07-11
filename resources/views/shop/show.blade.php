<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto mt-10 p-8 bg-white rounded shadow max-w-2xl">
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="text-xl text-green-600 my-4">${{ $product->price }}</p>
        <p class="text-gray-700 mb-6">{{ $product->description }}</p>
        <p class="mb-4">Stock: {{ $product->stock }}</p>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('order.place', $product->id) }}" method="POST">
            @csrf
            <div class="flex items-center gap-4">
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border p-2 w-20">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Buy Now</button>
            </div>
        </form>
        <a href="/" class="mt-6 inline-block text-blue-500">← Back to Shop</a>
    </div>
</body>
</html>
