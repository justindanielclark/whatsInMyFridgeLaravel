<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{

    protected $fillable = [
        'store_id',
        'user_id',
        'role_id',
    ];
    protected $visible = [
        'store_id',
        'user_id',
        'role_id',
    ];
}
