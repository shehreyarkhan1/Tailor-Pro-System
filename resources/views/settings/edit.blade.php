@extends('layouts.app')
@section('title', 'Shop Settings')
@section('subtitle', 'Apni shop ka naam, logo, contact details aur invoice settings manage karain')

@section('content')
<div class="pt-2 max-w-3xl" x-data="{
    previewUrl: null,
    removed: false,
    onFileChange(event) {
        const file = event.target.files[0];
        if (file) {
            this.removed = false;
            this.previewUrl = URL.createObjectURL(file);
        }
    }
}">
    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Branding -->
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm ring-1 ring-black/5 space-y-5">
            <div>
                <h3 class="font-display text-lg font-semibold">Shop Branding</h3>
                <p class="text-xs text-black/45 mt-0.5">Ye details sidebar, invoices, thermal receipts, aur job cards par nazar aati hain.</p>
            </div>
            <div class="text-[var(--color-thread-teal)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Shop Name</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name', $settings['shop_name']) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                    @error('shop_name')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Tagline</label>
                    <input type="text" name="shop_tagline" value="{{ old('shop_tagline', $settings['shop_tagline']) }}"
                        placeholder="e.g. KPK Tailor Suite"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                    @error('shop_tagline')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1.5">Shop Logo (optional)</label>
                    <div class="flex flex-wrap items-center gap-4">
                        <template x-if="previewUrl">
                            <span class="w-16 h-16 rounded-xl bg-[var(--color-cloth)] ring-1 ring-[var(--color-thread-teal)]/40 p-2 flex items-center justify-center overflow-hidden">
                                <img :src="previewUrl" class="w-full h-full object-contain" alt="Logo Preview">
                            </span>
                        </template>
                        @if ($settings['shop_logo'])
                            <template x-if="!previewUrl && !removed">
                                <span class="w-16 h-16 rounded-xl bg-[var(--color-cloth)] ring-1 ring-black/10 p-2 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('storage/' . $settings['shop_logo']) }}" class="w-full h-full object-contain" alt="Current Logo">
                                </span>
                            </template>
                        @endif
                        <div class="flex-1 min-w-[200px] space-y-1.5">
                            <input type="file" name="shop_logo" accept=".svg,.png,.jpg,.jpeg,.webp" @change="onFileChange($event)"
                                class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[var(--color-thread-teal)]/10 file:text-[var(--color-thread-teal)] hover:file:bg-[var(--color-thread-teal)]/20">
                            <p class="text-[11px] text-black/40">PNG, SVG, JPG ya WEBP — max 1MB.</p>
                            @if ($settings['shop_logo'])
                                <label class="inline-flex items-center gap-1.5 text-xs text-[var(--color-terracotta)] cursor-pointer">
                                    <input type="checkbox" name="remove_logo" value="1" x-model="removed" class="rounded border-black/20">
                                    Remove current logo
                                </label>
                            @endif
                        </div>
                    </div>
                    @error('shop_logo')
                        <p class="text-xs text-[var(--color-terracotta)] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Contact & Location -->
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm ring-1 ring-black/5 space-y-5">
            <h3 class="font-display text-lg font-semibold">Contact & Address</h3>
            <div class="text-[var(--color-thread-gold)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Phone Number</label>
                    <input type="text" name="shop_phone" value="{{ old('shop_phone', $settings['shop_phone']) }}"
                        placeholder="0300-1234567"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">WhatsApp Number</label>
                    <input type="text" name="shop_whatsapp" value="{{ old('shop_whatsapp', $settings['shop_whatsapp']) }}"
                        placeholder="0300-1234567"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">City / Region</label>
                    <input type="text" name="shop_city" value="{{ old('shop_city', $settings['shop_city']) }}"
                        placeholder="Peshawar, KPK"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Default Delivery Days</label>
                    <input type="number" name="default_delivery_days" min="0" max="365"
                        value="{{ old('default_delivery_days', $settings['default_delivery_days']) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                    <p class="text-[11px] text-black/40 mt-1">Naye order par default delivery date itne din aage set hogi.</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1.5">Shop Address</label>
                    <textarea name="shop_address" rows="2"
                        placeholder="Full market / road address"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">{{ old('shop_address', $settings['shop_address']) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Invoice & Receipt Defaults -->
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm ring-1 ring-black/5 space-y-5">
            <h3 class="font-display text-lg font-semibold">Invoice & Receipt Defaults</h3>
            <div class="text-[var(--color-leaf)] stitch-line w-10"></div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" required
                        placeholder="Rs."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm font-mono">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1.5">Invoice Footer Note</label>
                    <input type="text" name="invoice_footer" value="{{ old('invoice_footer', $settings['invoice_footer']) }}"
                        placeholder="Shukriya! Tashreef lane ka bohot shukriya."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-black/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)] text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] transition-colors shadow-sm">
                Save Settings
            </button>
            <a href="{{ route('dashboard') }}"
                class="px-5 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
