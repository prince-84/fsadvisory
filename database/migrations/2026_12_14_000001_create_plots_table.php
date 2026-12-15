<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('plots')) {
            Schema::create('plots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('page_id')->nullable()->constrained('pages')->cascadeOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('status', 30)->default('publish');
                $table->boolean('is_active')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        // Seed default /plot/detail page if not already present
        if (!DB::table('plots')->where('slug', 'detail')->exists()) {
            $now = now();
            $pageId = DB::table('pages')->where('slug', 'plot/detail')->value('id');
            if (!$pageId) {
                $pageId = DB::table('pages')->insertGetId([
                    'title'              => '240 Sq. Yds Prime Residential Plot',
                    'slug'               => 'plot/detail',
                    'in_navbar'          => false,
                    'show_in_projects'   => false,
                    'show_in_commercial' => false,
                    'navbar_order'       => 0,
                    'status'             => 'publish',
                    'is_published'       => true,
                    'meta_title'         => '240 Sq. Yds Prime Residential Plot | FS Real Estate Advisory',
                    'meta_description'   => 'Explore verified plot details, project highlights, amenities, and FAQs with FS Real Estate Advisory.',
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);

                $sections = [
                    [
                        'section_key'  => 'hero',
                        'section_name' => 'Hero Banner & Form',
                        'order'        => 1,
                        'content'      => [
                            'badge'        => 'Residential Plot Detail',
                            'title'        => '240 Sq. Yds Prime Residential Plot – Ready for Possession',
                            'subtitle'     => 'Verified residential plot in a fully developed, gated community with wide carpeted roads, active utilities, and clean transfer documentation.',
                            'bg_image'     => 'images/hero/slide-1.webp',
                            'bg_image_alt' => '240 Sq. Yds Prime Residential Plot',
                        ],
                    ],
                    [
                        'section_key'  => 'highlights',
                        'section_name' => 'Project Highlights',
                        'order'        => 2,
                        'content'      => [
                            'items' => [
                                ['label' => 'Plot Size', 'value' => '240 Sq. Yds'],
                                ['label' => 'Category', 'value' => 'Residential Plot'],
                                ['label' => 'Status', 'value' => 'Ready Possession'],
                                ['label' => 'Facing', 'value' => 'Park / Main Road'],
                                ['label' => 'Asking Price', 'value' => 'PKR 2.85 Crore'],
                                ['label' => 'Documentation', 'value' => 'Verified Leasehold'],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'content',
                        'section_name' => 'Content',
                        'order'        => 3,
                        'content'      => [
                            'long_content' => '<h2>Plot Overview &amp; Specifications</h2><p>This 240 square yards residential plot is positioned on an elevated, fully carpeted street near the community park and central masjid. Surrounding homes are already constructed and inhabited, making it ideal both for immediate family home construction and long-term capital growth.</p><p>All development charges, utility connections, and boundary markings are complete. Buyers receive verified allotment papers and a complete transfer checklist handled directly through FS Real Estate Advisory.</p><h3>Key Plot Details</h3><table><thead><tr><th>Specification</th><th>Details</th><th>Status</th></tr></thead><tbody><tr><td>Plot Size</td><td>240 Sq. Yards (36 x 60 ft)</td><td>Demarcated</td></tr><tr><td>Street Width</td><td>40 ft Carpeted Road</td><td>Completed</td></tr><tr><td>Utilities</td><td>Electricity, Water, Sewerage</td><td>Active</td></tr><tr><td>Transfer Type</td><td>Society / Leasehold Transfer</td><td>Verified</td></tr></tbody></table><h3>Why Consider This Plot?</h3><ul><li>Immediate possession — start house construction right after transfer.</li><li>Close proximity to park, mosque, commercial zone, and main boulevard.</li><li>Zero hidden charges with verified documentation and transparent pricing.</li></ul>',
                        ],
                    ],
                    [
                        'section_key'  => 'amenities',
                        'section_name' => 'Amenities & Facilities',
                        'order'        => 4,
                        'content'      => [
                            'title'    => 'Community & Plot Amenities',
                            'subtitle' => 'Modern infrastructure and everyday conveniences available around this plot.',
                            'items'    => [
                                ['name' => '24/7 Gated Security & CCTV'],
                                ['name' => 'Underground Electricity'],
                                ['name' => 'Wide Carpeted Roads'],
                                ['name' => 'Masjid & Community Center'],
                                ['name' => 'Parks & Jogging Tracks'],
                                ['name' => 'Water & Sewerage Network'],
                                ['name' => 'Commercial Market Access'],
                                ['name' => 'Schools & Healthcare Nearby'],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'faq',
                        'section_name' => 'FAQ Accordion',
                        'order'        => 5,
                        'content'      => [
                            'title'       => 'Frequently Asked Questions',
                            'description' => 'Common questions about plot verification, possession, and booking process.',
                            'items'       => [
                                [
                                    'q' => 'What is the total size and dimension of this plot?',
                                    'a' => 'This residential plot measures 240 square yards (approx. 36 x 60 ft) on a wide paved street with clear boundary demarcation.',
                                ],
                                [
                                    'q' => 'Is possession available for immediate construction?',
                                    'a' => 'Yes, possession is ready and all basic utilities including electricity, water supply, and sewerage lines are operational in this block.',
                                ],
                                [
                                    'q' => 'What documents and verification are provided before booking?',
                                    'a' => 'FS Real Estate Advisory provides complete allotment verification, transfer status check, and a transparent paper trail before any token or down payment.',
                                ],
                                [
                                    'q' => 'Can I schedule a site visit before finalizing?',
                                    'a' => 'Yes. Submit the inquiry form on this page or message us on WhatsApp to arrange a guided site inspection with our property advisor.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'contact',
                        'section_name' => 'Contact & Booking CTA',
                        'order'        => 6,
                        'content'      => [
                            'pretitle'    => "LET'S CONNECT",
                            'heading'     => 'Invest in Your Future',
                            'subtitle'    => 'Connect with our team to explore verified residential and commercial plots tailored to your needs.',
                            'button_text' => 'REQUEST NOW',
                        ],
                    ],
                ];

                foreach ($sections as $sec) {
                    DB::table('page_sections')->insert([
                        'page_id'      => $pageId,
                        'section_key'  => $sec['section_key'],
                        'section_name' => $sec['section_name'],
                        'order'        => $sec['order'],
                        'is_active'    => true,
                        'is_visible'   => true,
                        'content'      => json_encode($sec['content']),
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }

            DB::table('plots')->insert([
                'page_id'    => $pageId,
                'title'      => '240 Sq. Yds Prime Residential Plot',
                'slug'       => 'detail',
                'status'     => 'publish',
                'is_active'  => true,
                'order'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('plots');
    }
};

