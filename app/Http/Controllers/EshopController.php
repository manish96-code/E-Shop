<?php

namespace App\Http\Controllers;

use App\Models\Eshop;
use Illuminate\Http\Request;

class EshopController extends Controller
{
    public function homepage(){
        $products = Eshop::all();
        return view('home', compact('products'));
    }


    public function dashboardAdmin(){
        return view('admin/dashboard');
    }
    public function insertProduct(){
        return view('admin/insert_product');
    }
    public function stockProduct(){
        $stockProduct = Eshop::all();
        return view('admin/stock_product', compact('stockProduct'));
    }
    public function productView($id){
        $productView = Eshop::find($id);
        return view('admin/product_view', compact('productView'));
    }


    public function productDetails($id){
        $items = Eshop::find($id);
        $products = Eshop::where('product_category', '=', $items->product_category)->where('id', '!=', $items->id)->get();
        return view('product_details', compact('items', 'products'));
    }

    public function storeProduct(Request $request){
        $data = $request->validate([
            'product_name' => 'required|string',
            'product_description' => 'required|string',
            'product_category' => 'required|string',
            'deleted_price' => 'required|numeric',
            'product_price' => 'required|numeric',
            'product_image' => 'required|image|max:2048',
        ]); 

        if ($request->hasFile('product_image')) {
            $imagePath = $request->file('product_image')->store('product_images', 'public');
            $data['product_image'] = $imagePath;
        }
        Eshop::create($data);
        return redirect()->route('insert_product')->with('success', 'Product added successfully.');
    }

    public function deleteProduct($id){
        $dataDelete = Eshop::find($id);
        $dataDelete->delete();
        return redirect()->route('stock_product')->with('msgDelete', 'Product deleted');
    }
}
