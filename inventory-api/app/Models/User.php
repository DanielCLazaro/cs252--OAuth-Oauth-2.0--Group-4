<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
// use App\Models\Inventory; // Uncomment if exists

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        // 'remember_token', // remove if column doesn't exist
    ];

    protected $casts = [
        // 'email_verified_at' => 'datetime', // remove if column doesn't exist
    ];

    // Optional: Only if inventories table has user_id
    public function inventories()
    {
        return $this->hasMany(\App\Models\Inventory::class);
    }
}