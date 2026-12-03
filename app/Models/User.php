<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['name', 'email', 'phone', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}
