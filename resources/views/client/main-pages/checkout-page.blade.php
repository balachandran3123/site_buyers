 @extends('/client/layout') 

@section('content') 
 <script src="https://cdn.tailwindcss.com"></script>
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- LEFT : Billing Details -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Billing Details</h2>

            <form>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="text" placeholder="First Name"
                           class="border p-3 rounded w-full">
                    <input type="text" placeholder="Last Name"
                           class="border p-3 rounded w-full">
                </div>

                <input type="text" placeholder="Mobile Number"
                       class="border p-3 rounded w-full mt-4">

                <input type="email" placeholder="Email Address"
                       class="border p-3 rounded w-full mt-4">

                <textarea placeholder="Shipping Address"
                          class="border p-3 rounded w-full mt-4" rows="3"></textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <input type="text" placeholder="City"
                           class="border p-3 rounded w-full">
                    <input type="text" placeholder="Pincode"
                           class="border p-3 rounded w-full">
                </div>
            </form>
        </div>

        <!-- RIGHT : Order Summary -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Order Summary</h2>

            <div class="divide-y">

                <div class="flex justify-between py-3">
                    <span>Product Name</span>
                    <span>₹1,499</span>
                </div>

                <div class="flex justify-between py-3">
                    <span>Delivery</span>
                    <span class="text-green-600">Free</span>
                </div>

                <div class="flex justify-between py-3 font-semibold">
                    <span>Total</span>
                    <span>₹1,499</span>
                </div>

            </div>

            <!-- Payment -->
            <div class="mt-6">
                <h3 class="font-medium mb-2">Payment Method</h3>

                <label class="flex items-center gap-2 mb-2">
                    <input type="radio" name="payment" checked>
                    Cash on Delivery
                </label>

                <label class="flex items-center gap-2">
                    <input type="radio" name="payment">
                    Online Payment
                </label>
            </div>

            <button
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg mt-6 font-medium">
                Place Order
            </button>
        </div>

    </div>

</div>
 @endsection
