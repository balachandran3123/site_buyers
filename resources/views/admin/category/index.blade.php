@extends('admin.layouts.admin')

@section('title', 'Category List')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-5">
        <h1 class="text-xl font-bold">Category List</h1>
        <a href="{{ route('categories.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded">+ Add New</a>
    </div>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">#</th>
                <th class="p-2 border">Image</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
      
        @foreach ($categories as $cat)
            <tr>
                <td class="border p-2">{{ $loop->iteration }}</td>

                <td class="border p-2">
                    {{-- @if($cat?->image)
                        <img src="{{ asset('uploads/categories/'.$cat->image) }}" class="h-10 w-10 rounded">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif --}}
                </td>
               
                <td class="border p-2">{{ $cat->name }}</td>

                <td class="border p-2">
                    <span class="px-3 py-1 rounded text-white {{ $cat->status ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ $cat->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>

                <td class="border p-2">
                    <a href="{{ route('categories.edit', $cat->id) }}"
                       class="text-blue-600">Edit</a>

                    <form action="{{ route('categories.destroy', $cat->id) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 ml-4"
                                onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach

        </tbody>
    </table>

    {{-- <div class="mt-4">
        {{ $categories->links() }}
    </div> --}}

</div>

@endsection
