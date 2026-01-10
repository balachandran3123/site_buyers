<div class="max-w-7xl mx-auto p-6">
    <h4>Feature Productss</h4>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

        @foreach($products as $product)
                <div class="max-w-xs bg-white rounded-2xl shadow-lg overflow-hidden group relative">

            <!-- OFFER BADGE -->
            <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded">
                25% OFF
            </span>

            <!-- IMAGE -->
            <div class="relative overflow-hidden">
                <img src="https://via.placeholder.com/300x250"
                    class="w-full h-56 object-cover group-hover:scale-110 transition duration-300">

                <!-- ADD TO CART ICON -->
                <button
                    class="absolute top-3 right-3 bg-white p-2 rounded-full shadow hover:bg-black hover:text-white transition">
                    <i class="fa-solid fa-cart-shopping"></i>
                </button>
            </div>

            <!-- CONTENT -->
            <div class="p-4">

                <!-- TITLE -->
                <h3 class="text-gray-800 font-semibold text-sm mb-1">
                    Wireless Headphones
                </h3>

                <!-- RATINGS -->
                <div class="flex items-center text-yellow-400 text-sm mb-2">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star text-gray-300"></i>
                    <span class="text-gray-500 text-xs ml-2">(4.0)</span>
                </div>

                <!-- PRICE -->
                <div class="flex items-center gap-2">
                    <span class="text-lg font-bold text-green-600">₹1,499</span>
                    <span class="text-sm text-gray-400 line-through">₹1,999</span>
                </div>

                <!-- BUTTON -->
                <button
                    class="mt-4 w-full bg-black text-white py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition">
                    Buy Now
                </button>

            </div>
        </div>
        @endforeach

    </div>
</div>
