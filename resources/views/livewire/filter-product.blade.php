  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">

       @foreach ($products as $product)
          <div class="border rounded-lg p-3 hover:shadow-lg transition">
              <img src="https://via.placeholder.com/300" class="w-full h-40 object-cover rounded mb-3">

              <h3 class="text-sm font-semibold">{{ $product->name }}</h3>
              <p class="text-gray-500 text-sm mb-1">₹{{ $product->sale_price }}</p>

              <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm">
                  Add to Cart
              </button>
          </div>
      @endforeach

  </div>
