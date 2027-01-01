<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard for the logged-in user.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $stats = null;

        if ($user->hasRole(User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN)) {
            $stats = [
                'total' => User::count(),
                'super_admin' => User::where('role', User::ROLE_SUPER_ADMIN)->count(),
                'admin' => User::where('role', User::ROLE_ADMIN)->count(),
                'user' => User::where('role', User::ROLE_USER)->count(),
            ];
        }

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }
}
