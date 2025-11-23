<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_amount',
        'payment_status',
        'midtrans_transaction_id',
        'payment_token',
        'payment_method',
        'transaction_hash',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactionDetails() 
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
