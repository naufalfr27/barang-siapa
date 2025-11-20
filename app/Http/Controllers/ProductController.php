<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::all();

        return view("products.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'status' => 'pending',
        ]);

        if($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $path = $imageFile->store('products', options: 'public');
                ProductImage::create([
                    'product_id' => $product->id, 
                    'image_url'  => $path
                ]);
            }
        }

        return redirect()->route('home')->with('success','Produk berhasil di-upload! Admin akan meninjau produkmu.');
    }

    public function show(Product $product)
    {
        if ($product->status !== 'approved') {
            abort(404);
        }

        $product->load(['productImages', 'category', 'user']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::all();

        $product->load('productImages');

        $source = request()->query('source', 'seller'); // Tangkap sinyal source (default ke 'seller' kalo gak ada)

        return view('products.edit', compact('product', 'categories', 'source')); // Kirim variabel $source ke view
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'status' => 'pending', 
        ]);

        if($request->hasFile('images')) {

            foreach ($request->file('images') as $imageFile) {
                $path = $imageFile->store('products', options: 'public');
                ProductImage::create([
                    'product_id' => $product->id, 
                    'image_url'  => $path
                ]);
            }
        }

        $message = "Produk berhasil diupdate! Admin akan meninjau ulang produkmu.";

        if($request->input('source') === 'profile') {
           return redirect()->route('profile.edit')->with('success', $message);
        } else {
           return redirect()->route('seller.show', auth()->user())->with('success', $message);
        }
    }


    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Hapus gambar produk dari storage
        foreach ($product->productImages as $image) {
            Storage::disk('public')->delete($image->image_url);
            $image->delete();
        }

        $product->delete();

        return redirect()->route('home')->with('success','Produk berhasil dihapus.');
    }

    public function destroyImage(ProductImage $productImage)
    {
        $product = $productImage->product;

        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Hapus gambar dari storage
        Storage::disk('public')->delete($productImage->image_url);

        // Hapus record gambar dari database
        $productImage->delete();

        return back()->with('success', 'Gambar produk berhasil dihapus.');
    }
}
