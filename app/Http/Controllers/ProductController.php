<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home()
    {
        $featured = Product::latest()->take(4)->get();

        return view('home', compact('featured'));
    }

    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999.99',
            'description' => 'nullable|string',
            'image' => 'nullable|url|max:2048',
        ]);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product saved!');
    }
}