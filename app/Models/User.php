<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name','email','password','phone','address','is_admin'];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array {
        return [
            'is_admin'          => 'boolean',
            'email_verified_at' => 'datetime',
            // PAS de cast 'hashed' ici → on utilise Hash::make() dans le seeder
        ];
    }

    public function isAdmin(): bool { return (bool) $this->is_admin; }

    public function orders() { return $this->hasMany(Order::class); }
}
