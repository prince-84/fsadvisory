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
            'hero',
            'highlights',
            'about',
            'payment_plan',
            'floor_plan',
            'content',
            'amenities',
            'gallery',
            'master_plan',
            'location',
            'faq',
            'contact',
        ];

        foreach ($pageIds as $pageId) {
            $sections = \App\Models\PageSection::where('page_id', $pageId)
                ->orderBy('order')
                ->orderBy('id')
                ->get();

            if ($sections->isEmpty()) {
                continue;
            }

            $amenities = $sections->firstWhere('section_key', 'amenities');
            if (!$amenities) {
                continue;
            }

            // Remove amenities and re-insert right after content (or before gallery if content is missing)
            $remaining = $sections->reject(fn($s) => $s->id === $amenities->id)->values();
            $ordered = collect();
            $inserted = false;

            foreach ($remaining as $sec) {
                if (!$inserted && $sec->section_key === 'gallery') {
                    $ordered->push($amenities);
                    $inserted = true;
                }
                $ordered->push($sec);
                if (!$inserted && $sec->section_key === 'content') {
                    $ordered->push($amenities);
                    $inserted = true;
                }
            }

            if (!$inserted) {
                $ordered->push($amenities);
            }

            foreach ($ordered->values() as $idx => $sec) {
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
        // Reordering is non-destructive; no schema rollback needed.
    }
};

