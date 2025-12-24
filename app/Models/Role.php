<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
    ];
    protected $visible = [
        'id',
        'name',
    ];

    public static function getByName(string $roleName): self
    {
        return self::where('name', $roleName)->firstOrFail();
    }
}
