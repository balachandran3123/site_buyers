@extends('layouts.admin')
@section('title','Products')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-5">
        <h1 class="text-xl font-bold">Products</h1>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ Add Product</a>
    </div>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">#</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Category</th>
                <th class="p-2 border">SKU</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Inventory</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td class="border p-2">{{ $loop->iteration }}</td>
                <td class="border p-2">{{ $product->name }}</td>
                <td class="border p-2">{{ $product->category->name }}</td>
                <td class="border p-2">{{ $product->sku }}</td>
                <td class="border p-2">${{ $product->price }}</td>
                <td class="border p-2">{{ ucfirst($product->status) }}</td>
                <td class="border p-2">
                    <a href="{{ route('products.inventory.edit',$product->id) }}"
                       class="px-2 py-1 bg-green-500 text-white rounded">Inventory</a>
                </td>
                <td class="border p-2">
                    <a href="{{ route('products.edit',$product->id) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('products.destroy',$product->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete?')" class="text-red-600 ml-2">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
