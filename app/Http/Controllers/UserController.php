<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Product;

use App\Models\ProductCart;

use App\Models\Order;

class UserController extends Controller
{
    public function index()
    {
        if(Auth::check() && Auth::user()->user_type=="user")
        {
            return view('dashboard');
        }
        else if(Auth::check() && Auth::user()->user_type=="admin")
        {
            return view('admin.maindesign');
        }
    }

    public function home()
    {
        if(Auth::check())
        {
            $count = ProductCart::where('user_id', Auth::id())->count();
        }
        else
        {
            $count = '';
        }

        $product = Product::latest()->take(2)->get();

        return view('index',compact('product','count'));
    }

    public function product_details($id)
    {
        if(Auth::check())
        {
            $count = ProductCart::where('user_id', Auth::id())->count();
        }
        else
        {
            $count = '';
        }

        $product = Product::find($id);

        return view('product_details',compact('product', 'count'));

    }

    public function viewallproducts()
    {
        if(Auth::check())
        {
            $count = ProductCart::where('user_id', Auth::id())->count();
        }
        else
        {
            $count = '';
        }

        $product = Product::all();

        return view('viewallproducts',compact('product','count'));
    }

    public function add_to_cart($id)
    {
        $product = Product::find($id);

        $product_cart = new ProductCart();

        $product_cart->user_id = Auth::id();

        $product_cart->product_id = $product->id;

        $product_cart->save();

        return redirect()->back()->with('message','Successfully added to the cart');
    }

    public function cartproducts()
    {
        if(Auth::check())
        {
            $count = ProductCart::where('user_id', Auth::id())->count();

            $cart = ProductCart::where('user_id', Auth::id())->get();
        }
        else
        {
            $count = '';
        }

        return view('viewcartproducts',compact('count','cart'));


    }

    public function removecartproduct($id)
    {
        $cart_product = ProductCart::find($id);

        $cart_product->delete();

        return redirect()->back()->with('success','Product Removed From Cart Successfully.');
    }

    public function confirm_order(Request $request)
    {
        $cart_user_id  = ProductCart::where('user_id', Auth::id())->get();

        $address = $request->receiver_address;

        $phone =  $request->receiver_phone;

        foreach ($cart_user_id as $cart_product) {

        $order = new Order();

        $order->receiver_address = $address;

        $order->receiver_phone = $phone;

        $order->user_id =Auth::id();

        $order->product_id = $cart_product->product_id;

        $order->save();

        }

        $cart = ProductCart::where('user_id',Auth::id())->get();

        foreach ($cart as $cart) {

            $cart_id = ProductCart::find($cart->id());

            $cart_id->delete();
        }

        return redirect()->back()->with('message','Order Confirmed Successfully');


    }

    public function myorders()
    {
        $orders = Order::where('user_id',Auth::id())->get();

        return view('viewmyorders',compact('orders'));
    }


}
