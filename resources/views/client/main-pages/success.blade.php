 @extends('/client/layout') 

@section('content') 
<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen flex items-center justify-center bg-green-50">

    <div class="bg-white p-10 rounded-lg shadow text-center">
        <h2 class="text-3xl font-bold text-green-600 mb-4">Payment Successful 🎉</h2>
        <p class="mb-6">Your order has been placed successfully.</p>

        <a href="/" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
            Go to Home
        </a>
    </div>

</div>
 @endsection
