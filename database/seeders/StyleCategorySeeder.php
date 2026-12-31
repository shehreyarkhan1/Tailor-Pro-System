<?php

namespace Database\Seeders;

use App\Models\StyleCategory;
use Illuminate\Database\Seeder;

class StyleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Collar (Gala)', 'code' => 'collar', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Cuff', 'code' => 'cuff', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Placket (Patti)', 'code' => 'placket', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Pocket (Jaib)', 'code' => 'pocket', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Bottom Style (Paincha)', 'code' => 'bottom_style', 'sort_order' => 5, 'is_active' => true],
        ];

        foreach ($categories as $category) {
            StyleCategory::updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }
    }
}
