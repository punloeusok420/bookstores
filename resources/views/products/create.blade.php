@extends('layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Add Product</h1>

    <form action="{{ route('products.store') }}" method="POST" class="bg-white rounded-lg shadow p-4 space-y-3">
        @csrf

        <input name="name" value="{{ old('name') }}" placeholder="Name" class="w-full border rounded p-2">
        @error('name') <p class="text-red-600">{{ $message }}</p> @enderror

        <input name="price" type="number" step="0.01" value="{{ old('price') }}" placeholder="Price" class="w-full border rounded p-2">
        @error('price') <p class="text-red-600">{{ $message }}</p> @enderror

        <textarea name="description" placeholder="Description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
        @error('description') <p class="text-red-600">{{ $message }}</p> @enderror
        <input name="image" type="url" value="{{ old('image') }}" placeholder="Image URL (https://...)" class="w-full border rounded p-2">
@error('image') <p class="text-red-600">{{ $message }}</p> @enderror

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Save Product</button>
    </form>
@endsection