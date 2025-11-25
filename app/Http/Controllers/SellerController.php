<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function show(User $user)
    {
        /**
         * Ambil produk jualan si user ini (yang statusnya approved ATAU pending kalo dia owner)         
         * Kita pakai 'load' untuk eager loading relasi products        
         * Tapi kita filter: Orang lain cuma boleh liat yang 'approved'.        
         * Pemilik boleh liat semua (termasuk 'pending'/'rejected').
         */
        $isOwner = auth()->id() == $user->id;

        $user->load(['products' => function ($query) use ($isOwner) {
            if (!$isOwner) {
                $query->where('status', 'approved');
            }
            $query->latest()->with('productImages');            
        }]);

        $reviews = $user->reviewReceived()
                        ->with('transactionDetail.transaction.user')
                        ->latest()
                        ->get();

        return view('seller.show', compact('user', 'isOwner', 'reviews'));
    }
}
