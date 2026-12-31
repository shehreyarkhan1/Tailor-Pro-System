@extends('layouts.app')
@section('title', 'Activity Log')
@section('subtitle', $logs->total() . ' recorded actions')

@section('content')
<div class="pt-2 space-y-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Search description (e.g. ORD-, INV-, payment)..."
            class="flex-1 px-3.5 py-2.5 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
        <select name="action" onchange="this.form.submit()"
            class="px-3 py-2.5 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
            <option value="">Sab Actions</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
            @endforeach
        </select>
        <select name="user_id" onchange="this.form.submit()"
            class="px-3 py-2.5 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
            <option value="">Sab Users</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
        <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-medium hover:bg-[var(--color-thread-teal-dark)]">
            Filter
        </button>
    </form>

    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                        <th class="px-6 py-3 font-medium">Time</th>
                        <th class="px-6 py-3 font-medium">User</th>
                        <th class="px-6 py-3 font-medium">Action</th>
                        <th class="px-6 py-3 font-medium">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-black/[0.015]">
                            <td class="px-6 py-3 font-mono text-xs text-black/55 whitespace-nowrap">
                                {{ $log->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-3 font-medium whitespace-nowrap">
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold ring-1 {{ $log->badgeColor() }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-black/75">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-black/40">
                                Abhi tak koi activity record nahi hui.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $logs->links() }}</div>
</div>
@endsection
