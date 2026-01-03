<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
   public function index()
    {
        // $categories = Category::latest()->paginate(10);
     $categories = collect([
    (object)[
        'id' => 1,
        'name' => 'Electronics',
        'slug' => 'electronics',
        'image' => 'electronics.png',
        'status' => 1,
    ],
    (object)[
        'id' => 2,
        'name' => 'Fashion',
        'slug' => 'fashion',
        'image' => 'fashion.png',
        'status' => 1,
    ],
    (object)[
        'id' => 3,
        'name' => 'Home & Kitchen',
        'slug' => 'home-kitchen',
        'image' => 'kitchen.png',
        'status' => 1,
    ],
    (object)[
        'id' => 4,
        'name' => 'Sports',
        'slug' => 'sports',
        'image' => 'sports.png',
        'status' => 0,
    ],
    (object)[
        'id' => 5,
        'name' => 'Books',
        'slug' => 'books',
        'image' => 'books.png',
        'status' => 1,
    ],
]);

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
        }

        Category::create([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'image' => $imageName,
            'status'=> $request->status ? 1 : 0
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category Created.');
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'  => 'required',
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $imageName = $category->image;

        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path("uploads/categories/".$category->image))) {
                unlink(public_path("uploads/categories/".$category->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
        }

        $category->update([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'image' => $imageName,
            'status'=> $request->status ? 1 : 0
        ]);

        return redirect()->route('categories.index')->with('success', 'Category Updated.');
    }

    public function destroy(Category $category)
    {
        if ($category->image && file_exists(public_path("uploads/categories/".$category->image))) {
            unlink(public_path("uploads/categories/".$category->image));
        }

        $category->delete();

        return back()->with('success', 'Category Deleted.');
    }
}
