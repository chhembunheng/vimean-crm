<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Settings\SystemConfiguration;

class SystemConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemConfiguration::updateOrCreate(
            ['id' => 1],
            [
                'hotel_name_en' => 'Pointer Property (Cambodia)',
                'hotel_name_kh' => 'ក្រុមហ៊ុន ភ័ញធ័រ ប្រផឹធី (ខេមបូឌា)',
                'location_en' => 'Office U7, 1st Floor, The Point Community Mall, #113C, Mao Tse Toung Blvd (245), Tuol Svay Prey 1, BKK, Phnom Penh',
                'location_kh' => 'ការិយាល័យ U7, ជាន់ទី១, អគារ ដឹ ភ័ញ ខមម្ញូនីធី ម៉ល, #113C មហាវិថី ម៉ៅសេទុង (២៤៥), សង្កាត់ទួលស្វាយព្រៃ១, ខណ្ឌបឹងកេងកង, ភ្នំពេញ',
                'phone_number' => '+855 10 887 336 / +855 17 887 336',
                'email' => 'info@pointerasia.com',
                'watermark_title' => 'POINTER ASIA',
                'system_title' => 'Pointer Real Estate CRM & Property Management',
            ]
        );
    }
}
