<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

use App\Models\Category;

use App\Models\Order;


class AdminController extends Controller
{

    public function addcategory()
    {
        return view('admin.addcategory');
    }

    public function postaddcategory(Request $request)
    {
        $category = new Category();

        $category->category = $request->category;

        $category->save();

        return redirect()->back();
    }

    public function viewcategory()
    {
        $category = Category::all();

        return view('admin.viewcategory',compact('category'));
    }

    public function categorydelete($id)
    {
        $category = Category::find($id);

        $category->delete();

        return redirect()->back()->with('message','deleted successfully');
    }

    public function categoryupdate($id)
    {
        $category = Category::find($id);

        return view('admin.categoryupdate',compact('category'));
    }

    public function postupdatecategory(Request $request ,$id)
    {
        $category = Category::find($id);

        $category->category = $request->category;

        $category->save();

        return redirect()->back()->with('success','Category Update successfully');

    }

    public function addproduct()
    {
        $category = Category::all();

        return view('admin.addproduct',compact('category'));
    }

    public function postaddproduct(Request $request)
    {
        $product = new Product();

        $product->product_title = $request->product_title;

        $product->product_description = $request->product_description  ;

        $product->product_quantity = $request->product_quantity  ;

        $product->product_price = $request->product_price  ;

        if ($request->hasFile('product_image')) {
        $imageName = time().'.'.$request->product_image->extension();
        $request->product_image->move(public_path('products'), $imageName);
        $product->product_image = $imageName;
        }

        $product->product_category = $request->product_category  ;

        $product->save();

        return redirect()->back()->with('success','Product Add successfully');
    }

    public function viewproduct()
    {
        $products = Product::paginate(3);

        return view('admin.viewproduct',compact('products'));
    }

    public function deleteproduct($id)
    {
        $product = Product::find($id);

        $product->delete();

        return redirect()->back()->with('message','Product deleted Successfully');
    }

    public function updateproduct($id)
    {
        $product = Product::find($id);

        $category = Category::all();

        return view('admin.updateproduct',compact('product','category'));

    }

    public function  postupdateproduct(Request $request, $id)
    {
        $product = Product::find($id);

        $product->product_title = $request->product_title;

        $product->product_description = $request->product_description  ;

        $product->product_quantity = $request->product_quantity  ;

        $product->product_price = $request->product_price  ;

        if ($request->hasFile('product_image')) {
        $imageName = time().'.'.$request->product_image->extension();
        $request->product_image->move(public_path('products'), $imageName);
        $product->product_image = $imageName;
        }

        $product->product_category = $request->product_category  ;

        $product->save();

        return redirect()->back()->with('success','Product Updated successfully');
    }

    public function searchproduct(Request $request)
    {
        $products = Product::where('product_title','LIKE','%'.$request->search.'%')
        ->orwhere('product_description','LIKE','%'.$request->search.'%')
        ->orwhere('product_category','LIKE','%'.$request->search.'%')
        ->paginate(3);

        return view('admin.viewproduct',compact('products'));
    }

    public function vieworders()
    {
        $orders = Order::all();

        return view('admin.vieworders',compact('orders'));
    }

    public function change_status(Request $request, $id)
    {
        $order = Order::find($id);

        $order->status = $request->status;

        $order->save();

        return redirect()->back();
    }
}
