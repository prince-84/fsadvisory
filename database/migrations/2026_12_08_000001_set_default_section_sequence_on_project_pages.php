<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $slugPageIds = \App\Models\Page::whereIn('slug', \App\Models\Page::projectSlugs())->pluck('id')->all();
        $projectPageIds = \App\Models\Project::whereNotNull('page_id')->pluck('page_id')->all();
        $pageIds = array_values(array_unique(array_merge($slugPageIds, $projectPageIds)));

        $preferredOrder = [
            'hero'         => 1,
            'highlights'   => 2,
            'about'        => 3,
            'payment_plan' => 4,
            'floor_plan'   => 5,
            'content'      => 6,
            'amenities'    => 7,
            'gallery'      => 8,
            'master_plan'  => 9,
            'location'     => 10,
            'faq'          => 11,
            'contact'      => 12,
        ];

        foreach ($pageIds as $pageId) {
            $sections = \App\Models\PageSection::where('page_id', $pageId)
                ->orderBy('order')
                ->orderBy('id')
                ->get();

            if ($sections->isEmpty()) {
                continue;
            }

            $sorted = $sections->sortBy(function ($sec) use ($preferredOrder) {
                $key = (string) $sec->section_key;
                if (isset($preferredOrder[$key])) {
                    return $preferredOrder[$key];
                }
                return 1000 + (int) $sec->order;
            })->values();

            foreach ($sorted as $idx => $sec) {
                $newOrder = $idx + 1;
                if ((int) $sec->order !== $newOrder) {
                    DB::table('page_sections')
                        ->where('id', $sec->id)
                        ->update(['order' => $newOrder]);
                }
            }
        }
    }

    public function down(): void
    {
        // Reordering is non-destructive; no rollback needed.
    }
};

