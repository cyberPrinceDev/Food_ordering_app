<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\DeliveryZone;
use Illuminate\Support\Str;

class MenuAndZoneSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Delivery Zones (e.g. around Babcock / university area)
        $zones = [
            ['zone_name' => 'Main Campus Halls', 'delivery_fee' => 200.00],
            ['zone_name' => 'Staff Quarters', 'delivery_fee' => 300.00],
            ['zone_name' => 'Off-Campus Close', 'delivery_fee' => 500.00],
        ];

        foreach ($zones as $zone) {
            DeliveryZone::create($zone);
        }

        // 2. Seed Category: Swallows
        $swallowCategory = Category::create([
            'name' => 'Swallows',
            'slug' => Str::slug('Swallows'),
            'is_active' => true,
        ]);

        MenuItem::create([
            'category_id' => $swallowCategory->id,
            'name' => 'Amala',
            'description' => 'Premium soft, fluffy piping hot piping yams.',
            'price' => 400.00,
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $swallowCategory->id,
            'name' => 'Eba',
            'description' => 'Yellow garri prepared cleanly with boiling water.',
            'price' => 300.00,
            'is_available' => true,
        ]);

        // 3. Seed Category: Soups
        $soupCategory = Category::create([
            'name' => 'Local Soups',
            'slug' => Str::slug('Local Soups'),
            'is_active' => true,
        ]);

        MenuItem::create([
            'category_id' => $soupCategory->id,
            'name' => 'Egusi Soup',
            'description' => 'Rich melon seed soup prepared with vegetables and palm oil.',
            'price' => 800.00,
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $soupCategory->id,
            'name' => 'Okazi Soup',
            'description' => 'Authentic thick ground crawling leaf soup loaded with local spices.',
            'price' => 1000.00,
            'is_available' => true,
        ]);
    }
}