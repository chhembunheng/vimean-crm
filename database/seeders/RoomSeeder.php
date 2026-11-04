<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = [
            // Urban Village Tower B (Hun Sen 60m Blvd) - Floor 1
            ['room_number' => 'UV-1802', 'floor_id' => 1, 'room_type_id' => 2, 'status_id' => 1, 'is_active' => true],
            ['room_number' => 'UV-1205', 'floor_id' => 1, 'room_type_id' => 1, 'status_id' => 2, 'is_active' => true],
            ['room_number' => 'UV-2104', 'floor_id' => 1, 'room_type_id' => 2, 'status_id' => 3, 'is_active' => true],
            ['room_number' => 'UV-0801', 'floor_id' => 1, 'room_type_id' => 1, 'status_id' => 1, 'is_active' => true],

            // BKK1 Premier Residence - Floor 2
            ['room_number' => 'BKK-04A', 'floor_id' => 2, 'room_type_id' => 1, 'status_id' => 1, 'is_active' => true],
            ['room_number' => 'BKK-14B', 'floor_id' => 2, 'room_type_id' => 2, 'status_id' => 2, 'is_active' => true],
            ['room_number' => 'BKK-22P', 'floor_id' => 2, 'room_type_id' => 6, 'status_id' => 2, 'is_active' => true],

            // Borey Peng Huoth The Star Diamond - Floor 3
            ['room_number' => 'PH-TV-18', 'floor_id' => 3, 'room_type_id' => 4, 'status_id' => 2, 'is_active' => true],
            ['room_number' => 'PH-TV-29', 'floor_id' => 3, 'room_type_id' => 4, 'status_id' => 1, 'is_active' => true],
            ['room_number' => 'PH-QV-05', 'floor_id' => 3, 'room_type_id' => 5, 'status_id' => 4, 'is_active' => true],

            // Borey Chip Mong Landmark 271 - Floor 4
            ['room_number' => 'CM-SH-12', 'floor_id' => 4, 'room_type_id' => 3, 'status_id' => 2, 'is_active' => true],
            ['room_number' => 'CM-SH-33', 'floor_id' => 4, 'room_type_id' => 3, 'status_id' => 1, 'is_active' => true],
            ['room_number' => 'CM-TV-07', 'floor_id' => 4, 'room_type_id' => 4, 'status_id' => 3, 'is_active' => true],

            // Chroy Changvar Riverside Zone - Floor 5
            ['room_number' => 'CC-OF-01', 'floor_id' => 5, 'room_type_id' => 6, 'status_id' => 1, 'is_active' => true],
            ['room_number' => 'CC-SH-09', 'floor_id' => 5, 'room_type_id' => 3, 'status_id' => 5, 'is_active' => true],

            // Siem Reap Heritage Commercial Hub - Floor 6
            ['room_number' => 'SR-VIL-03', 'floor_id' => 6, 'room_type_id' => 5, 'status_id' => 2, 'is_active' => true],
            ['room_number' => 'SR-SH-18', 'floor_id' => 6, 'room_type_id' => 3, 'status_id' => 6, 'is_active' => true],
        ];

        foreach ($properties as $prop) {
            Room::updateOrCreate(
                ['room_number' => $prop['room_number']],
                $prop
            );
        }
    }
}
