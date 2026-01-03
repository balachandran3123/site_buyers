<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductInventory;
use Illuminate\Http\Request;

class ProductInventoryController extends Controller
{
    public function edit(Product $product)
    {
        $inventory = $product->inventory ?? new ProductInventory();
        return view('product.inventory', compact('product','inventory'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity'=>'required|integer|min:0',
            'low_stock_threshold'=>'required|integer|min:0'
        ]);

        $product->inventory()->updateOrCreate(
            ['product_id'=>$product->id],
            [
                'quantity'=>$request->quantity,
                'low_stock_threshold'=>$request->low_stock_threshold
            ]
        );

        return redirect()->route('products.index')->with('success','Inventory Updated.');
    }
}
