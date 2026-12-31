@extends('layouts.app')
@section('title', 'Naya Role')
@section('subtitle', 'Custom role banayen aur permissions select karain')

@section('content')
<div class="pt-2 max-w-4xl" x-data="{
    name: @js(old('name', '')),
    slug: @js(old('slug', '')),
    slugTouched: {{ old('slug') ? 'true' : 'false' }},
    slugify(value) {
        return value.toLowerCase()
            .replace(/[^a-z0-9\s_-]/g, '')
            .trim()
            .replace(/[\s-]+/g, '_')
            .replace(/^_+|_+$/g, '');
    },
    toggleGroup(groupId, checked) {
        document.querySelectorAll(`[data-group='${groupId}'] input[type='checkbox']`).forEach(el => el.checked = checked);
    }
}">
    <form method="POST" action="{{ route('roles.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5 space-y-4">
            <h3 class="font-display text-lg font-semibold">Role Details</h3>
            <div class="text-[var(--color-thread-teal)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Role Name</label>
                    <input type="text" name="name" x-model="name"
                        @input="if (!slugTouched) slug = slugify(name)"
                        required placeholder="e.g. Cashier, Receptionist, Cutter Lead"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                    @error('name')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Slug</label>
                    <input type="text" name="slug" x-model="slug" @input="slugTouched = true"
                        placeholder="e.g. cashier"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                    @error('slug')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1.5">Description (optional)</label>
                    <input type="text" name="description" value="{{ old('description') }}"
                        placeholder="Is role ki zimmedariyan..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5 space-y-5">
            <div>
                <h3 class="font-display text-lg font-semibold">Assign Permissions</h3>
                <p class="text-xs text-black/45 mt-0.5">Har group ke liye zaroori permissions tick karain.</p>
            </div>
            <div class="text-[var(--color-thread-gold)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($permissionGroups as $group => $permissions)
                    @php $groupId = \Illuminate\Support\Str::slug($group); @endphp
                    <div data-group="{{ $groupId }}" class="rounded-xl bg-[var(--color-cloth)]/60 p-4 ring-1 ring-black/5 space-y-2.5">
                        <div class="flex items-center justify-between border-b border-black/5 pb-2">
                            <p class="text-xs font-bold uppercase tracking-wide text-[var(--color-ink)]">{{ $group }}</p>
                            <div class="flex gap-2 text-[11px]">
                                <button type="button" @click="toggleGroup('{{ $groupId }}', true)" class="text-[var(--color-thread-teal)] hover:underline font-medium">All</button>
                                <button type="button" @click="toggleGroup('{{ $groupId }}', false)" class="text-black/40 hover:text-[var(--color-terracotta)] font-medium">None</button>
                            </div>
                        </div>
                        <div class="space-y-2">
                            @foreach ($permissions as $permission)
                                <label class="flex items-center gap-2.5 text-sm cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        @checked(in_array($permission->id, old('permissions', [])))
                                        class="rounded border-black/20 text-[var(--color-thread-teal)] focus:ring-[var(--color-thread-teal)]">
                                    <span class="text-black/80">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                Create Role
            </button>
            <a href="{{ route('roles.index') }}"
                class="px-5 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
