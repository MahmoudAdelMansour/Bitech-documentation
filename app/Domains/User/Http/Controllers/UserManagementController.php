<?php

namespace App\Domains\User\Http\Controllers;

use App\Domains\User\Models\Admin;
use App\Domains\User\Models\Developer;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'clients');

        $users = [];
        $admins = [];
        $developers = [];

        // Load data based on active tab
        switch($activeTab) {
            case 'clients':
                $users = User::with(['roles', 'permissions'])->get();
                break;
            case 'admins':
                $admins = Admin::with(['roles', 'permissions'])->get();
                break;
            case 'developers':
                $developers = Developer::with(['roles', 'permissions'])->get();
                break;
            default:
                // Load all for initial view
                $users = User::with(['roles', 'permissions'])->get();
                $admins = Admin::with(['roles', 'permissions'])->get();
                $developers = Developer::with(['roles', 'permissions'])->get();
        }

        $roles = Role::all();
        $permissions = Permission::all();

        return view('management.index', compact('users', 'admins', 'developers', 'roles', 'permissions', 'activeTab'));
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'user_type' => 'required|in:user,admin,developer',
            'user_id' => 'required|integer',
            'role_id' => 'required|exists:roles,id'
        ]);

        $modelClass = $this->getModelClass($request->user_type);
        $user = $modelClass::findOrFail($request->user_id);
        $role = Role::findOrFail($request->role_id);

        $user->assignRole($role);

        return redirect()->back()->with('success', 'Role assigned successfully');
    }

    public function removeRole(Request $request)
    {
        $request->validate([
            'user_type' => 'required|in:user,admin,developer',
            'user_id' => 'required|integer',
            'role_id' => 'required|exists:roles,id'
        ]);

        $modelClass = $this->getModelClass($request->user_type);
        $user = $modelClass::findOrFail($request->user_id);
        $role = Role::findOrFail($request->role_id);

        $user->removeRole($role);

        return redirect()->back()->with('success', 'Role removed successfully');
    }

    public function assignPermission(Request $request)
    {
        $request->validate([
            'user_type' => 'required|in:user,admin,developer',
            'user_id' => 'required|integer',
            'permission_id' => 'required|exists:permissions,id'
        ]);

        $modelClass = $this->getModelClass($request->user_type);
        $user = $modelClass::findOrFail($request->user_id);
        $permission = Permission::findOrFail($request->permission_id);

        $user->givePermissionTo($permission);

        return redirect()->back()->with('success', 'Permission assigned successfully');
    }

    public function removePermission(Request $request)
    {
        $request->validate([
            'user_type' => 'required|in:user,admin,developer',
            'user_id' => 'required|integer',
            'permission_id' => 'required|exists:permissions,id'
        ]);

        $modelClass = $this->getModelClass($request->user_type);
        $user = $modelClass::findOrFail($request->user_id);
        $permission = Permission::findOrFail($request->permission_id);

        $user->revokePermissionTo($permission);

        return redirect()->back()->with('success', 'Permission removed successfully');
    }

    private function getModelClass($userType)
    {
        switch($userType) {
            case 'user':
                return User::class;
            case 'admin':
                return Admin::class;
            case 'developer':
                return Developer::class;
            default:
                throw new \InvalidArgumentException('Invalid user type');
        }
    }
}
