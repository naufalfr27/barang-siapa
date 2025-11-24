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
        $orderId = $notification->order_id; // Ini adalah invoice_number 

        // 4. Cari Transaksi di Database
        $transaction = Transaction::where('invoice_number', $orderId)->with('user')->first();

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

        // === LOGIKA BLOCKCHAIN DIMULAI DI SINI ===
        // hanya generate Hash kalau statusnya SUKSES (Settlement)
        // dan Hash-nya belum ada (biar gak berubah-ubah kalau notif masuk 2x)
        if($transaction->payment_status == 'settlement' && $transaction->transaction_hash == null){
            // A. Cari Hash Terakhir (Previous Hash)
            // cari transaksi SUKSES terakhir sebelum transaksi ini
            $lastTransaction = Transaction::where('id', '<', $transaction->id)
                                            ->where('payment_status', 'settlement')
                                            ->whereNotNull('transaction_hash')
                                            ->orderBy('id', 'desc')
                                            ->first();
            
            // B. Tentukan Previous Hash
            // Kalau gak ada transaksi sebelumnya, pakai "GENESIS_BLOCK" (Istilah blockchain untuk blok pertama)
            $prevHash = $lastTransaction ? $lastTransaction->transaction_hash : 'GENESIS_BLOCK';

            // C. Buat String Data
            // Gabungan dari: Previous Hash + Invoice + Total + Email User
            // Ini memastikan data saling terikat (Chaining)
            $dataString = $prevHash . $transaction->invoice_number . $transaction->total_amount . $transaction->user->email;

            // D. Generate Hash (SHA-256)
            $newHash = hash('sha256', $dataString);

            // E. Simpan ke Transaksi ini
            $transaction->transaction_hash = $newHash;
        }
        // === LOGIKA BLOCKCHAIN SELESAI ===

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
