<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roomTypes = [
            [
                'name_en' => 'Condo 1-Bedroom (Modern)',
                'name_kh' => 'ខុនដូបន្ទប់គេង ១ (ទំនើប)',
                'description' => 'Prime 1BR condo unit with city views, fully furnished with smart home amenities.',
                'is_active' => true,
                'max_guests' => 2,
            ],
            [
                'name_en' => 'Condo 2-Bedroom (Family)',
                'name_kh' => 'ខុនដូបន្ទប់គេង ២ (គ្រួសារ)',
                'description' => 'Luxury 2BR unit in high-rise development with private balcony and resort pool access.',
                'is_active' => true,
                'max_guests' => 4,
            ],
            [
                'name_en' => 'Borey Shophouse (Commercial)',
                'name_kh' => 'ផ្ទះអាជីវកម្ម បុរី (Shophouse)',
                'description' => '4.5-storey shophouse on main commercial boulevard, ideal for retail and corporate living.',
                'is_active' => true,
                'max_guests' => 6,
            ],
            [
                'name_en' => 'Borey Twin Villa (Gated Estate)',
                'name_kh' => 'វីឡាភ្លោះ បុរី (Twin Villa)',
                'description' => '4-bedroom premium twin villa in prestigious gated community with private parking and garden.',
                'is_active' => true,
                'max_guests' => 6,
            ],
            [
                'name_en' => 'Executive Single Villa (Luxury)',
                'name_kh' => 'វីឡាទោល / Queen Villa (ប្រណីត)',
                'description' => 'Standalone luxury villa with private swimming pool, large compound, and 24/7 security.',
                'is_active' => true,
                'max_guests' => 8,
            ],
            [
                'name_en' => 'Grade A Commercial Office',
                'name_kh' => 'ការិយាល័យពាណិជ្ជកម្មកម្រិត A',
                'description' => 'Premium commercial office floor in central business district with high-speed elevators.',
                'is_active' => true,
                'max_guests' => 20,
            ],
        ];

        foreach ($roomTypes as $roomType) {
            RoomType::updateOrCreate(
                ['name_en' => $roomType['name_en']],
                $roomType
            );
        }
    }
}
