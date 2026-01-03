<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'inventory')->latest()->paginate(10);
        return view('product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'name'=>'required|string|max:255',
            'sku'=>'required|unique:products,sku',
            'price'=>'required|numeric',
            'sale_price'=>'nullable|numeric',
        ]);

        Product::create([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'description'=>$request->description,
            'price'=>$request->price,
            'sale_price'=>$request->sale_price,
            'sku'=>$request->sku,
            'status'=>$request->status,
        ]);

        return redirect()->route('products.index')->with('success','Product Created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('product.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'name'=>'required|string|max:255',
            'sku'=>'required|unique:products,sku,'.$product->id,
            'price'=>'required|numeric',
            'sale_price'=>'nullable|numeric',
        ]);

        $product->update([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'description'=>$request->description,
            'price'=>$request->price,
            'sale_price'=>$request->sale_price,
            'sku'=>$request->sku,
            'status'=>$request->status,
        ]);

        return redirect()->route('products.index')->with('success','Product Updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success','Product Deleted.');
    }
}
