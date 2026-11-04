<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Floor;

class FloorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $floors = [
            [
                'floor_number' => 1,
                'name_en' => 'Urban Village Tower B (Hun Sen 60m Blvd)',
                'name_kh' => 'អគារ អឺបាន វីលេច ថាវវើ B (មហាវិថី ហ៊ុន សែន ៦០ម)',
                'is_active' => true,
            ],
            [
                'floor_number' => 2,
                'name_en' => 'BKK1 Premier Residence (Central Hub)',
                'name_kh' => 'អគារប្រណីត បឹងកេងកង១ (បេះដូងពាណិជ្ជកម្ម)',
                'is_active' => true,
            ],
            [
                'floor_number' => 3,
                'name_en' => 'Borey Peng Huoth The Star Diamond',
                'name_kh' => 'បុរី ប៉េង ហួត ដឺស្តា ដាយមិន (ច្បារអំពៅ)',
                'is_active' => true,
            ],
            [
                'floor_number' => 4,
                'name_en' => 'Borey Chip Mong Landmark 271',
                'name_kh' => 'បុរី ជីប ម៉ុង លែនម៉ាក ២៧១ (សែនសុខ)',
                'is_active' => true,
            ],
            [
                'floor_number' => 5,
                'name_en' => 'Chroy Changvar Riverside Zone',
                'name_kh' => 'តំបន់ជ្រោយចង្វារ មាត់ទន្លេ & ម៉ារីណា',
                'is_active' => true,
            ],
            [
                'floor_number' => 6,
                'name_en' => 'Siem Reap Heritage Commercial Hub',
                'name_kh' => 'តំបន់ពាណិជ្ជកម្ម & លំនៅឋានក្រុងសៀមរាប',
                'is_active' => true,
            ],
        ];

        foreach ($floors as $floor) {
            Floor::updateOrCreate(
                ['floor_number' => $floor['floor_number']],
                $floor
            );
        }
    }
}
