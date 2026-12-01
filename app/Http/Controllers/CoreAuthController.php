<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\View\View;

class CoreAuthController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->latest()
            ->paginate(20);

        $recentLogs = AuditLog::query()
            ->with("user")
            ->latest()
            ->limit(25)
            ->get();

        return view("modules.core-auth", compact(
            "users",
            "recentLogs"
        ));
    }
}
