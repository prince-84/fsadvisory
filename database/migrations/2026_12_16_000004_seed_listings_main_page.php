<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = Page::firstOrCreate(
            ['slug' => 'listings'],
            [
                'title'            => 'Property Listings in Karachi',
                'is_published'     => true,
                'status'           => 'publish',
                'in_navbar'        => false,
                'meta_title'       => 'Property Listings in Karachi | FS Real Estate Advisory',
                'meta_description' => 'Explore verified houses, bungalows, apartments, and commercial listings in Karachi with transparent pricing and advisory support.',
            ]
        );

        $defaults = [
            [
                'section_key'  => 'hero',
                'section_name' => 'Hero Banner & Form',
                'order'        => 1,
                'content'      => [
                    'badge'    => 'FS ADVISORY LISTINGS',
                    'title'    => 'Ready Properties & Verified Listings',
                    'subtitle' => 'Discover handpicked residential bungalows, modern apartments, and commercial properties across Karachi with verified documentation.',
                    'bg_image' => '/images/al-naseem-villas/gallery-1.webp',
                ],
            ],
            [
                'section_key'  => 'listing_cards',
                'section_name' => 'Listing Cards',
                'order'        => 2,
                'content'      => [
                    'heading'  => 'Featured Property Listings',
                    'subtitle' => 'READY PROPERTIES',
                ],
            ],
            [
                'section_key'  => 'content',
                'section_name' => 'Content',
                'order'        => 3,
                'content'      => [
                    'intro' => '<h2>Explore Verified Ready Properties</h2><p>Browse our curated selection of ready-to-move houses, luxury bungalows, and investment properties in prime neighbourhoods of Karachi. Every listing is vetted by FS Real Estate Advisory for clear title and transparent pricing.</p>',
                    'html'  => '<h2>Why Buy Through FS Real Estate Advisory?</h2><p>Finding the right ready property requires verified market valuation, clean transfer documentation, and trusted local expertise. Our advisory team inspects every property listing to ensure complete peace of mind for families and investors alike.</p><ul><li><strong>Verified Ownership:</strong> All allotment and lease documents are pre-checked before listing.</li><li><strong>Transparent Pricing:</strong> Direct owner pricing with zero hidden charges.</li><li><strong>End-to-End Transfer Support:</strong> Dedicated assistance from site visit to final possession.</li></ul>',
                    'body'  => '',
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
                            'q' => 'Are all property listings on FS Advisory verified?',
                            'a' => 'Yes, every listing is reviewed for ownership documentation, society transfer status, and current market valuation before being published.',
                        ],
                        [
                            'q' => 'What does "Ask for Price" mean on a listing?',
                            'a' => 'For select exclusive properties, pricing is shared directly upon inquiry to ensure you receive the most updated owner terms.',
                        ],
                        [
                            'q' => 'How can I schedule a viewing for a listed property?',
                            'a' => 'Open any listing detail page and submit the sidebar inquiry form or click WhatsApp to arrange a private viewing with our advisor.',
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

        foreach ($defaults as $def) {
            PageSection::firstOrCreate(
                [
                    'page_id'     => $page->id,
                    'section_key' => $def['section_key'],
                ],
                [
                    'section_name' => $def['section_name'],
                    'order'        => $def['order'],
                    'is_active'    => true,
                    'is_visible'   => true,
                    'content'      => $def['content'],
                ]
            );
        }
    }

    public function down(): void
    {
        $page = Page::where('slug', 'listings')->first();
        if ($page) {
            $page->delete();
        }
    }
};

