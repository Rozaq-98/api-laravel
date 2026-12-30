<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = ['code', 'name', 'address'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_cabang', 'id');
    }
    public function offices(): HasMany
    {
        return $this->hasMany(Office::class, 'branch_id', 'id');
    }
}
