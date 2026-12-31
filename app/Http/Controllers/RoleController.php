<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['permissions', 'users'])
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissionGroups = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');

        return view('roles.create', compact('permissionGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'slug' => 'nullable|string|max:80|alpha_dash|unique:roles,slug',
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['name'], '_');
        if (Role::where('slug', $slug)->exists()) {
            return back()->withErrors(['slug' => 'Yeh role slug pehle se maujood hai.'])->withInput();
        }

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_system' => false,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        ActivityLog::record('role.created', "Custom role '{$role->name}' created", $role);

        return redirect()->route('roles.index')->with('success', "Role '{$role->name}' successfully create ho gaya!");
    }

    public function edit(Role $role)
    {
        $role->load('permissions');
        $permissionGroups = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        $assignedIds = $role->permissions->pluck('id')->all();

        return view('roles.edit', compact('role', 'permissionGroups', 'assignedIds'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        if ($role->slug !== 'admin') {
            $role->permissions()->sync($validated['permissions'] ?? []);
        }

        ActivityLog::record('role.updated', "Role '{$role->name}' permissions updated", $role);

        return redirect()->route('roles.edit', $role)->with('success', "Role '{$role->name}' update ho gaya!");
    }

    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'Default system roles delete nahi ho sakte.']);
        }

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'Is role ke users pehle kisi aur role par shift karain.']);
        }

        $name = $role->name;
        $role->delete();

        ActivityLog::record('role.deleted', "Custom role '{$name}' deleted");

        return redirect()->route('roles.index')->with('success', "Role '{$name}' delete kar diya gaya.");
    }
}
