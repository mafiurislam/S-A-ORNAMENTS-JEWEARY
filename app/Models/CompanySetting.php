<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'logo_path',
        'favicon_path',
        'about_title',
        'about_description',
        'copyright_text',
        'theme_preset',
        'primary_color',
        'secondary_color',
        'surface_color',
        'background_color',
        'dark_text_color',
    ];

    /**
     * Curated luxury jewellery colour themes selectable from the Admin Dashboard.
     *
     * @return array<string, array{label: string, primary_color: string, secondary_color: string, surface_color: string, background_color: string, dark_text_color: string}>
     */
    public static function themePresets(): array
    {
        return [
            'kisna_royal' => [
                'label' => 'Royal Indigo, Lavender & Gold (Kisna Style)',
                'primary_color' => '#221361',
                'secondary_color' => '#E4A92C',
                'surface_color' => '#F3F1FE',
                'background_color' => '#FFFFFF',
                'dark_text_color' => '#1E1930',
            ],
            'rose_gold' => [
                'label' => 'Royal Rose Pink & Gold',
                'primary_color' => '#8B2252',
                'secondary_color' => '#C9A24A',
                'surface_color' => '#FDF2F6',
                'background_color' => '#FFFDF9',
                'dark_text_color' => '#2A1520',
            ],
            'magenta_champagne' => [
                'label' => 'Velvet Magenta & Champagne Gold',
                'primary_color' => '#6D1840',
                'secondary_color' => '#D4AF37',
                'surface_color' => '#FBEBF1',
                'background_color' => '#FFFCFD',
                'dark_text_color' => '#24101A',
            ],
            'crimson_ivory' => [
                'label' => 'Bridal Ruby Maroon & Gold',
                'primary_color' => '#7A162B',
                'secondary_color' => '#C9A24A',
                'surface_color' => '#FDF0F2',
                'background_color' => '#FFFDFB',
                'dark_text_color' => '#2B1418',
            ],
            'emerald_gold' => [
                'label' => 'Royal Emerald & Antique Gold',
                'primary_color' => '#14523E',
                'secondary_color' => '#C9A24A',
                'surface_color' => '#F1F8F5',
                'background_color' => '#FCFDFC',
                'dark_text_color' => '#162620',
            ],
            'obsidian_gold' => [
                'label' => 'Classic Obsidian & Champagne Gold',
                'primary_color' => '#171717',
                'secondary_color' => '#C9A24A',
                'surface_color' => '#F4EFE5',
                'background_color' => '#FAF8F2',
                'dark_text_color' => '#292929',
            ],
        ];
    }

    public static function current(): self
    {
        return static::first() ?? new static([
            'company_name' => 'S A ORNAMENTS',
            'tagline' => 'Timeless Craftsmanship & Royal Heritage Jewellery',
            'phone' => '62943 69976',
            'email' => 'Bhaiazim10@gmail.com',
            'address' => 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.',
            'about_title' => 'A Legacy of Purity, Craftsmanship & Bespoke Elegance',
            'about_description' => 'Welcome to S A ORNAMENTS, a premier jewellery showroom in Rajkot dedicated to timeless Indian heritage and contemporary fine jewellery.',
            'copyright_text' => '© ' . date('Y') . ' S A ORNAMENTS. All Rights Reserved.',
            'theme_preset' => 'rose_gold',
            'primary_color' => '#8B2252',
            'secondary_color' => '#C9A24A',
            'surface_color' => '#FDF2F6',
            'background_color' => '#FFFDF9',
            'dark_text_color' => '#2A1520',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return MediaHelper::url($this->logo_path);
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return MediaHelper::url($this->favicon_path);
    }
}
