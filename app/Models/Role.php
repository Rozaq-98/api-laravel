<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const SUPER_ADMIN = 1;
    public const ADMIN = 2;
    public const STAFF = 3;

    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['id', 'name', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }
}
