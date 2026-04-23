<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'icon',
    ];

    // Relasi: Kategori ini milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: 1 Kategori punya banyak Transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
