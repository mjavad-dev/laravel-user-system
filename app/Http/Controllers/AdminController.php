<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Admin dashboard with aggregated stats.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'admins'      => User::where('role', 'admin')->count(),
            'verified'    => User::whereNotNull('email_verified_at')->count(),
            'recent'      => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Paginated, searchable user list.
     */
    public function users(Request $request): View
    {
        $users = User::query()
            ->when(
                $request->search,
                fn ($q, $search) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
            )
            ->when(
                $request->role,
                fn ($q, $role) => $q->where('role', $role)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();   // keep search/filter params in pagination links

        return view('admin.users', compact('users'));
    }

    /**
     * Change a user's role.
     * Prevents an admin from demoting themselves.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return back()->with('error', 'نمی توانید نقش خودتان را تغییر دهید');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', 'نقش کاربر با موفقیت تغییر کرد');
    }
}
