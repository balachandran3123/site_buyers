@extends('admin.layouts.admin')

@section('title', 'Edit Category')

@section('content')

<div class="bg-white p-6 rounded shadow w-full lg:w-1/2">

    <h1 class="text-xl font-bold mb-4">Edit Category</h1>

    <form action="{{ route('categories.update', $category->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="block mb-2">Category Name</label>
        <input type="text" name="name"
               value="{{ $category->name }}"
               class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Current Image</label>
        @if($category->image)
            <img src="{{ asset('uploads/categories/'.$category->image) }}" class="h-16 mb-4">
        @else
            <p class="text-gray-500 mb-4">No Image</p>
        @endif

        <label class="block mb-2">New Image</label>
        <input type="file" name="image"
               class="w-full border rounded p-2 mb-4">

        <label class="flex items-center space-x-2 mb-4">
            <input type="checkbox" name="status"
                   {{ $category->status ? 'checked' : '' }}>
            <span>Active</span>
        </label>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>
</div>

@endsection
