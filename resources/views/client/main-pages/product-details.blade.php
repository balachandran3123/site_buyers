 @extends('/client/layout') 

 @section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
<?php $product = []; ?>
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6 text-gray-500">
        <a href="/" class="hover:text-blue-600">Home</a> /
        <a href="#" class="hover:text-blue-600">Products</a> /
        <span class="text-gray-700 font-medium">{{ $product->name ?? 'Product Name' }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- LEFT : Product Images -->
        <div>
            <img src="{{ $product->image ?? 'https://via.placeholder.com/500' }}"
                 class="w-full rounded-lg shadow-md">

            <!-- Thumbnails -->
            <div class="flex gap-3 mt-4">
                <img src="https://via.placeholder.com/100" class="w-20 h-20 rounded border cursor-pointer">
                <img src="https://via.placeholder.com/100" class="w-20 h-20 rounded border cursor-pointer">
                <img src="https://via.placeholder.com/100" class="w-20 h-20 rounded border cursor-pointer">
            </div>
        </div>

        <!-- RIGHT : Product Info -->
        <div>

            <!-- Title -->
            <h1 class="text-3xl font-bold mb-3">
                {{ $product->name ?? 'Awesome Product' }}
            </h1>

            <!-- Rating -->
            <div class="flex items-center gap-1 mb-4">
                ⭐⭐⭐⭐☆
                <span class="text-sm text-gray-500">(120 reviews)</span>
            </div>

            <!-- Price -->
            <div class="mb-4">
                <span class="text-3xl font-bold text-green-600">
                    ₹{{ $product->price ?? '1,499' }}
                </span>
                <span class="line-through text-gray-400 ml-2">
                    ₹{{ $product->old_price ?? '1,999' }}
                </span>
                <span class="ml-2 text-sm text-red-500 font-medium">25% OFF</span>
            </div>

            <!-- Description -->
            <p class="text-gray-600 mb-6">
                {{ $product->description ?? 'This is a sample product description. Highlight features and benefits here.' }}
            </p>

            <!-- Quantity -->
            <div class="flex items-center gap-4 mb-6">
                <span class="font-medium">Quantity</span>
                <div class="flex border rounded">
                    <button class="px-4 py-2">−</button>
                    <input type="text" value="1" class="w-12 text-center border-l border-r">
                    <button class="px-4 py-2">+</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium">
                    Add to Cart
                </button>

                <button
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium">
                    Buy Now
                </button>
            </div>

            <!-- Extra Info -->
            <div class="mt-6 text-sm text-gray-500 space-y-1">
                <p>✔ Free Delivery</p>
                <p>✔ Cash on Delivery Available</p>
                <p>✔ 7 Days Replacement</p>
            </div>

        </div>
    </div>

    <!-- Tabs Section -->
    <div class="mt-12">
        <div class="border-b flex gap-6">
            <button class="py-2 border-b-2 border-blue-600 font-medium">
                Description
            </button>
            <button class="py-2 text-gray-500">
                Reviews
            </button>
        </div>

        <div class="mt-4 text-gray-600">
            {{ $product->long_description ?? 'Detailed product description goes here.' }}
        </div>
    </div>

</div>


{{-- releated products showing here below --}}
<!-- Related Products -->
<div class="mt-16">
    <h2 class="text-2xl font-bold mb-6">Related Products</h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">

        <!-- Product 1 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 1</h3>
            <p class="text-gray-500 text-sm mb-1">₹799</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 2 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 2</h3>
            <p class="text-gray-500 text-sm mb-1">₹899</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 3 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 3</h3>
            <p class="text-gray-500 text-sm mb-1">₹999</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 4 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 4</h3>
            <p class="text-gray-500 text-sm mb-1">₹1,099</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 5 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 5</h3>
            <p class="text-gray-500 text-sm mb-1">₹1,199</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 6 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 6</h3>
            <p class="text-gray-500 text-sm mb-1">₹1,299</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 7 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 7</h3>
            <p class="text-gray-500 text-sm mb-1">₹1,399</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

        <!-- Product 8 -->
        <div class="border rounded-lg p-3 hover:shadow-lg transition">
            <img src="https://via.placeholder.com/300"
                 class="w-full h-48 object-cover rounded mb-3">
            <h3 class="text-sm font-semibold">Product Name 8</h3>
            <p class="text-gray-500 text-sm mb-1">₹1,499</p>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                Add to Cart
            </button>
        </div>

    </div>
</div>
 @endsection
