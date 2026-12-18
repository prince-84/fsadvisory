<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = Page::firstOrCreate(
            ['slug' => 'blogs'],
            [
                'title'            => 'Latest Blogs & Articles',
                'meta_title'       => 'Insights & Articles | Blog | FS Real Estate Advisory',
                'meta_description' => 'Explore the latest real estate updates, market insights, and lifestyle blogs from FS Real Estate Advisory.',
                'status'           => 'publish',
                'is_published'     => true,
                'in_navbar'        => false,
                'navbar_order'     => 0,
            ]
        );

        $sections = [
            [
                'section_key'  => 'hero',
                'section_name' => 'Hero Banner',
                'order'        => 1,
                'content'      => [
                    'badge'    => 'Editorial & Insights',
                    'title'    => 'Latest Blogs & Articles',
                    'subtitle' => 'Stay informed with in-depth analysis, investment opportunities, and property guides.',
                    'bg_image' => '',
                ],
            ],
            [
                'section_key'  => 'faq',
                'section_name' => 'Frequently Asked Questions',
                'order'        => 2,
                'content'      => [
                    'heading'  => 'Frequently Asked Questions',
                    'subtitle' => '',
                    'items'    => [],
                ],
            ],
        ];

        foreach ($sections as $sec) {
            PageSection::firstOrCreate(
                [
                    'page_id'     => $page->id,
                    'section_key' => $sec['section_key'],
                ],
                [
                    'section_name' => $sec['section_name'],
                    'order'        => $sec['order'],
                    'is_active'    => true,
                    'content'      => $sec['content'],
                ]
            );
        }
    }

    public function down(): void
    {
        $page = Page::where('slug', 'blogs')->first();
        if ($page) {
            PageSection::where('page_id', $page->id)->delete();
            $page->delete();
        }
    }
};

