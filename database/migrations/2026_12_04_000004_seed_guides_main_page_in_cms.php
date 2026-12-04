<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = Page::firstOrCreate(
            ['slug' => 'guides'],
            [
                'title'            => 'Property Guides Karachi',
                'meta_title'       => 'Property Guides Karachi | FS Real Estate Advisory',
                'meta_description' => 'Step by step guides to buying, investing and checking property in Karachi, written from verified project prices, payment plans and document checks.',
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
                    'badge'    => 'FS ADVISORY GUIDES',
                    'title'    => 'Property Guides Karachi',
                    'subtitle' => 'Step by step guides to buying, investing and checking property in Karachi, written from verified project prices, payment plans and document checks.',
                    'bg_image' => 'images/Hudayriyat-Island---Marsana-East-Beach---Sign---Sunset-2.jpg',
                ],
            ],
            [
                'section_key'  => 'communities',
                'section_name' => 'Browse Guides by Topic',
                'order'        => 2,
                'content'      => [
                    'heading' => 'Browse Guides by Topic',
                ],
            ],
            [
                'section_key'  => 'content',
                'section_name' => 'Editorial Long Content',
                'order'        => 3,
                'content'      => [
                    'intro' => '',
                    'html'  => '',
                ],
            ],
            [
                'section_key'  => 'faq',
                'section_name' => 'Frequently Asked Questions',
                'order'        => 4,
                'content'      => [
                    'heading'  => 'Frequently Asked Questions',
                    'subtitle' => '',
                    'items'    => [
                        [
                            'question' => 'How do I choose the right property guide to start with?',
                            'answer'   => 'Start with the category that matches your current goal—Buying, Investing, Areas, Legal and Documents, or Payment Plans. Each guide covers a specific topic end-to-end so you do not have to piece together information from multiple pages.',
                        ],
                        [
                            'question' => 'Are the property prices and payment plans in these guides verified?',
                            'answer'   => 'Yes, every guide is prepared using market asking prices, developer payment schedules, and on-ground checks with a clearly noted review date. Final unit prices and terms are always confirmed in writing prior to booking.',
                        ],
                        [
                            'question' => 'What legal documents should I check before buying property in Karachi?',
                            'answer'   => 'You should verify the seller’s ownership title, chain of transfer, society or authority NOC and building approvals, utility clearances, and whether any dues or encumbrances exist on the plot or apartment.',
                        ],
                        [
                            'question' => 'Can overseas Pakistanis follow these guides to buy property remotely?',
                            'answer'   => 'Yes, our Buying and Legal guides include dedicated steps for overseas buyers, covering power of attorney requirements, NICOP documentation, banking channels for remittances, and remote verification.',
                        ],
                        [
                            'question' => 'What is the difference between off-plan and ready-to-move properties?',
                            'answer'   => 'Off-plan properties are purchased during construction with staggered 3 to 5-year installment plans and lower entry prices, while ready properties allow immediate possession or rental income upon full payment.',
                        ],
                        [
                            'question' => 'How often are FS Advisory property guides updated?',
                            'answer'   => 'All guides are reviewed monthly to reflect changes in market asking prices, construction milestones, new NOC approvals, and revised developer installment schedules.',
                        ],
                        [
                            'question' => 'Do these guides replace professional legal or financial advice?',
                            'answer'   => 'No. Our guides provide structured educational and market information, but they do not replace independent legal, tax, or property-specific verification before signing a sale agreement.',
                        ],
                    ],
                ],
            ],
            [
                'section_key'  => 'contact',
                'section_name' => 'Contact & CTA',
                'order'        => 5,
                'content'      => [],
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
                    'is_visible'   => true,
                    'content'      => $sec['content'],
                ]
            );
        }
    }

    public function down(): void
    {
        $page = Page::where('slug', 'guides')->first();
        if ($page) {
            PageSection::where('page_id', $page->id)->delete();
            $page->delete();
        }
    }
};

