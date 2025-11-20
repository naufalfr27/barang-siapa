<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'approved')->with('productImages')->get();
        
        return view('welcome', compact('products'));
    }

    public function search(Request $request)
    {
        $query = $request->input('search');

        if(!$query){
            return redirect()->route('home');
        }

        // kurung logika OR-nya di dalam function($q)
        // Bacanya: "Cari yang Approved DAN (Namanya mirip ATAU Deskripsinya mirip)"
        $products = Product::where('status', 'approved')
                            ->where(function($q) use ($query) {
                                $q->where('name', 'LIKE', "%{$query}%")
                                ->orWhere('description', 'LIKE', "%{$query}%");
                            })
                            ->with('productImages')
                            ->get();
           

        return view('welcome', compact('products'));
    }

    public function filterCategory(Request $request)
    {
        $products = Product::where('status', 'approved');

        if($request->has('category') && $request->category != null) {
            $categorySlug = $request->category;
            
            // Cari produk yang punya relasi kategori dengan slug tersebut
            $products->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $products = $products->with('productImages')->latest()->get();

        return view('welcome', compact('products'));
    }
}
