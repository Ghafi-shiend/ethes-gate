<?php

namespace App\Models;

// Import class yang dibutuhkan.
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'division',
        'division_id',
    ];

    /**
     * Kolom yang tidak ditampilkan ketika data pengguna diubah menjadi array atau JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mengatur tipe data beberapa kolom.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Menghubungkan pengguna dengan data divisinya.
     *
     * Satu pengguna hanya memiliki satu divisi.
     */
    public function divisionData(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
}