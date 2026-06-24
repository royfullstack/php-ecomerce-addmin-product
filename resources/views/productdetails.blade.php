 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>{{ $product->product_title }}</title>

     <script src="https://cdn.tailwindcss.com"></script>
 </head>

 <body class="bg-slate-100">

     @if(session('cart_message'))
     <div class="max-w-7xl mx-auto mt-5">
         <div class="bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded-lg">
             {{ session('cart_message') }}
         </div>
     </div>
     @endif



     <div class="max-w-7xl mx-auto px-4 py-10">

         <div class="py-7">
             <a href="{{ route('index') }}"
                 class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800 transition">
                 ← Back to Shop
             </a>
         </div>

         <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

             <div class="grid lg:grid-cols-2 gap-10 p-8">

                 <!-- Product Image -->
                 <div>

                     <div class="bg-slate-50 rounded-2xl p-6">
                         <img
                             src="{{ asset('products/'.$product->product_image) }}"
                             class="w-full h-[500px] object-contain hover:scale-105 transition duration-300">
                     </div>

                     <div class="flex gap-4 mt-5">
                         <img src="{{ asset('products/'.$product->product_image) }}"
                             class="w-24 h-24 border rounded-lg object-cover cursor-pointer hover:border-blue-500">

                         <img src="{{ asset('products/'.$product->product_image) }}"
                             class="w-24 h-24 border rounded-lg object-cover cursor-pointer hover:border-blue-500">

                         <img src="{{ asset('products/'.$product->product_image) }}"
                             class="w-24 h-24 border rounded-lg object-cover cursor-pointer hover:border-blue-500">
                     </div>

                 </div>

                 <!-- Product Details -->
                 <div>

                     <span class="bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm">
                         {{ $product->product_category }}
                     </span>

                     <h1 class="text-4xl font-bold mt-4 text-gray-800">
                         {{ $product->product_title }}
                     </h1>

                     <div class="flex items-center gap-2 mt-4">
                         <div class="text-yellow-500 text-xl">
                             ★★★★★
                         </div>
                         <span class="text-gray-500">
                             (124 Reviews)
                         </span>
                     </div>

                     <!-- Price -->
                     <div class="mt-6 flex items-center gap-4">

                         <span class="text-4xl font-bold text-red-600">
                             ৳{{ number_format($product->product_price,2) }}
                         </span>

                         <span class="line-through text-gray-400 text-xl">
                             ৳{{ number_format($product->product_price + 500,2) }}
                         </span>

                         <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                             20% OFF
                         </span>

                     </div>

                     <!-- Description -->
                     <div class="mt-6">
                         <h3 class="font-semibold text-lg mb-2">
                             Product Description
                         </h3>

                         <p class="text-gray-600 leading-8">
                             {{ $product->product_description }}
                         </p>
                     </div>

                     <!-- Stock -->
                     <div class="mt-6">
                         @if($product->product_quantity > 0)
                         <span class="text-green-600 font-semibold">
                             ✔ In Stock ({{ $product->product_quantity }})
                         </span>
                         @else
                         <span class="text-red-600 font-semibold">
                             Out Of Stock
                         </span>
                         @endif
                     </div>

                     <!-- Quantity -->
                     <div class="mt-6">
                         <label class="font-medium">
                             Quantity
                         </label>

                         <select class="w-32 mt-2 border rounded-lg p-3">
                             @for($i=1;$i<=10;$i++)
                                 <option>{{ $i }}</option>
                                 @endfor
                         </select>
                     </div>

                     <!-- Buttons -->
                     <div class="flex gap-4 mt-8">

                         <a href="{{ route('add_to_cart',$product->id) }}"
                             class="flex-1 text-center bg-yellow-400 hover:bg-yellow-500 py-4 rounded-xl font-bold transition">

                             Add To Cart
                         </a>

                         <button
                             class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl font-bold transition">

                             Buy Now
                         </button>

                     </div>

                     <!-- Features -->
                     <div class="grid grid-cols-2 gap-4 mt-8">

                         <div class="bg-slate-50 p-4 rounded-xl">
                             🚚 Free Delivery
                         </div>

                         <div class="bg-slate-50 p-4 rounded-xl">
                             🔄 Easy Return
                         </div>

                         <div class="bg-slate-50 p-4 rounded-xl">
                             💳 Secure Payment
                         </div>

                         <div class="bg-slate-50 p-4 rounded-xl">
                             🛡️ Warranty
                         </div>

                     </div>

                 </div>

             </div>

         </div>

     </div>

 </body>

 </html>