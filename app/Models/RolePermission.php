<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolePermission extends Model
{
protected $fillable = [
    "role_id",
    "module_key",
    "can_view",
    "can_create",
    "can_update",
    "can_delete",
    "can_export",
];

protected function casts(): array
{
    return [
        "can_view" => "boolean",
        "can_create" => "boolean",
        "can_update" => "boolean",
        "can_delete" => "boolean",
        "can_export" => "boolean",
    ];
}

public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}
}