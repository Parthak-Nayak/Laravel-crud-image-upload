<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $products = Product::all();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([

            'name' => 'required|string|max:225',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $imageName = time() . '.' . $request->image->extension();

        $request->image->move('uploads/products/', $imageName);

        Product::create([

            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName

        ]);

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {

        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([

            'name' => 'required|string|max:225',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'

        ]);

        if ($request->hasFile('image')) {

            $oldImage = public_path('uploads/products/' . $product->image);

            if (file_exists($oldImage)) {

                unlink($oldImage);
            }

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(public_path('uploads/products/'), $imageName);

            $product->image = $imageName;
        }

        // Update other fields
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;

        // Save changes
        $product->save();

        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $imagePath = public_path('uploads/products/' . $product->image);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $product->delete();

        return redirect()->route('products.index');
    }
}
