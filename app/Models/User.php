<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(["name", "email", "password", "role"])]
#[Hidden(["password", "remember_token"])]
class User extends Authenticatable
{
/** @use HasFactory<\Database\Factories\UserFactory> */
use HasFactory, Notifiable;

public function roles(): BelongsToMany
{
    return $this->belongsToMany(Role::class, "user_role")->withTimestamps();
}

public function hasRole(string ...$roles): bool
{
    if (in_array($this->role, $roles, true)) {
        return true;
    }

    return $this->roles()->whereIn("name", $roles)->exists();
}

public function hasModuleAction(string $moduleKey, string $action = "view"): bool
{
    if ($this->hasRole("admin")) {
        return true;
    }

    $columnMap = [
        "view" => "can_view",
        "create" => "can_create",
        "update" => "can_update",
        "delete" => "can_delete",
        "export" => "can_export",
    ];

    $col = $columnMap[$action] ?? "can_view";

    $roleIds = $this->roles()->pluck("roles.id")->all();
    if (empty($roleIds) && $this->role) {
        $fallbackId = Role::where("name", $this->role)->value("id");
        if ($fallbackId) {
            $roleIds = [$fallbackId];
        }
    }

    if (empty($roleIds)) {
        return false;
    }

    return \Illuminate\Support\Facades\DB::table("role_permissions")
        ->whereIn("role_id", $roleIds)
        ->where("module_key", $moduleKey)
        ->where($col, true)
        ->exists();
}

protected function casts(): array
{
    return [
        "email_verified_at" => "datetime",
        "password" => "hashed",
    ];
}
}