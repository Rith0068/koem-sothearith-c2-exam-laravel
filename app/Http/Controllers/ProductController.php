<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Display products
    public function index()
    {
        $products = Product::paginate(8);

        return view('products.index', compact('products'));
    }

    // Display create form
    public function create()
    {
        return view('products.create');
    }

    // Save new product
    public function store(Request $request)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required',
            'discription' => 'required',
            'image' => 'required|url',
        ]);

        try {
            Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'category' => $request->category,
                'discription' => $request->discription,
                'image' => $request->image,
            ]);

            return redirect()->route('products.index')
                ->with('success', 'New product saved successfully!');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Failed to save product.');
        }
    }
}