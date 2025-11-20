<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'pending')->with('productImages')->get();

        return view('admin.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['productImages', 'category', 'user']);

        return view('admin.products.show', compact('product'));
    }

    public function approve(Product $product)
    {
        // biasa nya pakai $id tapi karena route model binding maka bisa langsung Product $product
        /**
         * kalo pakai $id
         * $product = Product::findOrFail($id);
         */
        $product->status = 'approved';
        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Product approved successfully.') ;
    }

    public function reject(Product $product)
    {
        $product->status = 'rejected';
        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Product rejected successfully.');
    }
}
