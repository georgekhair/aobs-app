<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
   public function index(Request $request)
{
    $users = User::with(['roles:id,name', 'permissions:id,name'])
        ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
        ->paginate(10)
        ->through(fn($user) => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'active' => $user->active,
            'roles' => $user->roles->map(fn($role) => [
                'id' => $role->id,
                'name' => $role->name,
            ])->values(),
            'permissions' => $user->permissions->map(fn($perm) => [
                'id' => $perm->id,
                'name' => $perm->name,
            ])->values(),
        ]);

    return Inertia::render('Admin/Users/Index', [
        'users' => $users,
        'roles' => Role::select('id', 'name')->get()->map(fn ($role) => [
            'id' => $role->id,
            'name' => $role->name,
        ])->values(),
        'permissions' => Permission::select('id', 'name')->get()->map(fn ($perm) => [
            'id' => $perm->id,
            'name' => $perm->name,
        ])->values(),
        'filters' => $request->only('search'),
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'roles'    => 'array',
            'permissions' => 'array',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->syncRoles($validated['roles'] ?? []);
        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'تم إضافة المستخدم بنجاح');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|min:8',
            'roles'    => 'array',
            'permissions' => 'array',
        ]);

        $user->update([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
        ]);

        $user->syncRoles($validated['roles'] ?? []);
        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'تم تحديث بيانات المستخدم');
    }

    public function destroy(User $user)
    {
        $user->update(['active' => false]);
        return redirect()->route('admin.users.index')->with('success', 'تم إلغاء تفعيل المستخدم');
    }
}
