<div>
    {{-- Success is as dangerous as failure. --}}
     <section class="bg-gray-100 py-16">
     <div class="max-w-7xl mx-auto px-4">
         <h2 class="text-2xl font-bold mb-8">Featured Products</h2>
         <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
             @foreach ($products as $product)
                 <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden">
                     <img src="{{('card-imgs/ovan.png')}}" class="w-full h-48 object-cover" alt="Product">
                     <div class="p-4">
                         <h3 class="font-semibold mb-1">{{$product->name}}</h3>
                         <p class="text-sm text-gray-500 mb-2">{{$product->description}}</p>
                         <div class="flex items-center justify-between">
                             <span class="font-bold text-indigo-600">₹ {{ $product->sale_price }}</span>
                             <a href="{{ route('details') }}"><button id="view"
                                 class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700">View</button></a>
                         </div>
                     </div>
                 </div>
             @endforeach
         </div>
     </div>
 </section>

</div>
