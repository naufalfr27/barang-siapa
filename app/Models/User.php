<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'profile_picture',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function sales()
    {
        return $this->hasMany(TransactionDetail::class, 'seller_id');
    }

    // Ambil semua review milik User ini (sebagai PENJUAL)
    public function reviewReceived()
    {
        return $this->hasManyThrough(
            Review::class,              // Model Tujuan (Review)
            TransactionDetail::class,   // Model Perantara (Detail Transaksi)
            'seller_id',                // FK di tabel Perantara (transaction_details.seller_id)
            'transaction_detail_id',    // FK di tabel Tujuan (reviews.transaction_detail_id)
            'id',                       // PK lokal (users.id)
            'id'                        // PK perantara (transaction_details.id)
        );
    }

    // Helper buat ngambil rata-rata rating (misal: 4.5)
    public function averageRating()
    {
        return $this->reviewReceived()->avg('rating') ?? 0; // Kalo ga ada review, balikin 0
    }

    // Helper buat ngambil jumlah review (misal: 10 ulasan)
    public function reviewCount()
    {
        return $this->reviewReceived()->count();
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
}
