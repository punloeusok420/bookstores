<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>School Supplies</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-blue-600 text-white">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
            <a href="{{ route('home') }}" class="font-bold text-lg">School Supplies</a>
            <div class="flex flex-wrap gap-4 text-sm sm:text-base">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('products.create') }}">Add Product</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-4 md:p-6">
        @if (session('success'))
            <p class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>