<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = [
        'page_id',
        'title',
        'slug',
        'category',
        'status',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function getUrlAttribute(): string
    {
        return url('/guide/' . ltrim((string) $this->slug, '/'));
    }

    /**
     * Card image: hero background of the guide detail page (fallback to default overview image).
     */
    public function getImageUrlAttribute(): string
    {
        $fallback = asset('images/hudayriyat-overview.jpg');
        $page = $this->page;
        if (!$page) {
            return $fallback;
        }
        $hero = $page->sections->firstWhere('section_key', 'hero');
        $bg = trim((string) (($hero->content ?? [])['bg_image'] ?? ''));
        if ($bg === '') {
            return $fallback;
        }
        if (str_starts_with($bg, 'http')) {
            return $bg;
        }
        return file_exists(public_path(ltrim($bg, '/'))) ? asset(ltrim($bg, '/')) : $fallback;
    }

    /**
     * Sub label shown in CMS card picker (category name).
     */
    public function getLocationAttribute(): ?string
    {
        return $this->category ?: 'Guide';
    }

    public function getPriceAttribute(): ?string
    {
        return null;
    }
}

