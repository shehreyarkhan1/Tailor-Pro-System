<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Measurement;
use Illuminate\Database\Seeder;

class MeasurementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::all()->each(function (Customer $customer) {
            if ($customer->measurements()->exists()) {
                return;
            }

            $isKids = $customer->gender === 'kids';

            Measurement::create([
                'customer_id' => $customer->id,
                'garment_type' => $isKids ? 'kids_wear' : 'shalwar_qameez',
                'length' => $isKids ? rand(24, 30) : rand(38, 44),
                'chest' => $isKids ? rand(24, 30) : rand(36, 44),
                'waist' => $isKids ? rand(22, 27) : rand(30, 38),
                'hips' => $isKids ? rand(25, 31) : rand(38, 44),
                'shoulder' => $isKids ? rand(11, 14) : rand(17, 21),
                'sleeve_length' => $isKids ? rand(14, 18) : rand(22, 25),
                'collar' => $isKids ? rand(11, 13) : rand(15, 17),
                'armhole' => $isKids ? rand(12, 15) : rand(18, 22),
                'bicep' => $isKids ? rand(9, 11) : rand(12, 16),
                'shalwar_length' => $isKids ? rand(24, 30) : rand(38, 42),
                'paincha' => $isKids ? rand(10, 12) : rand(14, 18),
                'style_notes' => $isKids
                    ? 'Comfortable loose fit for kids wear.'
                    : 'Standard KPK fitting with neat stitching.',
            ]);
        });
    }
}
