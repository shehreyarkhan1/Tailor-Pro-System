<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\MeasurementSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\InvoiceSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {



        $this->call([
            SettingSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            StaffSeeder::class,
            CustomerSeeder::class,
            MeasurementSeeder::class,
            StyleCategorySeeder::class,
            StyleOptionSeeder::class,
            OrderSeeder::class,       // needs Customers, Staff, Measurements, StyleOptions
            InvoiceSeeder::class,

        ]);
    }
}
