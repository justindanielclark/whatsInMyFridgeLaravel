<?php

namespace App\Models;

use App\Models\Store;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasUuid;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    protected $visible = [
        'id',
        'name',
    ];
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function ownsStores($limit = 5, $offset = 0)
    {
        $query = $this->hasMany(Store::class, 'owner_id');

        return [
            'total' => $query->count(),
            'data' => $query->limit($limit)->offset($offset)->get()
        ];
    }
}
