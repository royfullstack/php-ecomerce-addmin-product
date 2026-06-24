<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <!-- session message -->
    @if(session('confirm_order'))

    <div class="mb-4 bg-green-100 border border-green-400 bg-white text-dark px-4 py-3 rounded relative">
        {{ session('confirm_order') }}
    </div>

    @endif




    <!-- Top Bar -->
    <div class="max-w-6xl mx-auto mt-6 flex justify-between items-center">
        <a href="{{ route('index') }}"
            class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800 transition">
            ← Back to Shop
        </a>

        <h1 class="text-2xl font-bold text-gray-800">My Shopping Cart</h1>
    </div>

    <!-- Cart Container -->
    <div class="max-w-6xl mx-auto mt-6 bg-white shadow-lg rounded-2xl overflow-hidden">

        <!-- Header -->
        <div class="grid grid-cols-12 bg-gray-900 text-white p-4 font-semibold">
            <div class="col-span-5">Product</div>
            <div class="col-span-3">Image</div>
            <div class="col-span-4">Price</div>
        </div>

        <!-- Items -->
        @forelse($cart as $cart_product)
        <div class="grid grid-cols-12 items-center border-b p-4 hover:bg-gray-50 transition">

            <!-- Title -->
            <div class="col-span-5 font-medium text-gray-800">
                {{ $cart_product->product->product_title ?? 'Product Not Found' }}
            </div>

            <!-- Image -->
            <div class="col-span-3">
                @if($cart_product->product)
                <img src="{{ asset('products/'.$cart_product->product->product_image) }}"
                    class="w-20 h-20 object-cover rounded-lg shadow">
                @endif
            </div>

            <!-- Price -->
            <div class="col-span-2 font-semibold text-green-600">
                ${{ $cart_product->product->product_price ?? 0 }}
            </div>

            <!-- Action -->
            <div class="col-span-2 text-right">
                <button class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600">
                    <a href="{{route('removecartproducts', $cart_product->id)}}"> Remove</a>
                </button>
            </div>

        </div>
        @empty
        <div class="p-10 text-center text-gray-500">
            🛒 Your cart is empty
        </div>
        @endforelse

    </div>
    <div class="max-w-md mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">
        <form action="{{route('confirm_order')}}" method="POST" class="space-y-4">
            @csrf

            <input
                type="text"
                name="receiver_address"
                placeholder="Enter Your Address"
                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-black"
                required>

            <input
                type="number"
                name="receiver_phone"
                placeholder="Enter Your Phone Number"
                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-black"
                required>

            <button
                type="submit"
                class="w-full bg-black text-white py-3 rounded-md hover:bg-gray-800 transition">
                confirm Order
            </button>
        </form>
    </div>
    
    <!-- Summary Card -->
    <div class="max-w-6xl mx-auto mt-6 bg-white p-6 rounded-2xl shadow-lg flex justify-between items-center">

        <div>
            <h2 class="text-lg font-semibold">Cart Summary</h2>
            <p class="text-gray-500">Review your items before checkout</p>
        </div>

        <div class="text-right">
            <p class="text-xl font-bold text-gray-800">
                Total: $
                {{
                $cart->sum(fn($item) => $item->product->product_price ?? 0)
            }}
            </p>

            <button class="mt-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Checkout
            </button>
        </div>

    </div>

</body>

</html>