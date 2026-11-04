<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomPricing;
use App\Models\RoomType;

class RoomPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roomTypes = RoomType::all();

        // Monthly rental benchmark rates in USD
        $pricingData = [
            550.00,  // Condo 1-Bedroom (Modern)
            900.00,  // Condo 2-Bedroom (Family)
            1400.00, // Borey Shophouse (Commercial)
            1800.00, // Borey Twin Villa (Gated Estate)
            3200.00, // Executive Single Villa (Luxury)
            2500.00, // Grade A Commercial Office
        ];

        foreach ($roomTypes as $index => $roomType) {
            if (isset($pricingData[$index])) {
                RoomPricing::updateOrCreate(
                    [
                        'room_type_id' => $roomType->id,
                        'pricing_type' => 'night', // maps to lease rate cycle
                    ],
                    [
                        'price' => $pricingData[$index],
                        'currency' => 'USD',
                        'effective_from' => now()->startOfYear()->format('Y-m-d'),
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
