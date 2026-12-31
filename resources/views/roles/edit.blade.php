@extends('layouts.app')
@section('title', 'Edit Role — ' . $role->name)
@section('subtitle', $role->is_system ? 'Default system role' : 'Custom role')

@section('content')
<div class="pt-2 max-w-4xl space-y-5" x-data="{
    toggleGroup(groupId, checked) {
        document.querySelectorAll(`[data-group='${groupId}'] input[type='checkbox']`).forEach(el => el.checked = checked);
    }
}">
    <div class="flex items-center justify-between">
        <a href="{{ route('roles.index') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-black/55 hover:text-[var(--color-thread-teal)]">
            ← Back to Roles
        </a>
        <span class="font-mono text-xs text-black/40">{{ $role->slug }}</span>
    </div>

    <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-6">
        @csrf @method('PUT')

        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5 space-y-4">
            <h3 class="font-display text-lg font-semibold">Role Details</h3>
            <div class="text-[var(--color-thread-teal)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Role Name</label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Description</label>
                    <input type="text" name="description" value="{{ old('description', $role->description) }}"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5 space-y-5">
            <div>
                <h3 class="font-display text-lg font-semibold">Permissions</h3>
                @if ($role->slug === 'admin')
                    <p class="text-xs text-[var(--color-leaf)] mt-0.5 font-medium">Admin role hamesha tamam permissions rakhta hai.</p>
                @else
                    <p class="text-xs text-black/45 mt-0.5">Is role ke liye allowed permissions select karain.</p>
                @endif
            </div>
            <div class="text-[var(--color-thread-gold)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($permissionGroups as $group => $permissions)
                    @php $groupId = \Illuminate\Support\Str::slug($group); @endphp
                    <div data-group="{{ $groupId }}" class="rounded-xl bg-[var(--color-cloth)]/60 p-4 ring-1 ring-black/5 space-y-2.5">
                        <div class="flex items-center justify-between border-b border-black/5 pb-2">
                            <p class="text-xs font-bold uppercase tracking-wide text-[var(--color-ink)]">{{ $group }}</p>
                            @if ($role->slug !== 'admin')
                                <div class="flex gap-2 text-[11px]">
                                    <button type="button" @click="toggleGroup('{{ $groupId }}', true)" class="text-[var(--color-thread-teal)] hover:underline font-medium">All</button>
                                    <button type="button" @click="toggleGroup('{{ $groupId }}', false)" class="text-black/40 hover:text-[var(--color-terracotta)] font-medium">None</button>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2">
                            @foreach ($permissions as $permission)
                                <label class="flex items-center gap-2.5 text-sm {{ $role->slug === 'admin' ? 'opacity-70' : 'cursor-pointer' }}">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        @checked($role->slug === 'admin' || in_array($permission->id, old('permissions', $assignedIds)))
                                        @disabled($role->slug === 'admin')
                                        class="rounded border-black/20 text-[var(--color-thread-teal)] focus:ring-[var(--color-thread-teal)]">
                                    <span class="text-black/80">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-3">
                <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                    Save Role
                </button>
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5">
                    Cancel
                </a>
            </div>
            @if (! $role->is_system)
                <button type="submit" form="delete-role-form"
                    class="px-4 py-2.5 rounded-lg border border-[var(--color-terracotta)]/30 text-[var(--color-terracotta)] text-sm font-medium hover:bg-[var(--color-terracotta)]/5">
                    Delete Role
                </button>
            @endif
        </div>
    </form>

    @if (! $role->is_system)
        <form id="delete-role-form" method="POST" action="{{ route('roles.destroy', $role) }}"
            onsubmit="return confirm('Sure? Ye custom role delete ho jayega.');">
            @csrf @method('DELETE')
        </form>
    @endif
</div>
@endsection
