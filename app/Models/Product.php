<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'product_code',
        'collection_name',
        'design_type',
        'description',
        'main_image',
        'video_path',
        'badge_text',
        'metal_type',
        'gold_purity',
        'gross_weight',
        'net_gold_weight',
        'stone_weight',
        'diamond_weight',
        'stone_type',
        'stone_colour',
        'diamond_quality',
        'making_type',
        'jewellery_finish',
        'hallmark_info',
        'huid',
        'design_number',
        'occasion',
        'gender',
        'custom_specifications',
        'is_new_arrival',
        'is_bestseller',
        'is_our_product',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_new_arrival' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_our_product' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'gross_weight' => 'decimal:3',
            'net_gold_weight' => 'decimal:3',
            'stone_weight' => 'decimal:3',
            'diamond_weight' => 'decimal:3',
            'custom_specifications' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeNewArrival(Builder $query): Builder
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeBestseller(Builder $query): Builder
    {
        return $query->where('is_bestseller', true);
    }

    public function scopeOurProduct(Builder $query): Builder
    {
        return $query->where('is_our_product', true);
    }

    public function getMainImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->main_image);
    }

    public function getVideoUrlAttribute(): ?string
    {
        return MediaHelper::url($this->video_path);
    }

    /**
     * @return array<int, string>
     */
    public function galleryUrls(): array
    {
        $urls = [];
        if ($this->main_image_url) {
            $urls[] = $this->main_image_url;
        }
        foreach ($this->images as $img) {
            if ($img->image_url) {
                $urls[] = $img->image_url;
            }
        }
        return array_values(array_unique($urls));
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function generalInformationRows(): array
    {
        $rows = [];
        $push = function (string $label, ?string $value) use (&$rows) {
            if ($value !== null && trim($value) !== '') {
                $rows[] = ['label' => $label, 'value' => trim($value)];
            }
        };

        $push('Product Name', $this->name);
        $push('Product Code', $this->product_code);
        $push('Category', $this->category?->name);
        $push('Collection Name', $this->collection_name);
        $push('Design Type', $this->design_type);

        return $rows;
    }

    /**
     * @return array<int, array{label: string, value: string, icon: string}>
     */
    public function specificationRows(): array
    {
        $rows = [];
        $formatNum = fn ($num, string $unit) => $num !== null && (float) $num > 0
            ? rtrim(rtrim(number_format((float) $num, 3, '.', ''), '0'), '.') . ' ' . $unit
            : null;

        $candidates = [
            ['Metal Type', $this->metal_type, 'fa-coins'],
            ['Gold Purity', $this->gold_purity, 'fa-certificate'],
            ['Gross Weight', $formatNum($this->gross_weight, 'grams'), 'fa-scale-balanced'],
            ['Net Gold Weight', $formatNum($this->net_gold_weight, 'grams'), 'fa-weight-hanging'],
            ['Stone Weight', $formatNum($this->stone_weight, 'grams'), 'fa-gem'],
            ['Diamond Weight', $formatNum($this->diamond_weight, 'carats'), 'fa-certificate'],
            ['Stone Type', $this->stone_type, 'fa-star'],
            ['Stone Colour', $this->stone_colour, 'fa-palette'],
            ['Diamond Quality', $this->diamond_quality, 'fa-star'],
            ['Making Type', $this->making_type, 'fa-hammer'],
            ['Jewellery Finish', $this->jewellery_finish, 'fa-wand-magic-sparkles'],
            ['Hallmark Information', $this->hallmark_info, 'fa-award'],
            ['BIS Hallmark / HUID', $this->huid, 'fa-shield-halved'],
            ['Design Number', $this->design_number, 'fa-hashtag'],
            ['Occasion', $this->occasion, 'fa-crown'],
            ['Gender', $this->gender, 'fa-user-tie'],
        ];

        foreach ($candidates as [$label, $val, $icon]) {
            if ($val !== null && trim((string) $val) !== '') {
                $rows[] = [
                    'label' => $label,
                    'value' => trim((string) $val),
                    'icon' => $icon,
                ];
            }
        }

        // Append admin-defined custom specification label/value pairs
        foreach ((array) $this->custom_specifications as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            $value = trim((string) ($item['value'] ?? ''));
            if ($label !== '' && $value !== '') {
                $rows[] = [
                    'label' => $label,
                    'value' => $value,
                    'icon' => 'fa-tag',
                ];
            }
        }

        return $rows;
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'jewellery-design';
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
