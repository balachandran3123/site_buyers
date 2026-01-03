<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    <!-- Top header bar -->
    <header class="fixed top-0 left-0 right-0 bg-white shadow z-40 lg:ml-64">
        <div class="flex items-center justify-between px-4 py-3">

            <!-- Mobile sidebar button -->
            <button id="openSidebar" class="lg:hidden text-2xl text-gray-700">
                ☰
            </button>

            <!-- Search bar -->
            <div class="flex-1 px-4">
                <input
                    type="text"
                    placeholder="Search..."
                    class="w-full px-4 py-2 border rounded bg-gray-50 focus:ring focus:ring-blue-300"
                >
            </div>

            <!-- User Profile -->
            <div class="relative">
                <button id="profileBtn" class="flex items-center space-x-2">
                    <img src="https://ui-avatars.com/api/?name=Admin"
                         class="w-9 h-9 rounded-full border">

                    <span class="hidden sm:block font-medium">Admin User</span>
                </button>

                <!-- Dropdown menu -->
                <div id="profileMenu"
                     class="absolute right-0 mt-2 w-48 bg-white border rounded shadow hidden">
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">My Profile</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Settings</a>
                    <hr>
                    <a href="#" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>
                </div>
            </div>

        </div>
    </header>


    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 h-full w-64 bg-white shadow-lg transform -translate-x-full
               lg:translate-x-0 transition-transform duration-300 z-50">

        <div class="p-4 border-b flex justify-between items-center lg:block">
            <h2 class="font-bold text-xl">Admin Panel</h2>
            <button id="closeSidebar" class="lg:hidden text-2xl">✖</button>
        </div>

        <nav class="p-4 space-y-2">
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Dashboard</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Users</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Category</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Products</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Orders</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Customers</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Payment</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Settings</a>
        </nav>
    </aside>

    <!-- Overlay for mobile -->
    <div id="overlay"
         class="fixed inset-0 bg-black bg-opacity-40 hidden z-40 lg:hidden"></div>

    <!-- Main content -->
    <main class="lg:ml-64 px-6 pt-24">
        @yield('content')
    </main>


<script>
    // Sidebar
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const openBtn = document.getElementById("openSidebar");
    const closeBtn = document.getElementById("closeSidebar");

    openBtn?.addEventListener("click", () => {
        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
    });

    closeBtn?.addEventListener("click", () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    });

    overlay?.addEventListener("click", () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    });

    // Profile dropdown
    const profileBtn = document.getElementById("profileBtn");
    const profileMenu = document.getElementById("profileMenu");

    profileBtn.addEventListener("click", () => {
        profileMenu.classList.toggle("hidden");
    });

    // Close menu when clicking outside
    document.addEventListener("click", (e) => {
        if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
            profileMenu.classList.add("hidden");
        }
    });
</script>

</body>
</html>
