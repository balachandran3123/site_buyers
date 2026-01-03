<div>
    {{-- Do your work, then step back. --}}
    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-2xl font-bold mb-8">Shop by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($category as $cat)
                <div class="bg-white rounded-2xl shadow hover:shadow-lg p-6 text-center cursor-pointer">
                    <div class="text-4xl mb-3">📦</div>
                    <h3 class="font-semibold">{{ $cat->name }}</h3>
                </div>
            @endforeach
        </div>
    </section>
</div>
