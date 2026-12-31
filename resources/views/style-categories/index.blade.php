@extends('layouts.app')
@section('title', 'Style Options')
@section('subtitle', 'Collar, cuff, patti, jaib aur bottom styles manage karain')

@section('content')
<div class="pt-2 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-xs text-black/45">
            <span class="font-semibold text-[var(--color-ink)]">{{ $categories->count() }}</span> categories ·
            <span class="font-semibold text-[var(--color-ink)]">{{ $categories->sum('options_count') }}</span> total options ·
            <span class="font-semibold text-[var(--color-leaf)]">{{ $categories->sum('active_options_count') }}</span> active
        </div>
        <a href="{{ route('style-categories.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Nayi Category
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($categories as $category)
            <a href="{{ route('style-categories.edit', $category) }}"
                class="group bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5 hover:ring-[var(--color-thread-teal)]/40 hover:shadow-md transition-all flex flex-col">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <div>
                        <p class="font-display text-base font-semibold text-[var(--color-ink)] group-hover:text-[var(--color-thread-teal)] transition-colors">
                            {{ $category->name }}
                        </p>
                        <p class="text-[11px] text-black/40 font-mono mt-0.5">{{ $category->code }}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <span class="px-2 py-0.5 rounded-md bg-[var(--color-cloth)] text-black/45 font-mono text-[10px]">
                            #{{ $category->sort_order }}
                        </span>
                        @if ($category->is_active)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 text-[10px] font-semibold uppercase">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-black/5 text-black/45 text-[10px] font-semibold uppercase">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Option previews -->
                <div class="my-4 flex items-center gap-2.5 min-h-[58px]">
                    @forelse ($category->options as $opt)
                        @if ($opt->icon_path)
                            <span title="{{ $opt->name }}"
                                class="relative w-14 h-14 rounded-xl bg-gradient-to-b from-[var(--color-cloth)]/80 to-white shadow-sm ring-1 ring-black/10 p-1.5 flex items-center justify-center overflow-hidden {{ ! $opt->is_active ? 'opacity-40' : '' }}">
                                <img src="{{ $opt->iconUrl() }}" alt="{{ $opt->name }}" class="w-full h-full object-contain mix-blend-multiply"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <span class="w-7 h-7 rounded-full hidden" style="background-color: {{ $opt->swatch_color ?? '#E5E5E5' }}"></span>
                            </span>
                        @else
                            <span title="{{ $opt->name }}"
                                class="w-12 h-12 rounded-full ring-2 ring-white shadow-sm shrink-0 {{ ! $opt->is_active ? 'opacity-40' : '' }}"
                                style="background-color: {{ $opt->swatch_color ?? '#E5E5E5' }}"></span>
                        @endif
                    @empty
                        <span class="text-xs text-black/35 italic">Abhi koi option add nahi hua</span>
                    @endforelse
                    @if ($category->options_count > $category->options->count())
                        <span class="w-9 h-9 rounded-full bg-black/5 text-black/50 text-xs font-mono font-semibold flex items-center justify-center">
                            +{{ $category->options_count - $category->options->count() }}
                        </span>
                    @endif
                </div>

                <div class="mt-auto flex items-center justify-between pt-3 border-t border-black/5">
                    <span class="text-xs text-black/50">
                        <span class="font-semibold text-[var(--color-ink)]">{{ $category->active_options_count }}</span>
                        / {{ $category->options_count }} active options
                    </span>
                    <span class="text-xs font-semibold text-[var(--color-thread-teal)] group-hover:translate-x-0.5 transition-transform">
                        Manage Options →
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-xl p-12 text-center ring-1 ring-black/5 space-y-3">
                <p class="text-black/45 text-sm">Koi style category nahi bani abhi tak.</p>
                <a href="{{ route('style-categories.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold">
                    + Pehli Category Banayen
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
