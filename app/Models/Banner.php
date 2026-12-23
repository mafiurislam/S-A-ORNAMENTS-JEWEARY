<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public const MAX_BANNERS = 18;

    protected $fillable = [
        'banner_name',
        'title',
        'subtitle',
        'desktop_image',
        'mobile_image',
        'image_url',
        'button_text',
        'button_link',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getDesktopImageUrlAttribute(): ?string
    {
        if (!empty($this->desktop_image)) {
            return MediaHelper::url($this->desktop_image);
        }

        return MediaHelper::url($this->image_url);
    }

    public function getMobileImageUrlAttribute(): ?string
    {
        if (!empty($this->mobile_image)) {
            return MediaHelper::url($this->mobile_image);
        }

        return $this->desktop_image_url;
    }
}
