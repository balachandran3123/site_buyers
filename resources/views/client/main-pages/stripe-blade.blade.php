 @extends('/client/layout') 

@section('content') 
<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="bg-white p-8 rounded-lg shadow max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4 text-center">Online Payment</h2>

        <div class="flex justify-between mb-4">
            <span>Product</span>
            <span>₹1,499</span>
        </div>

        <div class="flex justify-between mb-4 font-semibold">
            <span>Total</span>
            <span>₹1,499</span>
        </div>

        <form action="" method="POST"> 
            {{-- {{ route('stripe.session') }} --}}
            @csrf
            <button
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-medium">
                Pay with Stripe
            </button>
        </form>

        <p class="text-xs text-gray-500 text-center mt-4">
            Secure payment powered by Stripe
        </p>
    </div>

</div>
 @endsection
