@extends('admin.layouts.admin')

@section('title', 'Add Category')

@section('content')

<div class="bg-white p-6 rounded shadow w-full lg:w-1/2">

    <h1 class="text-xl font-bold mb-4">Add New Category</h1>

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="block mb-2">Category Name</label>
        <input type="text" name="name"
               class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Image</label>
        <input type="file" name="image"
               class="w-full border rounded p-2 mb-4">

        <label class="flex items-center space-x-2 mb-4">
            <input type="checkbox" name="status" checked>
            <span>Active</span>
        </label>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
    </form>
</div>

@endsection
