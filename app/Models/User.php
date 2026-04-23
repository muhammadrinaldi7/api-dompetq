<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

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
    // Tambahkan method relasi ini di file app/Models/User.php
    public function categories()
    {
        // 'hasMany' berarti 1 User punya banyak Categories
        return $this->hasMany(Category::class);
    }

    public function transactions()
    {
        // 'hasMany' berarti 1 User punya banyak Transactions
        return $this->hasMany(Transaction::class);
    }
    protected static function booted()
    {
        static::created(function ($user) {
            // Daftar kategori default
            $defaultCategories = [
                ['name' => 'Gaji', 'type' => 'income', 'icon' => 'money'],
                ['name' => 'Makanan', 'type' => 'expense', 'icon' => 'cutlery'],
                ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'car'],
                ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'gamepad'],
            ];

            // Loop dan buat kategori untuk user ini
            foreach ($defaultCategories as $category) {
                $user->categories()->create($category);
            }
        });
    }
}
