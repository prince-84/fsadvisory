<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plot extends Model
{
    protected $fillable = [
        'page_id',
        'title',
        'slug',
        'category',
        'badges',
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
        return url('/plot/' . ltrim((string) $this->slug, '/'));
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = asset('images/hero/slide-1.webp');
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

    public function getLocationLabelAttribute(): string
    {
        if ($this->community) {
            return $this->community->name;
        }
        return trim((string) $this->location);
    }

    public function getExcerptAttribute(): string
    {
        $page = $this->page;
        if (!$page) {
            return '';
        }
        $hero = $page->sections->firstWhere('section_key', 'hero');
        $sub = trim((string) (($hero->content ?? [])['subtitle'] ?? ''));
        if ($sub !== '') {
            return $sub;
        }
        $body = $page->sections->firstWhere('section_key', 'content');
        $html = trim((string) (($body->content ?? [])['html'] ?? ''))
            ?: trim((string) (($body->content ?? [])['long_content'] ?? ''))
            ?: trim((string) (($body->content ?? [])['body'] ?? ''));
        return trim(strip_tags($html));
    }
}

