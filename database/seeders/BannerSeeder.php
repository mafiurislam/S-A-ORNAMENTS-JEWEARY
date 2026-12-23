<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::truncate();

        $banners = [
            [
                'banner_name' => 'Mangalsutra Featured Banner',
                'title' => null,
                'subtitle' => null,
                'desktop_image' => 'banners/kisna-banner-1.jpg',
                'mobile_image' => 'banners/kisna-banner-1.jpg',
                'button_link' => '/collections?category=mangalsutra',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'banner_name' => 'Festive Jewellery Offer Banner',
                'title' => null,
                'subtitle' => null,
                'desktop_image' => 'banners/kisna-banner-2.jpg',
                'mobile_image' => 'banners/kisna-banner-2.jpg',
                'button_link' => '/collections',
                'display_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
