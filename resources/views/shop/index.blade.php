<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow p-4 flex justify-between">
        <a href="/" class="text-xl font-bold">My Store</a>
        <div>
            @auth
                <span>Welcome, {{ auth()->user()->name }}</span>
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/products" class="ml-4 text-blue-500">Dashboard</a>
                @endif
                <form action="/logout" method="POST" class="inline ml-4">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a href="/register" class="ml-4">Register</a>
            @endauth
        </div>
    </nav>

    <div class="container mx-auto mt-8 flex">
        <aside class="w-1/4 p-4">
            <h3 class="font-bold mb-4">Categories</h3>
            <ul>
                @foreach($categories as $category)
                    <li><a href="/?category={{ $category->id }}" class="text-blue-600 hover:underline">{{ $category->name }}</a></li>
                @endforeach
                <li><a href="/" class="text-gray-600">Clear Filter</a></li>
            </ul>
        </aside>

        <main class="w-3/4 p-4">
            <div class="grid grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white p-4 rounded shadow">
                        <h4 class="font-bold text-lg">{{ $product->name }}</h4>
                        <p class="text-gray-600">${{ $product->price }}</p>
                        <a href="{{ route('shop.show', $product->slug) }}" class="mt-4 block bg-blue-500 text-white text-center py-2 rounded">View Details</a>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </main>
    </div>
</body>
</html>
