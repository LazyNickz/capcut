<?php

namespace App\Http\Controllers;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    /**
     * Display all admins
     */
    public function index()
    {
        $admins = Admin::orderBy('name')->paginate(20);
        return view('admins.index', compact('admins'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $roles = AdminRole::cases();
        return view('admins.create', compact('roles'));
    }

    /**
     * Store new admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:admins,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(AdminRole::class)],
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'is_active' => true,
        ]);

        ActivityLog::log(
            'admin.created',
            "Admin {$admin->name} created with role {$admin->role->label()}",
            $admin
        );

        return redirect()->route('admins.index')
            ->with('success', 'Admin created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(Admin $admin)
    {
        $roles = AdminRole::cases();
        return view('admins.edit', compact('admin', 'roles'));
    }

    /**
     * Update admin
     */
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('admins')->ignore($admin->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(AdminRole::class)],
            'is_active' => ['boolean'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $admin->update($data);

        ActivityLog::log(
            'admin.updated',
            "Admin {$admin->name} updated",
            $admin
        );

        return redirect()->route('admins.index')
            ->with('success', 'Admin updated successfully.');
    }

    /**
     * Toggle admin active status
     */
    public function toggleActive(Admin $admin)
    {
        // Prevent self-deactivation
        if ($admin->id === auth()->guard('admin')->id()) {
            return back()->with('error', 'You cannot deactivate yourself.');
        }

        $admin->update(['is_active' => !$admin->is_active]);

        $status = $admin->is_active ? 'activated' : 'deactivated';

        ActivityLog::log(
            "admin.{$status}",
            "Admin {$admin->name} {$status}",
            $admin
        );

        return back()->with('success', "Admin {$status} successfully.");
    }

    /**
     * Show activity logs
     */
    public function logs(Request $request)
    {
        $query = ActivityLog::query()
            ->with('admin')
            ->orderBy('created_at', 'desc');

        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }

        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        $logs = $query->paginate(50);
        $admins = Admin::orderBy('name')->get();

        return view('admins.logs', compact('logs', 'admins'));
    }
}
