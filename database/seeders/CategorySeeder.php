<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Rings', 'image' => 'categories/rings.jpg', 'description' => 'Solitaire, cocktail, and everyday gold & diamond rings.'],
            ['name' => 'Earrings', 'image' => 'categories/earrings.jpg', 'description' => 'Studs, drops, jhumkas, and festive earrings.'],
            ['name' => 'Pendants', 'image' => 'categories/pendants.jpg', 'description' => 'Floral, solitaire, and sculptural gold & diamond pendants.'],
            ['name' => 'Bangles', 'image' => 'categories/bangles.jpg', 'description' => 'Handcrafted gold bangles and bridal kadas.'],
            ['name' => 'Bracelets', 'image' => 'categories/bracelets.jpg', 'description' => 'Modern tennis bracelets, kadas, and link designs.'],
            ['name' => 'Mangalsutra', 'image' => 'categories/mangalsutra.jpg', 'description' => 'Classic and contemporary diamond mangalsutras.'],
            ['name' => 'Necklace', 'image' => 'categories/necklace.jpg', 'description' => 'Bridal chokers, haar sets, and fine gold necklaces.'],
            ['name' => 'Nose Wear', 'image' => 'categories/nosewear.jpg', 'description' => 'Delicate diamond nose pins and bridal naths.'],
            ['name' => 'Chain', 'image' => 'categories/chain.jpg', 'description' => 'Solid 22K and 18K handcrafted gold chains.'],
        ];

        Category::whereNotIn('slug', collect($categories)->map(fn ($c) => Str::slug($c['name'])))->delete();

        foreach ($categories as $index => $item) {
            Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
