<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config ;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function process()
    {
        $user = Auth::user();
        $carts = $user->carts()->with('product')->get();

        // 1. Cek apakah keranjang kosong?
        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
        }

        // 2. Hitung Total Harga
        $totalAmount = 0;
        foreach ($carts as $cart) {
            $totalAmount += $cart->product->price;
        }

        // Mulai Proses Transaksi (Database & Midtrans)
        try {
            // DB::transaction akan otomatis ROLLBACK (batalin semua) kalau ada error di dalamnya
            $transaction = DB::transaction(function () use ($user, $carts, $totalAmount) {
                
                // A. Buat Transaksi Utama (Invoice)
                // 'transaction_hash' dibiarkan null dulu (fitur blockchain nanti)
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'invoice_number' => 'INV-' . time() . '-' . mt_rand(100, 999),
                    'total_amount' => $totalAmount,
                    'payment_status' => 'pending',
                ]);

                // B. Masukkan Detail Barang (Pindahkan dari Cart ke TransactionDetail)
                foreach ($carts as $cart) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $cart->product_id,
                        'seller_id' => $cart->product->user_id, // PENTING: ID Penjual
                        'price' => $cart->product->price, // Harga saat beli (History harga)
                        'delivery_status' => 'processing',
                    ]);
                }

                // C. Hapus Keranjang (Karena sudah dipindahkan ke transaksi)
                $user->carts()->delete();

                // D. Konfigurasi Midtrans
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');
                Config::$isSanitized = config('midtrans.is_sanitized');
                Config::$is3ds = config('midtrans.is_3ds');

                // E. Siapkan Parameter untuk Midtrans
                $params = [
                    'transaction_details' => [
                        'order_id' => $transaction->invoice_number,
                        'gross_amount' => (int) $transaction->total_amount,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone_number ?? '08123456789', // Default kalo kosong
                    ],
                ];

                // F. Minta Snap Token ke Midtrans
                // Kalo ini gagal, dia bakal loncat ke 'catch', dan transaksi database dibatalkan
                $snapToken = Snap::getSnapToken($params);
                
                // Update token ke database
                $transaction->payment_token = $snapToken;
                $transaction->save();

                // Kembalikan objek transaksi biar bisa dipakai di luar closure
                return $transaction;
            });

        } catch (\Exception $e) {
            // Kalo ada error apapun (DB atau Midtrans), tangkap di sini
            return redirect()->back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }

        // Kalo sukses, arahkan user ke halaman pembayaran
        return redirect()->route('checkout.show', $transaction);
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('checkout.show', compact('transaction'));
    }
}
