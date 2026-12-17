<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $homePage = Page::where('slug', '/')->first();
        if (!$homePage) {
            return;
        }

        if (PageSection::where('page_id', $homePage->id)->where('section_key', 'watch_stories')->exists()) {
            return;
        }

        $hlSec = PageSection::where('page_id', $homePage->id)->where('section_key', 'highlights')->first();
        $targetOrder = $hlSec ? ((int) $hlSec->order + 1) : 3;

        PageSection::where('page_id', $homePage->id)
            ->where('order', '>=', $targetOrder)
            ->increment('order');

        PageSection::create([
            'page_id'      => $homePage->id,
            'section_key'  => 'watch_stories',
            'section_name' => 'Watch / Instagram Stories',
            'order'        => $targetOrder,
            'is_active'    => true,
            'is_visible'   => true,
            'content'      => [
                'heading'   => 'Watch',
                'subtitle'  => '60-second answers from our team',
                'all_label' => 'All videos',
                'all_url'   => '',
                'items'     => [],
            ],
        ]);
    }

    public function down(): void
    {
        $homePage = Page::where('slug', '/')->first();
        if ($homePage) {
            PageSection::where('page_id', $homePage->id)
                ->where('section_key', 'watch_stories')
                ->delete();
        }
    }
};

