<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['layouts.app', 'invoices.show', 'invoices.receipt', 'orders.job-card', 'orders.create', 'tracking.show'],
            function ($view): void {
                $view->with('shopSettings', [
                    'name' => Setting::get('shop_name', config('app.name', 'Darzi Pro')),
                    'tagline' => Setting::get('shop_tagline', 'KPK Tailor Suite'),
                    'phone' => Setting::get('shop_phone', ''),
                    'whatsapp' => Setting::get('shop_whatsapp', ''),
                    'city' => Setting::get('shop_city', 'Peshawar, KPK'),
                    'address' => Setting::get('shop_address', ''),
                    'currency' => Setting::get('currency_symbol', 'Rs.'),
                    'default_delivery_days' => (int) Setting::get('default_delivery_days', 5),
                    'invoice_footer' => Setting::get('invoice_footer', 'Shukriya! Darzi Pro apki khidmat mein hazir hai.'),
                    'logo_url' => Setting::logoUrl(),
                ]);
            }
        );
    }
}
