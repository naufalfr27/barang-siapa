<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, TransactionDetail $detail)
    {
        // 1. CEK KEPEMILIKAN: Pastikan yang mau ngerating adalah pembeli asli barang ini
        if ($detail->transaction->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. CEK STATUS TRANSAKSI: Pastikan transaksi sudah LUNAS (Settlement)
        if ($detail->transaction->payment_status !== 'settlement') {
            return redirect()->back()->with('error', 'Transaksi belum selesai, tidak bisa memberi rating.');
        }

        // 3. CEK DUPLIKASI (Review Ganda): Kita cek lewat relasi: Apakah detail transaksi ini sudah punya review?
        if ($detail->review) {
            return redirect()->back()->with('error', 'Anda sudah memberikan review untuk barang ini!');
        }

        // 4. VALIDASI INPUT
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // 5. SIMPAN REVIEW
        Review::create([
            'transaction_detail_id' => $detail->id, // Pake ID dari Route Model Binding
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
