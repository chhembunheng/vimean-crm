<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomStatus;

class RoomStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roomStatuses = [
            [
                'name_en' => 'Available',
                'name_kh' => 'ទំនេរ (Available)',
                'description' => 'Listing is verified and ready for lease or purchase',
                'color' => '#10b981',
                'is_active' => true,
            ],
            [
                'name_en' => 'Rented',
                'name_kh' => 'ជួលរួច (Occupied)',
                'description' => 'Unit is under active tenancy agreement with tenant',
                'color' => '#2563eb',
                'is_active' => true,
            ],
            [
                'name_en' => 'Reserved',
                'name_kh' => 'កក់ប្រាក់រួច (Reserved)',
                'description' => 'Booking deposit received, contract execution pending',
                'color' => '#f59e0b',
                'is_active' => true,
            ],
            [
                'name_en' => 'Sold',
                'name_kh' => 'លក់ដាច់ (Sold)',
                'description' => 'Sales contract signed and ownership title transferred',
                'color' => '#8b5cf6',
                'is_active' => true,
            ],
            [
                'name_en' => 'Maintenance',
                'name_kh' => 'កំពុងជួសជុល (Maintenance)',
                'description' => 'Property undergoing renovation, AC servicing, or inspection',
                'color' => '#ef4444',
                'is_active' => true,
            ],
            [
                'name_en' => 'Turnover Prep',
                'name_kh' => 'កំពុងរៀបចំ (Turnover)',
                'description' => 'Deep cleaning and move-in handover preparation',
                'color' => '#06b6d4',
                'is_active' => true,
            ],
        ];

        foreach ($roomStatuses as $roomStatus) {
            RoomStatus::updateOrCreate(
                ['name_en' => $roomStatus['name_en']],
                $roomStatus
            );
        }
    }
}
