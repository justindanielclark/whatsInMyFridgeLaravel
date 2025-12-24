<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Store extends Model
{
    use HasUuid;

    protected $fillable = [
        'owner_id',
        'name',
    ];
    protected $visible = [
        'id',
        'owner_id',
        'name',
        'created_at',
        'updated_at'
    ];
    protected $hidden = [
        'connection',
        'table',
        'primaryKey',
    ];


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
