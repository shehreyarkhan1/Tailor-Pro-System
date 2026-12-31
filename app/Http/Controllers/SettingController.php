<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = [
            'shop_name' => Setting::get('shop_name', config('app.name', 'Darzi Pro')),
            'shop_tagline' => Setting::get('shop_tagline', 'KPK Tailor Suite'),
            'shop_phone' => Setting::get('shop_phone', ''),
            'shop_whatsapp' => Setting::get('shop_whatsapp', ''),
            'shop_city' => Setting::get('shop_city', 'Peshawar, KPK'),
            'shop_address' => Setting::get('shop_address', ''),
            'currency_symbol' => Setting::get('currency_symbol', 'Rs.'),
            'default_delivery_days' => Setting::get('default_delivery_days', '5'),
            'invoice_footer' => Setting::get('invoice_footer', 'Shukriya! Darzi Pro apki khidmat mein hazir hai.'),
            'shop_logo' => Setting::get('shop_logo'),
        ];

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:100',
            'shop_tagline' => 'nullable|string|max:120',
            'shop_phone' => 'nullable|string|max:30',
            'shop_whatsapp' => 'nullable|string|max:30',
            'shop_city' => 'nullable|string|max:100',
            'shop_address' => 'nullable|string|max:500',
            'currency_symbol' => 'required|string|max:10',
            'default_delivery_days' => 'required|integer|min:0|max:365',
            'invoice_footer' => 'nullable|string|max:500',
            'shop_logo' => 'nullable|file|mimes:svg,png,jpg,jpeg,webp|max:1024',
            'remove_logo' => 'nullable|boolean',
        ]);

        $textKeys = [
            'shop_name',
            'shop_tagline',
            'shop_phone',
            'shop_whatsapp',
            'shop_city',
            'shop_address',
            'currency_symbol',
            'default_delivery_days',
            'invoice_footer',
        ];

        foreach ($textKeys as $key) {
            Setting::set($key, $validated[$key] ?? '');
        }

        $currentLogo = Setting::get('shop_logo');

        if ($request->hasFile('shop_logo')) {
            if ($currentLogo) {
                Storage::disk('public')->delete($currentLogo);
            }
            $logoPath = $request->file('shop_logo')->store('branding', 'public');
            Setting::set('shop_logo', $logoPath);
        } elseif ($request->boolean('remove_logo')) {
            if ($currentLogo) {
                Storage::disk('public')->delete($currentLogo);
            }
            Setting::set('shop_logo', null);
        }

        ActivityLog::record('settings.updated', 'Shop settings updated');

        return redirect()->route('settings.edit')->with('success', 'Shop settings successfully save ho gayi hain!');
    }
}
