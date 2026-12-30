@extends('layout')

@section('content')
    <h1 class="text-xl md:text-3xl font-bold mb-4">Featured Products</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        @forelse ($featured as $product)
            <div class="h-full flex flex-col bg-white rounded-lg shadow overflow-hidden min-w-0">
                @if ($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">No image</div>
                @endif

                <div class="p-4 flex-1 break-words">
                    <h2 class="font-semibold text-lg">{{ $product->name }}</h2>
                    <p class="text-blue-600 font-bold">${{ number_format($product->price, 2) }}</p>
                    <p class="text-gray-500 text-sm mt-2 line-clamp-2">{{ $product->description }}</p>
                </div>
            </div>
        @empty
            <p class="md:col-span-2 lg:col-span-3">No products yet.</p>
        @endforelse
    </div>
@endsection