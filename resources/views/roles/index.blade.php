@extends('layouts.app')
@section('title', 'Roles & Permissions')
@section('subtitle', 'Custom roles banayen aur unhein permissions assign karain')

@section('content')
<div class="pt-2 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-black/45">
            <span class="font-semibold text-[var(--color-ink)]">{{ $roles->count() }}</span> roles configured
        </p>
        <a href="{{ route('roles.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Naya Role
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($roles as $role)
            <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5 flex flex-col">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <p class="font-display text-base font-semibold text-[var(--color-ink)]">{{ $role->name }}</p>
                        <p class="text-[11px] font-mono text-black/40">{{ $role->slug }}</p>
                    </div>
                    @if ($role->is_system)
                        <span class="px-2 py-0.5 rounded-full bg-[var(--color-thread-teal)]/10 text-[var(--color-thread-teal)] text-[10px] font-bold uppercase">
                            System
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-600/20 text-[10px] font-bold uppercase">
                            Custom
                        </span>
                    @endif
                </div>

                <p class="text-xs text-black/50 mb-4 flex-1">
                    {{ $role->description ?: 'Custom role permissions.' }}
                </p>

                <div class="flex items-center justify-between pt-3 border-t border-black/5 text-xs">
                    <span class="text-black/45">
                        <span class="font-semibold text-[var(--color-ink)]">{{ $role->slug === 'admin' ? 'All' : $role->permissions_count }}</span> permissions ·
                        <span class="font-semibold text-[var(--color-ink)]">{{ $role->users_count }}</span> users
                    </span>
                    <a href="{{ route('roles.edit', $role) }}" class="font-semibold text-[var(--color-thread-teal)] hover:underline">
                        Manage →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
