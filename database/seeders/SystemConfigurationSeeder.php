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
                'hotel_name_en' => 'Vimean Property (Cambodia)',
                'hotel_name_kh' => 'ក្រុមហ៊ុន វិមាន ប្រផឹធី (ខេមបូឌា)',
                'location_en' => 'Vimean Tower, Preah Norodom Blvd, Sangkat Tonle Bassac, Khan Chamkarmon, Phnom Penh',
                'location_kh' => 'អគារ វិមាន ថាវវើ, មហាវិថី ព្រះនរោត្តម, សង្កាត់ទន្លេបាសាក់, ខណ្ឌចំការមន, ភ្នំពេញ',
                'phone_number' => '+855 23 998 877 / +855 12 778 899',
                'email' => 'info@vimean.com.kh',
                'watermark_title' => 'VIMEAN OS',
                'system_title' => 'Vimean Real Estate CRM & Property Management',
            ]
        );
    }
}
