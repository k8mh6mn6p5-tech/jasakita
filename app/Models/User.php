<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    const ROLES = ['customer' => 'Pencari jasa', 'worker' => 'Pekerja', 'admin' => 'Admin'];

    protected $fillable = ['name', 'role', 'email', 'password', 'phone', 'photo'];

    protected $hidden = ['password', 'remember_token', 'phone', 'email'];

    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function profile()
    {
        return $this->hasOne(WorkerProfile::class);
    }

    public function masked()
    {
        $parts = preg_split('/\s+/u', $this->name);

        return $parts[0].(count($parts) > 1 ? ' '.mb_substr(end($parts), 0, 1).'.' : '');
    }
}
