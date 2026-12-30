@extends('layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">All Products</h1>

    <ul class="bg-white rounded-lg shadow divide-y">
        @forelse ($products as $product)
            <li class="p-4 flex justify-between">
                <span>{{ $product->name }}</span>
                <span class="font-bold">${{ number_format($product->price, 2) }}</span>
            </li>
        @empty
            <li class="p-4">No products yet.</li>
        @endforelse
    </ul>
@endsection