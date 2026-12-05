<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Services\PrivilegeCatalog;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('manage-users');

        $users = User::with(['department', 'roles', 'permissions'])->paginate(20);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('manage-users');

        $departments = Department::where('is_active', true)->get();
        $roles = Role::orderBy('name')->get();
        $privilegeGroups = PrivilegeCatalog::groups();
        $roleDefaults = PrivilegeCatalog::roleDefaults();
        $selectedPermissions = old('permissions_configured') ? old('permissions', []) : [];

        return view('users.create', compact(
            'departments',
            'roles',
            'privilegeGroups',
            'roleDefaults',
            'selectedPermissions'
        ));
    }

    public function store(Request $request)
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('manage-users');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'department_id' => 'required|exists:departments,id',
            'role' => 'required|exists:roles,name',
            'phone' => 'nullable|string|max:20',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $hasCustomPermissions = $request->boolean('permissions_configured') || $request->has('permissions');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'department_id' => $request->department_id,
            'is_active' => true,
            'has_custom_permissions' => $hasCustomPermissions,
            'phone' => $request->phone,
        ]);
        $user->assignRole($request->role);

        if ($hasCustomPermissions) {
            $user->syncPermissions($request->input('permissions', []));
        }

        return redirect()->route('users.index')->with('success', 'User created successfully with assigned role and privileges.');
    }

    public function show(User $user)
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('manage-users');

        $user->load(['department', 'roles', 'permissions']);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('edit-users');

        $departments = Department::where('is_active', true)->get();
        $roles = Role::orderBy('name')->get();
        $privilegeGroups = PrivilegeCatalog::groups();
        $roleDefaults = PrivilegeCatalog::roleDefaults();

        if (old('permissions_configured')) {
            $selectedPermissions = old('permissions', []);
        } elseif ($user->has_custom_permissions) {
            $selectedPermissions = $user->getDirectPermissions()->pluck('name')->all();
        } else {
            $selectedPermissions = $user->getAllPermissions()->pluck('name')->all();
        }

        return view('users.edit', compact(
            'user',
            'departments',
            'roles',
            'privilegeGroups',
            'roleDefaults',
            'selectedPermissions'
        ));
    }

    public function update(Request $request, User $user)
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('edit-users');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'department_id' => 'required|exists:departments,id',
            'role' => 'required|exists:roles,name',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'phone' => $request->phone,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $hasCustomPermissions = $request->boolean('permissions_configured') || $request->has('permissions');
        if ($hasCustomPermissions) {
            $updateData['has_custom_permissions'] = true;
        }

        $user->update($updateData);
        $user->syncRoles([$request->role]);

        if ($hasCustomPermissions) {
            $user->syncPermissions($request->input('permissions', []));
        }

        return redirect()->route('users.index')->with('success', 'User and privileges updated.');
    }

    public function destroy(User $user)
    {
        PrivilegeCatalog::ensureReady();
        $this->authorizeUserManagement('delete-users');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted.');
    }

    private function authorizeUserManagement(string $granularPermission): void
    {
        $authUser = auth()->user();
        abort_unless(
            $authUser && $authUser->canPerformAction($granularPermission, 'manage-users', 'admin'),
            403,
            'Unauthorized to perform this user management action.'
        );
    }
}
