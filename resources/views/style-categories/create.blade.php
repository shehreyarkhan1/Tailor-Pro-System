@extends('layouts.app')
@section('title', 'Nayi Style Category')
@section('subtitle', 'Order form ke liye nayi design category add karain')

@section('content')
<div class="pt-2 max-w-lg" x-data="{
    name: @js(old('name', '')),
    code: @js(old('code', '')),
    codeTouched: {{ old('code') ? 'true' : 'false' }},
    slugify(value) {
        return value.toLowerCase()
            .replace(/[^a-z0-9\s_-]/g, '')
            .trim()
            .replace(/[\s-]+/g, '_')
            .replace(/^_+|_+$/g, '');
    }
}">
    <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm ring-1 ring-black/5">
        <form method="POST" action="{{ route('style-categories.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1.5">Category Name</label>
                <input type="text" name="name" x-model="name"
                    @input="if (!codeTouched) code = slugify(name)"
                    required placeholder="e.g. Collar (Gala)"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                @error('name')
                    <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Code</label>
                <input type="text" name="code" x-model="code" @input="codeTouched = true"
                    required placeholder="e.g. collar_gala"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                <p class="text-xs text-black/40 mt-1">Auto-generated from name. Sirf lowercase letters, numbers aur underscore/dash.</p>
                @error('code')
                    <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                <p class="text-xs text-black/40 mt-1">Chota number pehle dikhta hai order form mein.</p>
                @error('sort_order')
                    <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] transition-colors">
                    Save Category
                </button>
                <a href="{{ route('style-categories.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
