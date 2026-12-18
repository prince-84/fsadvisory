<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'page_id',
        'title',
        'slug',
        'description',
        'badges',
        'category',
        'price',
        'sq',
        'community_id',
        'location',
        'latitude',
        'longitude',
        'status',
        'is_active',
        'order',
    ];

    protected $casts = [
        'badges'    => 'array',
        'latitude'  => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function getUrlAttribute(): string
    {
        $prefix = ltrim(Page::listingsMainSlug(), '/');
        return url('/' . $prefix . '/' . ltrim((string) $this->slug, '/'));
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = asset('images/al-naseem-villas/card-gallery-1.webp');
        $page = $this->page;
        if (!$page) {
            return $fallback;
        }

        $hero = $page->sections->firstWhere('section_key', 'hero');
        $bg = trim((string) (($hero->content ?? [])['bg_image'] ?? ''));

        if ($bg === '') {
            $gallery = $page->sections->firstWhere('section_key', 'gallery');
            $gImages = (array) (($gallery->content ?? [])['images'] ?? []);
            foreach ($gImages as $gImg) {
                $candidate = is_array($gImg)
                    ? trim((string) ($gImg['src'] ?? ($gImg['url'] ?? ($gImg['image'] ?? ''))))
                    : trim((string) $gImg);
                if ($candidate !== '') {
                    $bg = $candidate;
                    break;
                }
            }
        }

        if ($bg === '') {
            return $fallback;
        }
        if (str_starts_with($bg, 'http')) {
            return $bg;
        }

        return file_exists(public_path(ltrim($bg, '/'))) ? asset(ltrim($bg, '/')) : $fallback;
    }

    public function getShortDescriptionAttribute(): string
    {
        $desc = trim((string) ($this->description ?? ''));
        if ($desc !== '') {
            return $desc;
        }

        $page = $this->page;
        if ($page) {
            $hero = $page->sections->firstWhere('section_key', 'hero');
            $sub = trim((string) (($hero->content ?? [])['subtitle'] ?? ''));
            if ($sub !== '') {
                return $sub;
            }
            $meta = trim((string) ($page->meta_description ?? ''));
            if ($meta !== '') {
                return $meta;
            }
        }

        return '';
    }

    public function getCardSpecsAttribute(): array
    {
        $specs = [
            'price'    => '',
            'size'     => '',
            'bedrooms' => '',
            'type'     => '',
            'area'     => '',
            'city'     => '',
        ];

        $hlSec = $this->page?->sections?->firstWhere('section_key', 'highlights');
        $items = (array) (($hlSec?->content ?? [])['items'] ?? []);

        foreach ($items as $item) {
            if (!is_array($item)) continue;
            $lbl = strtolower(trim((string) ($item['label'] ?? '')));
            $val = trim((string) ($item['value'] ?? ''));
            if ($lbl === '' || $val === '') continue;

            if (str_contains($lbl, 'price')) {
                $specs['price'] = format_price_display($val);
            } elseif ($lbl === 'size' || str_contains($lbl, 'size')) {
                $specs['size'] = $val;
            } elseif (str_contains($lbl, 'bedroom')) {
                $specs['bedrooms'] = $val;
            } elseif ($lbl === 'type' || str_contains($lbl, 'property type')) {
                $specs['type'] = $val;
            } elseif ($lbl === 'area' || str_contains($lbl, 'location')) {
                $specs['area'] = $val;
            } elseif ($lbl === 'city') {
                $specs['city'] = $val;
            }
        }

        if ($specs['price'] === '' && $this->price !== null && trim((string) $this->price) !== '') {
            $specs['price'] = format_price_display((string) $this->price);
        }
        if ($specs['size'] === '' && !empty($this->sq)) {
            $specs['size'] = (string) $this->sq;
        }

        return $specs;
    }
}

