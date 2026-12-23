<?php

namespace Database\Seeders;

use App\Models\ShowcaseSection;
use Illuminate\Database\Seeder;

class ShowcaseSectionSeeder extends Seeder
{
    public function run(): void
    {
        ShowcaseSection::truncate();

        $items = [
            // Discover Special (4 Bento Slots)
            [
                'group_key' => 'discover_special',
                'slot_key' => 'top_left',
                'title' => "MEN'S STUDS",
                'image_path' => 'showcase/discover-studs.jpg',
                'link_url' => '/collections?category=earrings',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'group_key' => 'discover_special',
                'slot_key' => 'top_mid',
                'title' => 'BUY PENDANTS',
                'image_path' => 'showcase/discover-pendant.jpg',
                'link_url' => '/collections?category=pendants',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'group_key' => 'discover_special',
                'slot_key' => 'bottom_wide',
                'title' => "MEN'S KADA & BRACELETS",
                'image_path' => 'showcase/discover-kada.jpg',
                'link_url' => '/collections?category=bracelets',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'group_key' => 'discover_special',
                'slot_key' => 'right_tall',
                'title' => 'EXPLORE 9KT & FINE JEWELLERY',
                'image_path' => 'showcase/discover-9kt.jpg',
                'link_url' => '/collections',
                'sort_order' => 4,
                'is_active' => true,
            ],

            // Explore Collections (2x2 Wide Banners)
            [
                'group_key' => 'explore_collection',
                'slot_key' => 'col_1',
                'title' => 'Vienna Collection',
                'image_path' => 'showcase/collection-vienna.jpg',
                'link_url' => '/collections?category=pendants',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'group_key' => 'explore_collection',
                'slot_key' => 'col_2',
                'title' => 'Esme Collection',
                'image_path' => 'showcase/collection-esme.jpg',
                'link_url' => '/collections?category=necklace',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'group_key' => 'explore_collection',
                'slot_key' => 'col_3',
                'title' => 'Mangalyam Collection',
                'image_path' => 'showcase/collection-mangalyam.jpg',
                'link_url' => '/collections?category=bangles',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'group_key' => 'explore_collection',
                'slot_key' => 'col_4',
                'title' => 'Nura Collection',
                'image_path' => 'showcase/collection-nura.jpg',
                'link_url' => '/collections?category=necklace',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            ShowcaseSection::create($item);
        }
    }
}
