<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function callback()
    {
        // 1. Set Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // 2. Buat Instance Notification
        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            return response(['message' => 'Notification Error: ' . $e->getMessage()], 500);
        }

        // 3. Ambil data penting dari notifikasi Midtrans
        $status = $notification->transaction_status;
        $type = $notification->payment_type;
        $fraud = $notification->fraud_status;
        $orderId = $notification->order_id; // Ini adalah invoice_number kita

        // 4. Cari Transaksi di Database
        $transaction = Transaction::where('invoice_number', $orderId)->first();

        if (!$transaction) {
            return response(['message' => 'Transaction not found'], 404);
        }

        // 5. Handle Status Pembayaran
        if ($status == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $transaction->payment_status = 'pending';
                } else {
                    $transaction->payment_status = 'settlement'; // Lunas
                }
            }
        } elseif ($status == 'settlement') {
            $transaction->payment_status = 'settlement'; // Lunas
        } elseif ($status == 'pending') {
            $transaction->payment_status = 'pending';
        } elseif ($status == 'deny' || $status == 'expire' || $status == 'cancel') {
            $transaction->payment_status = 'failed'; // Gagal
        }

        // 6. Simpan Status Transaksi
        $transaction->save();

        // 7. UPDATE STATUS BARANG JADI 'SOLD' (PENTING!)
        // Jika pembayaran berhasil (settlement), tandai barang terjual
        if ($transaction->payment_status == 'settlement') {
            foreach ($transaction->transactionDetails as $detail) {
                $product = $detail->product;
                if ($product) {
                    $product->update(['status' => 'sold']);
                }
            }
        }

        return response(['message' => 'Callback received successfully']);
    }
}
