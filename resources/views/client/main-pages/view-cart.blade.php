 @extends('/client/layout') 

@section('content') 
<script src="https://cdn.tailwindcss.com"></script>
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- LEFT : Cart Items -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Cart Item -->
            <div class="flex flex-col sm:flex-row items-center gap-4 bg-white p-4 rounded-lg shadow">
                <img src="https://via.placeholder.com/120"
                     class="w-28 h-28 object-cover rounded">

                <div class="flex-1 w-full">
                    <h3 class="font-semibold">Product Name</h3>
                    <p class="text-sm text-gray-500">₹1,499</p>

                    <!-- Quantity -->
                    <div class="flex items-center gap-3 mt-3">
                        <button class="border px-3 py-1 rounded">−</button>
                        <input type="text" value="1"
                               class="w-12 text-center border rounded">
                        <button class="border px-3 py-1 rounded">+</button>
                    </div>
                </div>

                <!-- Price & Remove -->
                <div class="text-center sm:text-right">
                    <p class="font-semibold">₹1,499</p>
                    <button class="text-red-500 text-sm mt-2">Remove</button>
                </div>
            </div>

            <!-- Cart Item -->
            <div class="flex flex-col sm:flex-row items-center gap-4 bg-white p-4 rounded-lg shadow">
                <img src="https://via.placeholder.com/120"
                     class="w-28 h-28 object-cover rounded">

                <div class="flex-1 w-full">
                    <h3 class="font-semibold">Another Product</h3>
                    <p class="text-sm text-gray-500">₹999</p>

                    <div class="flex items-center gap-3 mt-3">
                        <button class="border px-3 py-1 rounded">−</button>
                        <input type="text" value="2"
                               class="w-12 text-center border rounded">
                        <button class="border px-3 py-1 rounded">+</button>
                    </div>
                </div>

                <div class="text-center sm:text-right">
                    <p class="font-semibold">₹1,998</p>
                    <button class="text-red-500 text-sm mt-2">Remove</button>
                </div>
            </div>

        </div>

        <!-- RIGHT : Order Summary -->
        <div class="bg-white p-6 rounded-lg shadow h-fit">

            <h2 class="text-xl font-semibold mb-4">Order Summary</h2>

            <div class="space-y-3">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>₹3,497</span>
                </div>

                <div class="flex justify-between">
                    <span>Delivery</span>
                    <span class="text-green-600">Free</span>
                </div>

                <hr>

                <div class="flex justify-between font-semibold text-lg">
                    <span>Total</span>
                    <span>₹3,497</span>
                </div>
            </div>

            <a href="{{ route('checkout')}}"
               class="block text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg mt-6">
                Proceed to Checkout
            </a>

            <a href="/"
               class="block text-center border border-gray-300 py-3 rounded-lg mt-3">
                Continue Shopping
            </a>

        </div>

    </div>

</div>
 @endsection
