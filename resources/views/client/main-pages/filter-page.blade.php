 @extends('/client/layout') 

 @section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-8">Shop Products</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- LEFT : FILTERS -->
        <aside class="bg-white p-6 rounded-lg shadow lg:col-span-1">

            <h2 class="text-xl font-semibold mb-6">Filters</h2>

            <!-- Category -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Category</label>
                <select class="w-full border rounded px-3 py-2">
                    <option>All Categories</option>
                    <option>Electronics</option>
                    <option>Fashion</option>
                    <option>Home</option>
                </select>
            </div>

            <!-- Sub Category -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Sub Category</label>
                <select class="w-full border rounded px-3 py-2">
                    <option>All Sub Categories</option>
                    <option>Mobiles</option>
                    <option>Laptops</option>
                    <option>Headphones</option>
                </select>
            </div>

            <!-- Brand -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Brand</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox">
                        Apple
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox">
                        Samsung
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox">
                        OnePlus
                    </label>
                </div>
            </div>

            <!-- Price -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Price Range</label>
                <input type="range" min="0" max="50000" class="w-full">
                <div class="flex justify-between text-sm text-gray-500 mt-1">
                    <span>₹0</span>
                    <span>₹50,000</span>
                </div>
            </div>

            <!-- Top Sale -->
            <div class="mb-6">
                <label class="flex items-center gap-2 font-medium">
                    <input type="checkbox">
                    Top Sale Products
                </label>
            </div>

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                Apply Filters
            </button>

        </aside>

        <!-- RIGHT : PRODUCTS -->
        <section class="lg:col-span-3">

            <!-- Sort -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <p class="text-gray-500">Showing 8 products</p>

                <select class="border rounded px-3 py-2">
                    <option>Sort by Latest</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                </select>
            </div>

            <!-- Product Grid -->
            @livewire('filter-product')

        </section>

    </div>

</div>
@endsection
