 @extends('/client/layout') 

 @section('content')
<div class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="bg-blue-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold">Contact Us</h1>
            <p class="mt-2 text-blue-100">
                We’d love to hear from you. Get in touch with us!
            </p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- Contact Form -->
        <div class="bg-white p-8 rounded-lg shadow">
            <h2 class="text-2xl font-semibold mb-6">Send Us a Message</h2>

            <form method="POST" action="#">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Full Name</label>
                    <input type="text" placeholder="Enter your name"
                           class="w-full border rounded px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Email Address</label>
                    <input type="email" placeholder="Enter your email"
                           class="w-full border rounded px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Mobile Number</label>
                    <input type="text" placeholder="Enter your mobile number"
                           class="w-full border rounded px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Message</label>
                    <textarea rows="4" placeholder="Write your message"
                              class="w-full border rounded px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="space-y-6">

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">📍 Our Address</h3>
                <p class="text-gray-600">
                    123, Main Road,<br>
                    Chennai, Tamil Nadu – 600001
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">📞 Phone</h3>
                <p class="text-gray-600">+91 98765 43210</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">✉ Email</h3>
                <p class="text-gray-600">support@myshop.com</p>
            </div>

            <!-- Map -->
            <div class="bg-white p-4 rounded-lg shadow">
                <iframe
                    class="w-full h-64 rounded"
                    src="https://maps.google.com/maps?q=chennai&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    loading="lazy">
                </iframe>
            </div>

        </div>
    </div>

</div>
@endsection
