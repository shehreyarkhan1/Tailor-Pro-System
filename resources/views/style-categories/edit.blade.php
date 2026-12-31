@extends('layouts.app')
@section('title', $category->name)
@section('subtitle', $category->options->where('is_active', true)->count() . ' active / ' . $category->options->count() . ' total style options')

@section('content')
<div class="pt-2 space-y-6">

    <!-- Back link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('style-categories.index') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-black/55 hover:text-[var(--color-thread-teal)] transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Style Options
        </a>
        @if ($category->is_active)
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 text-xs font-semibold">
                Visible in Order Form
            </span>
        @else
            <span class="px-2.5 py-1 rounded-full bg-black/5 text-black/45 text-xs font-semibold">
                Hidden (Inactive)
            </span>
        @endif
    </div>

    <!-- Category settings -->
    <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
        <div class="flex items-center justify-between mb-1">
            <h3 class="font-display text-lg font-semibold">Category Settings</h3>
            <span class="font-mono text-xs text-black/35">{{ $category->code }}</span>
        </div>
        <div class="text-[var(--color-thread-teal)] stitch-line w-10 mb-5"></div>

        <form method="POST" action="{{ route('style-categories.update', $category) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1.5">Category Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                    @error('name')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Code</label>
                    <input type="text" name="code" value="{{ old('code', $category->code) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                    @error('code')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-black/5">
                <label class="flex items-center gap-2 text-sm text-black/75 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))
                        class="rounded border-black/20 text-[var(--color-thread-teal)] focus:ring-[var(--color-thread-teal)]">
                    Active (order form mein dikhe)
                </label>

                <div class="flex items-center gap-2.5">
                    <button type="submit" form="delete-category-form"
                        class="px-4 py-2 rounded-lg border border-[var(--color-terracotta)]/30 text-[var(--color-terracotta)] text-sm font-medium hover:bg-[var(--color-terracotta)]/5 transition-colors">
                        Delete Category
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] transition-colors">
                        Update Category
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-category-form" method="POST" action="{{ route('style-categories.destroy', $category) }}"
            onsubmit="return confirm('Sure? Is category ke sath uske tamam options aur icons bhi delete ho jayenge.');">
            @csrf @method('DELETE')
        </form>
    </div>

    <!-- Options list -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
            <div>
                <h3 class="font-display text-lg font-semibold">Style Options</h3>
                <p class="text-xs text-black/40 mt-0.5">Har option ka icon, extra price, description aur order yahan se set karain.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[var(--color-cloth)] font-mono text-xs text-black/55">
                {{ $category->options->count() }} items
            </span>
        </div>

        <div class="divide-y divide-black/5">
            @forelse ($category->options as $option)
                <div x-data="{
                    editing: false,
                    previewUrl: null,
                    removed: false,
                    onFileChange(event) {
                        const file = event.target.files[0];
                        if (file) {
                            this.removed = false;
                            this.previewUrl = URL.createObjectURL(file);
                        }
                    }
                }" class="px-6 py-4 {{ ! $option->is_active ? 'bg-black/[0.015]' : '' }}">
                    <!-- Display row -->
                    <div x-show="!editing" class="flex flex-wrap sm:flex-nowrap items-center gap-4">
                        <span class="hidden sm:inline-block w-7 text-center font-mono text-xs text-black/35">
                            #{{ $option->sort_order }}
                        </span>

                        @if ($option->icon_path)
                            <span class="relative w-20 h-20 rounded-2xl shrink-0 flex items-center justify-center bg-gradient-to-b from-[var(--color-cloth)]/80 to-white shadow-sm ring-1 ring-black/10 p-2 overflow-hidden {{ ! $option->is_active ? 'opacity-50' : '' }}">
                                <img src="{{ $option->iconUrl() }}" class="w-full h-full object-contain mix-blend-multiply" alt="{{ $option->name }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <span class="w-10 h-10 rounded-full hidden" style="background-color: {{ $option->swatch_color ?? '#E5E5E5' }}"></span>
                            </span>
                        @else
                            <span class="w-16 h-16 rounded-full shrink-0 ring-2 ring-white shadow-sm {{ ! $option->is_active ? 'opacity-50' : '' }}"
                                style="background-color: {{ $option->swatch_color ?? '#E5E5E5' }}"></span>
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-[var(--color-ink)] {{ ! $option->is_active ? 'line-through text-black/45' : '' }}">
                                    {{ $option->name }}
                                </p>
                                <span class="text-black/30 font-mono text-[11px]">{{ $option->code }}</span>
                                @if ($option->extra_price > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-600/20 font-mono text-[11px] font-medium">
                                        +Rs. {{ number_format($option->extra_price) }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-black/5 text-black/45 text-[10px] font-medium">
                                        Standard
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-black/45 mt-0.5 truncate">
                                {{ $option->description ?: 'Koi description add nahi ki gayi.' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 ml-auto">
                            <form method="POST" action="{{ route('style-options.toggle', $option) }}">
                                @csrf @method('PATCH')
                                <button type="submit" title="Toggle Active / Inactive"
                                    class="px-2.5 py-1 rounded-full text-[11px] font-semibold transition-colors {{ $option->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 hover:bg-emerald-100' : 'bg-black/5 text-black/45 hover:bg-black/10' }}">
                                    {{ $option->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>

                            <button type="button" @click="editing = true"
                                class="px-3 py-1.5 rounded-lg border border-black/10 text-xs font-medium text-[var(--color-thread-teal)] hover:bg-[var(--color-thread-teal)]/5 transition-colors">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('style-options.destroy', $option) }}"
                                onsubmit="return confirm('Ye option delete karain?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg border border-[var(--color-terracotta)]/20 text-xs font-medium text-[var(--color-terracotta)] hover:bg-[var(--color-terracotta)]/5 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Inline edit form -->
                    <form x-show="editing" x-cloak method="POST" action="{{ route('style-options.update', $option) }}"
                        class="space-y-4 bg-[var(--color-cloth)]/60 p-4 rounded-xl ring-1 ring-black/5" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-2 sm:grid-cols-6 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-black/55 mb-1">Option Name</label>
                                <input type="text" name="name" value="{{ $option->name }}" required
                                    class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-black/55 mb-1">Code</label>
                                <input type="text" name="code" value="{{ $option->code }}" required
                                    class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-black/55 mb-1">Swatch Color</label>
                                <input type="color" name="swatch_color" value="{{ $option->swatch_color ?? '#0F5C56' }}"
                                    class="w-full h-[38px] px-1 rounded-lg border border-black/10 bg-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-black/55 mb-1">Extra Price (Rs.)</label>
                                <input type="number" step="0.01" min="0" name="extra_price" value="{{ $option->extra_price }}"
                                    class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-black/55 mb-1">Sort Order</label>
                                <input type="number" min="0" name="sort_order" value="{{ $option->sort_order }}"
                                    class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            </div>

                            <div class="col-span-2 sm:col-span-3">
                                <label class="block text-xs font-medium text-black/55 mb-1">Icon (SVG / PNG / WEBP)</label>
                                <div class="flex items-center gap-3">
                                    <template x-if="previewUrl">
                                        <span class="w-12 h-12 rounded-lg shrink-0 flex items-center justify-center bg-white ring-1 ring-[var(--color-thread-teal)]/40 p-1.5 overflow-hidden">
                                            <img :src="previewUrl" class="w-full h-full object-contain" alt="Preview">
                                        </span>
                                    </template>
                                    @if ($option->icon_path)
                                        <template x-if="!previewUrl && !removed">
                                            <span class="w-12 h-12 rounded-lg shrink-0 flex items-center justify-center bg-white ring-1 ring-black/10 p-1.5 overflow-hidden">
                                                <img src="{{ $option->iconUrl() }}" class="w-full h-full object-contain" alt="">
                                            </span>
                                        </template>
                                    @endif
                                    <div class="flex-1 space-y-1">
                                        <input type="file" name="icon" accept=".svg,.png,.jpg,.jpeg,.webp" @change="onFileChange($event)"
                                            class="w-full text-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-[var(--color-thread-teal)]/10 file:text-[var(--color-thread-teal)] hover:file:bg-[var(--color-thread-teal)]/20">
                                        @if ($option->icon_path)
                                            <label class="inline-flex items-center gap-1.5 text-[11px] text-[var(--color-terracotta)] cursor-pointer">
                                                <input type="checkbox" name="remove_icon" value="1" x-model="removed" class="rounded border-black/20">
                                                Remove current icon
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-2 sm:col-span-3">
                                <label class="block text-xs font-medium text-black/55 mb-1">Description</label>
                                <input type="text" name="description" value="{{ $option->description }}"
                                    placeholder="Short note about this style"
                                    class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-black/5">
                            <label class="flex items-center gap-2 text-xs text-black/70 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" @checked($option->is_active)
                                    class="rounded border-black/20 text-[var(--color-thread-teal)]">
                                Active (order form mein dikhe)
                            </label>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="editing = false; previewUrl = null; removed = false"
                                    class="px-4 py-1.5 rounded-lg border border-black/10 bg-white text-xs font-medium hover:bg-black/5">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="px-4 py-1.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-xs font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-black/40 text-sm">
                    Is category mein abhi tak koi option add nahi hua. Neeche se pehla option add karain.
                </div>
            @endforelse
        </div>

        <!-- Add new option -->
        <div class="px-6 py-6 bg-[var(--color-cloth)] border-t border-black/5" x-data="{
            name: '',
            code: '',
            codeTouched: false,
            previewUrl: null,
            slugify(value) {
                return value.toLowerCase()
                    .replace(/[^a-z0-9\s_-]/g, '')
                    .trim()
                    .replace(/[\s-]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            },
            onFileChange(event) {
                const file = event.target.files[0];
                this.previewUrl = file ? URL.createObjectURL(file) : null;
            }
        }">
            <p class="font-display text-base font-semibold mb-1">+ Naya Option Add Karain</p>
            <p class="text-xs text-black/45 mb-4">Name likhne par code auto-fill ho jata hai. Icon max 512KB (SVG, PNG, JPG, WEBP).</p>

            <form method="POST" action="{{ route('style-options.store', $category) }}" class="space-y-4" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-2 sm:grid-cols-6 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-black/55 mb-1">Option Name</label>
                        <input type="text" name="name" x-model="name"
                            @input="if (!codeTouched) code = slugify(name)"
                            placeholder="e.g. Peshawari Collar" required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Code</label>
                        <input type="text" name="code" x-model="code" @input="codeTouched = true"
                            placeholder="peshawari" required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Color</label>
                        <input type="color" name="swatch_color" value="#0F5C56"
                            class="w-full h-[38px] px-1 rounded-lg border border-black/10 bg-white cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Extra Rs.</label>
                        <input type="number" step="0.01" min="0" name="extra_price" value="0"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Sort Order</label>
                        <input type="number" min="0" name="sort_order" value="{{ $category->options->count() + 1 }}"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>

                    <div class="col-span-2 sm:col-span-3">
                        <label class="block text-xs font-medium text-black/55 mb-1">Icon (optional)</label>
                        <div class="flex items-center gap-3">
                            <template x-if="previewUrl">
                                <span class="w-12 h-12 rounded-lg shrink-0 flex items-center justify-center bg-white ring-1 ring-[var(--color-thread-teal)]/40 p-1.5 overflow-hidden">
                                    <img :src="previewUrl" class="w-full h-full object-contain" alt="Preview">
                                </span>
                            </template>
                            <input type="file" name="icon" accept=".svg,.png,.jpg,.jpeg,.webp" @change="onFileChange($event)"
                                class="flex-1 text-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-[var(--color-thread-teal)]/10 file:text-[var(--color-thread-teal)] hover:file:bg-[var(--color-thread-teal)]/20">
                        </div>
                    </div>

                    <div class="col-span-2 sm:col-span-3">
                        <label class="block text-xs font-medium text-black/55 mb-1">Description (optional)</label>
                        <input type="text" name="description" placeholder="e.g. Traditional round-edge collar"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[var(--color-thread-gold)] text-white text-sm font-semibold hover:opacity-90 transition-opacity">
                        Add Option
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
