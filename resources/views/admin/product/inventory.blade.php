@extends('layouts.admin')
@section('title','Product Inventory')

@section('content')
<div class="bg-white p-6 rounded shadow w-full lg:w-1/2">
    <h1 class="text-xl font-bold mb-4">Inventory: {{ $product->name }}</h1>

    <form action="{{ route('products.inventory.update',$product->id) }}" method="POST">
        @csrf
        <label class="block mb-2">Quantity</label>
        <input type="number" name="quantity" value="{{ $inventory->quantity??0 }}" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Low Stock Threshold</label>
        <input type="number" name="low_stock_threshold" value="{{ $inventory->low_stock_threshold??5 }}" class="w-full border rounded p-2 mb-4">

        <button class="px-4 py-2 bg-green-600 text-white rounded">Update Inventory</button>
    </form>
</div>
@endsection
