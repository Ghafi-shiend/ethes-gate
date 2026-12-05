<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi melalui proses mass assignment.
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Satu divisi dapat memiliki banyak pengguna.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}