    <!-- Header -->
    <header class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-2xl font-bold text-indigo-600">Bala</a>
            <nav class="hidden md:flex space-x-6 font-medium">
                <a href="{{ route('home')}}" class="hover:text-indigo-600">Home</a>
                <a href="{{ route('filter')}}" class="hover:text-indigo-600">Shop</a>
                <a href="{{ route('home')}}" class="hover:text-indigo-600">Categories</a>
                <a href="{{ route('contact')}}" class="hover:text-indigo-600">Contact</a>
            </nav>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-indigo-600">Login</a>

                {{-- cart details when hover y+then show --}}
                <!-- Cart Wrapper -->
                <div class="relative group">
                    <!-- Cart Icon -->
                    <button id="cartBtn" class="relative flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-700" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6M17 13l1.5 6M9 21h6" />
                        </svg>

                        <!-- Cart Count -->
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                            3
                        </span>
                    </button>

                    <!-- Cart Dropdown -->
                    <div id="cartDropdown"
                        class="absolute right-0 mt-3 w-80 bg-white border rounded-lg shadow-lg
                                opacity-0 invisible group-hover:opacity-100 group-hover:visible
                                transition-all duration-300 z-50">

                        <!-- Cart Header -->
                        <div class="p-4 border-b font-semibold">
                            Cart Items
                        </div>

                        <!-- Cart Items -->
                        <div class="max-h-64 overflow-y-auto divide-y">
                            <!-- Item -->
                            <div class="flex p-4 gap-3">
                                <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded">
                                <div class="flex-1">
                                    <p class="text-sm font-medium">Product Name</p>
                                    <p class="text-xs text-gray-500">Qty: 1</p>
                                </div>
                                <p class="text-sm font-semibold">₹499</p>
                            </div>

                            <div class="flex p-4 gap-3">
                                <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded">
                                <div class="flex-1">
                                    <p class="text-sm font-medium">Another Product</p>
                                    <p class="text-xs text-gray-500">Qty: 2</p>
                                </div>
                                <p class="text-sm font-semibold">₹999</p>
                            </div>
                        </div>

                        <!-- Cart Footer -->
                        <div class="p-4 border-t">
                            <div class="flex justify-between mb-3">
                                <span class="font-medium">Total</span>
                                <span class="font-semibold">₹1498</span>
                            </div>

                            <a href="{{ route('cart')}}"
                                class="block text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                                View Cart
                            </a>
                        </div>
                    </div>
                </div>

                {{-- cart details --}}
            </div>
        </div>
    </header>
    <script>
        const cartBtn = document.getElementById('cartBtn');
        const cartDropdown = document.getElementById('cartDropdown');

        cartBtn.addEventListener('click', () => {
            cartDropdown.classList.toggle('opacity-0');
            cartDropdown.classList.toggle('invisible');
        });
    </script>
