<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CoreAuthController extends Controller
{
public const MODULES = [
    'dashboard' => 'Dashboard',
    'master_data' => 'Master Data',
    'schedule' => 'Schedule',
    'order' => 'Order',
    'sales' => 'Sales',
    'warehouse' => 'Warehouse',
    'finance' => 'Finance',
    'report_excel' => 'Report (Excel)',
    'administration' => 'Administration',
];

public function index(Request $request): View
{
    $users = User::query()
        ->with('roles')
        ->latest()
        ->paginate(20);

    $roles = Role::query()
        ->with('permissions')
        ->orderBy('name')
        ->get();

    $selectedRoleId = (int) ($request->input('role_id') ?: ($roles->first()?->id ?? 0));
    $selectedRole = $roles->firstWhere('id', $selectedRoleId) ?? $roles->first();

    $rolePermissionsMap = [];
    if ($selectedRole) {
        foreach ($selectedRole->permissions as $perm) {
            $rolePermissionsMap[$perm->module_key] = $perm;
        }
    }

    $logActionFilter = trim((string) $request->input('action_filter', ''));
    $recentLogs = AuditLog::query()
        ->with('user')
        ->when($logActionFilter !== '', fn ($q) => $q->where('action', 'ilike', '%' . $logActionFilter . '%'))
        ->latest()
        ->limit(25)
        ->get();

    $modules = self::MODULES;

    return view('modules.core-auth', compact(
        'users',
        'roles',
        'selectedRole',
        'rolePermissionsMap',
        'recentLogs',
        'modules',
        'logActionFilter'
    ));
}

public function storeUser(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:150', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
        'role_ids' => ['required', 'array', 'min:1'],
        'role_ids.*' => ['integer', 'exists:roles,id'],
    ]);

    DB::transaction(function () use ($validated) {
        $roleNames = Role::whereIn('id', $validated['role_ids'])->pluck('name')->values();
        $primaryRole = $roleNames->first() ?? 'sales';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $primaryRole,
        ]);

        $user->roles()->sync($validated['role_ids']);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'admin.user.created',
            'payload' => [
                'target_user_id' => $user->id,
                'email' => $user->email,
                'roles' => $roleNames->all(),
            ],
        ]);
    });

    return back()->with('status', 'Pengguna baru dan assignment UserRole berhasil disimpan.');
}

public function updateUserRoles(Request $request, User $user): RedirectResponse
{
    $validated = $request->validate([
        'role_ids' => ['required', 'array', 'min:1'],
        'role_ids.*' => ['integer', 'exists:roles,id'],
    ]);

    DB::transaction(function () use ($validated, $user) {
        $roleNames = Role::whereIn('id', $validated['role_ids'])->pluck('name')->values();
        $primaryRole = $roleNames->first() ?? $user->role;

        $user->update(['role' => $primaryRole]);
        $user->roles()->sync($validated['role_ids']);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'admin.user_role.updated',
            'payload' => [
                'target_user_id' => $user->id,
                'email' => $user->email,
                'roles' => $roleNames->all(),
            ],
        ]);
    });

    return back()->with('status', 'Role pengguna (#' . $user->id . ') berhasil diperbarui.');
}

public function storeRole(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:roles,name'],
        'description' => ['nullable', 'string', 'max:255'],
    ]);

    DB::transaction(function () use ($validated) {
        $role = Role::create([
            'name' => strtolower($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        foreach (array_keys(self::MODULES) as $moduleKey) {
            RolePermission::updateOrCreate(
                ['role_id' => $role->id, 'module_key' => $moduleKey],
                [
                    'can_view' => false,
                    'can_create' => false,
                    'can_update' => false,
                    'can_delete' => false,
                    'can_export' => false,
                ]
            );
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'admin.role.created',
            'payload' => [
                'role_id' => $role->id,
                'role_name' => $role->name,
            ],
        ]);
    });

    return back()->with('status', 'Role baru berhasil ditambahkan.');
}

public function updatePermissions(Request $request, Role $role): RedirectResponse
{
    $inputPerms = $request->input('permissions', []);

    DB::transaction(function () use ($role, $inputPerms) {
        foreach (array_keys(self::MODULES) as $moduleKey) {
            $row = is_array($inputPerms[$moduleKey] ?? null) ? $inputPerms[$moduleKey] : [];
            RolePermission::updateOrCreate(
                ['role_id' => $role->id, 'module_key' => $moduleKey],
                [
                    'can_view' => ! empty($row['view']),
                    'can_create' => ! empty($row['create']),
                    'can_update' => ! empty($row['update']),
                    'can_delete' => ! empty($row['delete']),
                    'can_export' => ! empty($row['export']),
                ]
            );
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'admin.role_permissions.updated',
            'payload' => [
                'role_id' => $role->id,
                'role_name' => $role->name,
            ],
        ]);
    });

    return redirect()
        ->route('modules.administration.index', ['role_id' => $role->id])
        ->with('status', 'Hak akses modul & aksi untuk role ' . $role->name . ' berhasil disimpan.');
}
}
