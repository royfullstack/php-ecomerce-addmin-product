<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index()
    {
        if (Auth::check() && Auth::user()->user_type == 'user') {
            return view('dashboard');
        } else if (Auth::check() && Auth::user()->user_type == 'admin') {
            return view('admin.dashboard');
        }
    }
    public function home()
    {

        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }


        $products = Product::latest()->take(2)->get();

        return view('index', compact('products', 'count'));
    }
    public function productDetails(int $id)
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }

        $product = Product::findOrFail($id);
        return view('productdetails', compact('product', 'count'));
    }

    public function allProducts()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }

        $products = Product::all();

        return view('allproducts', compact('products', 'count'));
    }


    public function addToCart(int $id)
    {
        $product = Product::findOrFail($id);
        $product_cart = new ProductCart();

        $product_cart->user_id = Auth::id();
        $product_cart->product_id = $product->id;

        $product_cart->save();


        return redirect()->back()->with('cart_message', 'added to the cart');
    }
    public function cartProducts()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
            $cart = ProductCart::where('user_id', Auth::id())->get();
        } else {
            $count = '';
        }

        return view('viewcartproducts', compact('count', 'cart'));
    }


    public function removeCartProducts(int $id)
    {
        ProductCart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back();
    }
    public function confirmOrder(Request $request)
    {
        $cart_products = ProductCart::where('user_id', Auth::id())->get();

        foreach ($cart_products as $cart_product) {

            $order = new Order();

            $order->receiver_address = $request->receiver_address;
            $order->receiver_phone = $request->receiver_phone;
            $order->user_id = Auth::id();
            $order->product_id = $cart_product->product_id;

            $order->save();
        }

        // Clear cart after order confirmation
        ProductCart::where('user_id', Auth::id())->delete();

        return redirect()->back()->with('confirm_order', 'Order Confirmed Successfully');
    }
}
