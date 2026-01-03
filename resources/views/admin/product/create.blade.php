@extends('layouts.admin')
@section('title', isset($product)?'Edit Product':'Add Product')

@section('content')
<div class="bg-white p-6 rounded shadow w-full lg:w-1/2">
    <h1 class="text-xl font-bold mb-4">{{ isset($product)?'Edit Product':'Add Product' }}</h1>

    <form action="{{ isset($product)?route('products.update',$product->id):route('products.store') }}"
          method="POST">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <label class="block mb-2">Category</label>
        <select name="category_id" class="w-full border rounded p-2 mb-4">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" 
                    {{ isset($product) && $product->category_id==$cat->id?'selected':'' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2">Name</label>
        <input type="text" name="name" value="{{ $product->name??'' }}" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">SKU</label>
        <input type="text" name="sku" value="{{ $product->sku??'' }}" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Description</label>
        <textarea name="description" class="w-full border rounded p-2 mb-4">{{ $product->description??'' }}</textarea>

        <label class="block mb-2">Price</label>
        <input type="number" step="0.01" name="price" value="{{ $product->price??'' }}" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Sale Price</label>
        <input type="number" step="0.01" name="sale_price" value="{{ $product->sale_price??'' }}" class="w-full border rounded p-2 mb-4">

        <label class="flex items-center space-x-2 mb-4">
            <input type="checkbox" name="status" value="active" {{ isset($product) && $product->status=='active'?'checked':'' }}>
            <span>Active</span>
        </label>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ isset($product)?'Update':'Save' }}</button>
    </form>
</div>
@endsection
