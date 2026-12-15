<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = Page::firstOrCreate(
            ['slug' => 'plots'],
            [
                'title'            => 'Verified Plots in Karachi',
                'is_published'     => true,
                'status'           => 'publish',
                'in_navbar'        => false,
                'meta_title'       => 'Plots for Sale in Karachi | FS Real Estate Advisory',
                'meta_description' => 'Explore verified residential, commercial, corner, and main boulevard plots in Karachi with updated prices, sizes, and transparent documentation.',
            ]
        );

        $defaults = [
            [
                'section_key'  => 'hero',
                'section_name' => 'Hero Banner & Form',
                'order'        => 1,
                'content'      => [
                    'badge'    => 'FS ADVISORY PLOTS',
                    'title'    => 'Verified Plots in Karachi',
                    'subtitle' => 'Explore verified residential, commercial, corner, and main boulevard plots across top communities in Karachi with transparent pricing and clear documentation.',
                    'bg_image' => '/images/Hudayriyat-Island---Marsana-East-Beach---Sign---Sunset-2.webp',
                ],
            ],
            [
                'section_key'  => 'communities',
                'section_name' => 'Community / Project Cards',
                'order'        => 2,
                'content'      => [
                    'heading' => 'Browse Plots by Category',
                ],
            ],
            [
                'section_key'  => 'content',
                'section_name' => 'Content',
                'order'        => 3,
                'content'      => [
                    'html' => '',
                    'body' => '',
                ],
            ],
            [
                'section_key'  => 'faq',
                'section_name' => 'FAQ Accordion',
                'order'        => 4,
                'content'      => [
                    'title'       => 'Frequently Asked Questions',
                    'description' => '',
                    'items'       => [
                        [
                            'q' => 'Are all plots listed on FS Advisory verified?',
                            'a' => 'Yes, every plot listing is checked for allotment status, transfer documentation, and society NOC records before publication.',
                        ],
                        [
                            'q' => 'Can I filter plots by Residential or Commercial category?',
                            'a' => 'Yes, use the category filter buttons above to view Residential, Commercial, Corner, Park Facing, Main Boulevard, or Industrial plots.',
                        ],
                        [
                            'q' => 'How can I book a site visit or request a payment schedule?',
                            'a' => 'Click WhatsApp on any plot card or submit the Request a Call Back form below and our advisor will share verified schedules.',
                        ],
                    ],
                ],
            ],
            [
                'section_key'  => 'contact',
                'section_name' => 'Contact & Booking CTA',
                'order'        => 5,
                'content'      => [
                    'pretitle'      => "LET'S CONNECT",
                    'heading'       => 'Invest in Your Future',
                    'subtitle'      => 'Discover residential and commercial properties across Pakistan. Connect with our team to explore available properties that suit your needs.',
                    'form_small'    => 'REQUEST',
                    'form_large'    => 'A CALL BACK',
                    'submit_button' => 'REQUEST NOW',
                    'bg_image'      => '/images/form image.webp',
                ],
            ],
        ];

        foreach ($defaults as $sec) {
            PageSection::firstOrCreate(
                ['page_id' => $page->id, 'section_key' => $sec['section_key']],
                [
                    'section_name' => $sec['section_name'],
                    'order'        => $sec['order'],
                    'is_active'    => true,
                    'is_visible'   => true,
                    'content'      => $sec['content'],
                ]
            );
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};

