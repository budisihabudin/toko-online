<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Model_user extends Authenticatable
{
    use Notifiable;

    // Tabel yang digunakan
    protected $table = 'users'; 

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan ketika diambil
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting kolom tertentu
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
