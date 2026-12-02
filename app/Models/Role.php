<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
protected $fillable = [
    "name",
    "description",
];

public function users(): BelongsToMany
{
    return $this->belongsToMany(User::class, "user_role")->withTimestamps();
}

public function permissions(): HasMany
{
    return $this->hasMany(RolePermission::class);
}
}