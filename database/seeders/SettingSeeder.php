<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'shop_name' => 'Darzi Pro',
            'shop_tagline' => 'KPK Tailor Suite',
            'shop_phone' => '0300-1234567',
            'shop_whatsapp' => '0300-1234567',
            'shop_city' => 'Peshawar, KPK',
            'shop_address' => 'University Road, Peshawar',
            'currency_symbol' => 'Rs.',
            'default_delivery_days' => '5',
            'invoice_footer' => 'Shukriya! Darzi Pro apki khidmat mein hazir hai.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Setting::clearCache();
    }
}
