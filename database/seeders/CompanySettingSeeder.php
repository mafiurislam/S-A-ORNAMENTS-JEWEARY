<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    public function run(): void
    {
        CompanySetting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'S A ORNAMENTS',
                'tagline' => 'Signature Gold, Polki & Fine Diamond Showroom',
                'phone' => '62943 69976',
                'whatsapp_number' => '62943 69976',
                'email' => 'Bhaiazim10@gmail.com',
                'address' => 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.',
                'logo_path' => 'company/sa-ornaments-logo.png',
                'favicon_path' => 'company/sa-ornaments-logo.png',
                'about_title' => 'Crafting Timeless Gold & Royal Heritage in Rajkot',
                'about_description' => "S A ORNAMENTS is a premier luxury jewellery showroom situated at Place Road, Mama Sahab Temple, Rajkot, Gujarat.\n\nEvery ornament in our showroom catalogue reflects generations of Indian karigari, BIS-hallmarked purity, and fine diamond craftsmanship.",
                'copyright_text' => '© ' . date('Y') . ' S A ORNAMENTS. All Rights Reserved.',
                'theme_preset' => 'kisna_royal',
                'primary_color' => '#221361',
                'secondary_color' => '#E4A92C',
                'surface_color' => '#F3F1FE',
                'background_color' => '#FFFFFF',
                'dark_text_color' => '#1E1930',
            ]
        );
    }
}
