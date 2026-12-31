<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roleRecord')->orderBy('name')->paginate(12);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderByDesc('is_system')->orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'nullable|exists:roles,id',
            'role' => 'nullable|in:admin,staff,manager',
        ]);

        $selectedRole = ! empty($validated['role_id'])
            ? Role::find($validated['role_id'])
            : Role::where('slug', $validated['role'] ?? 'staff')->first();

        $baseRole = $selectedRole && in_array($selectedRole->slug, ['admin', 'manager', 'staff'], true)
            ? $selectedRole->slug
            : ($validated['role'] ?? 'staff');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $baseRole,
            'role_id' => $selectedRole?->id,
        ]);

        ActivityLog::record('user.created', "User '{$user->name}' created", $user);

        return redirect()->route('users.index')->with('success', 'User Created Successfully');
    }

    public function edit(User $user)
    {
        $roles = Role::orderByDesc('is_system')->orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'nullable|exists:roles,id',
            'role' => 'nullable|in:admin,staff,manager',
        ]);

        $selectedRole = ! empty($validated['role_id'])
            ? Role::find($validated['role_id'])
            : Role::where('slug', $validated['role'] ?? $user->role)->first();

        $baseRole = $selectedRole && in_array($selectedRole->slug, ['admin', 'manager', 'staff'], true)
            ? $selectedRole->slug
            : ($validated['role'] ?? $user->role);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $baseRole,
            'role_id' => $selectedRole?->id,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        ActivityLog::record('user.updated', "User '{$user->name}' updated", $user);

        return redirect()->route('users.index')->with('success', 'User Account Update Successfully');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->withErrors(['user' => 'Aap apna khud ka account delete nahi kar sakte.']);
        }

        $user->delete();

        return back()->with('success', 'User Account Deleted');
    }
}
