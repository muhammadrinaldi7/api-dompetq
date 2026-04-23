<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'amount',
        'type',
        'transaction_date',
        'description',
    ];

    // Casts berguna untuk memastikan tipe data saat diambil dari DB
    protected $casts = [
        'amount' => 'float',
        'transaction_date' => 'date',
    ];

    // Relasi: Transaksi ini milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Transaksi ini bagian dari 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
