<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('listings')) {
            Schema::create('listings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('page_id')->nullable()->constrained('pages')->cascadeOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('price')->nullable();
                $table->string('sq')->nullable();
                $table->unsignedBigInteger('community_id')->nullable();
                $table->string('location')->nullable();
                $table->string('status', 30)->default('publish');
                $table->boolean('is_active')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        // Seed default /listing/detail page if not already present
        if (!DB::table('listings')->where('slug', 'detail')->exists()) {
            $now = now();
            $pageId = DB::table('pages')->where('slug', 'listing/detail')->value('id');
            if (!$pageId) {
                $pageId = DB::table('pages')->insertGetId([
                    'title'              => 'Twin House - 500 + 500 Sq. Yards in DHA Karachi',
                    'slug'               => 'listing/detail',
                    'in_navbar'          => false,
                    'show_in_projects'   => false,
                    'show_in_commercial' => false,
                    'navbar_order'       => 0,
                    'status'             => 'publish',
                    'is_published'       => true,
                    'meta_title'         => 'Twin House - 500 + 500 Sq. Yards in DHA Karachi | FS Real Estate Advisory',
                    'meta_description'   => 'Luxurious 1,000 (500+500) Sq. Yards brand new twin bungalow for sale in DHA Phase 7, Karachi.',
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);

                $sections = [
                    [
                        'section_key'  => 'hero',
                        'section_name' => 'Hero Banner & Form',
                        'order'        => 1,
                        'content'      => [
                            'badge'        => 'READY PROPERTY · DHA PHASE 7',
                            'title'        => 'Twin House - 500 + 500 Sq. Yards in DHA Karachi',
                            'subtitle'     => 'Luxurious 1,000 (500+500) Sq. Yards brand new twin bungalow for sale — a perfect blend for two families in DHA Phase 7, Karachi.',
                            'bg_image'     => '/images/al-naseem-villas/gallery-1.webp',
                            'bg_image_alt' => 'Twin House - 500 + 500 Sq. Yards in DHA Karachi',
                        ],
                    ],
                    [
                        'section_key'  => 'gallery',
                        'section_name' => 'Project Gallery',
                        'order'        => 2,
                        'content'      => [
                            'title'       => 'Property Gallery',
                            'description' => '',
                            'images'      => [
                                ['url' => '/images/al-naseem-villas/gallery-1.webp', 'alt' => 'Twin House Exterior View - DHA Phase 7 Karachi'],
                                ['url' => '/images/al-naseem-villas/gallery-2.webp', 'alt' => 'Landscaped Entrance & Garden Walkway'],
                                ['url' => '/images/al-naseem-villas/gallery-3.webp', 'alt' => 'Modern Double-Height Staircase & Lobby'],
                                ['url' => '/images/al-naseem-villas/gallery-4.webp', 'alt' => 'Sunlit Living Room & Floor-to-Ceiling Windows'],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'highlights',
                        'section_name' => 'Listing Highlights',
                        'order'        => 3,
                        'content'      => [
                            'items' => [
                                ['label' => 'Launch Price', 'value' => '0'],
                                ['label' => 'Size', 'value' => '1,000 Sq. Yards'],
                                ['label' => 'Bedrooms', 'value' => '5'],
                                ['label' => 'Bathrooms', 'value' => '6'],
                                ['label' => 'Type', 'value' => 'Bungalow'],
                                ['label' => 'Area', 'value' => 'DHA Phase 7'],
                                ['label' => 'City', 'value' => 'Karachi'],
                                ['label' => 'Status', 'value' => 'Ready to Move'],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'content',
                        'section_name' => 'Content',
                        'order'        => 4,
                        'content'      => [
                            'html' => '<p><strong>Both Houses are exactly the same</strong></p><h2>Twin House - 500 + 500 SQ Yards in DHA Karachi</h2><p><em>Luxurious 1,000 (500 + 500) Sq. Yards brand new house for sale — a perfect blend for two families, thoughtfully designed with modern architecture and premium finishes.</em></p><ul><li><strong>Ground Floor:</strong> 1 Bedroom, 1 Office / Study Room, Drawing, Dining, Designer Kitchen, Sunk Lounge with view of the waterfall &amp; patio.</li><li><strong>First Floor:</strong> 4 Spacious Bedrooms with attached luxury baths, Lounge, Balconies, Pantry Kitchen, Service / Maid &amp; Utility Area.</li><li><strong>Basement:</strong> Huge Hall for family gatherings, dedicated provision for home gym &amp; private theatre, and servant quarter with separate entrance.</li><li>9 ft Tall Solid Mahogany Doors, Imported Kitchens &amp; Appliances, Grohe Sanitary Fixtures, and Covered Area Approx. 8,150 Sq. Ft.</li></ul>',
                        ],
                    ],
                    [
                        'section_key'  => 'amenities',
                        'section_name' => 'Amenities & Facilities',
                        'order'        => 5,
                        'content'      => [
                            'title'    => 'Key Features & Amenities',
                            'subtitle' => 'Premium finishes and modern conveniences included in this residence.',
                            'items'    => [
                                ['name' => '9 ft Tall Solid Mahogany Doors', 'description' => 'Custom-crafted hardwood doors throughout the residence.'],
                                ['name' => 'Imported Kitchens & Appliances', 'description' => 'Designer cabinetry fitted with premium imported appliances.'],
                                ['name' => 'Grohe Sanitary Fixtures', 'description' => 'High-end German sanitary fittings in all bathrooms.'],
                                ['name' => 'CCTV & Smart Security', 'description' => 'Complete surveillance and security system provision.'],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'location',
                        'section_name' => 'Location & Connectivity',
                        'order'        => 6,
                        'content'      => [
                            'title'      => 'Location & Connectivity',
                            'subtitle'   => 'Situated in a prime residential lane of DHA Phase 7, Karachi, offering effortless connectivity to top schools, hospitals, commercial avenues, and coastal leisure destinations.',
                            'categories' => [
                                [
                                    'name'  => 'Education & Schools',
                                    'items' => [
                                        ['name' => 'Karachi Grammar School (Clifton Campus)', 'time' => '10 mins drive'],
                                        ['name' => 'Bay View Academy', 'time' => '8 mins drive'],
                                        ['name' => 'Nixor College', 'time' => '7 mins drive'],
                                    ],
                                ],
                                [
                                    'name'  => 'Healthcare & Hospitals',
                                    'items' => [
                                        ['name' => 'South City Hospital', 'time' => '10 mins drive'],
                                        ['name' => 'Ziauddin Hospital Clifton', 'time' => '12 mins drive'],
                                        ['name' => 'Aga Khan Clifton Medical Centre', 'time' => '11 mins drive'],
                                    ],
                                ],
                                [
                                    'name'  => 'Shopping, Dining & Leisure',
                                    'items' => [
                                        ['name' => 'Dolmen Mall Clifton', 'time' => '10 mins drive'],
                                        ['name' => 'Khayaban-e-Ittehad Commercial', 'time' => '4 mins drive'],
                                        ['name' => 'DHA Golf Club & Marina', 'time' => '12 mins drive'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'section_key'  => 'listing_cards',
                        'section_name' => 'Listing Cards',
                        'order'        => 7,
                        'content'      => [
                            'heading'      => 'More Properties',
                            'subtitle'     => 'READY PROPERTIES',
                            'selected_ids' => [],
                        ],
                    ],
                    [
                        'section_key'  => 'contact',
                        'section_name' => 'Contact & Booking CTA',
                        'order'        => 8,
                        'content'      => [
                            'pretitle'      => "LET'S CONNECT",
                            'heading'       => 'Invest in Your Future',
                            'subtitle'      => 'Discover residential and commercial properties across Pakistan. Connect with our team to explore available properties that suit your needs.',
                            'form_small'    => 'REQUEST',
                            'form_large'    => 'A CALL BACK',
                            'button_text'   => 'SUBMIT REQUEST',
                        ],
                    ],
                ];

                foreach ($sections as $s) {
                    DB::table('page_sections')->insert([
                        'page_id'      => $pageId,
                        'section_key'  => $s['section_key'],
                        'section_name' => $s['section_name'],
                        'order'        => $s['order'],
                        'is_active'    => true,
                        'is_visible'   => true,
                        'content'      => json_encode($s['content']),
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }

            DB::table('listings')->insert([
                'page_id'     => $pageId,
                'title'       => 'Twin House - 500 + 500 Sq. Yards in DHA Karachi',
                'slug'        => 'detail',
                'description' => 'Luxurious 1,000 (500+500) Sq. Yards brand new twin bungalow for sale in DHA Phase 7, Karachi.',
                'price'       => '0',
                'sq'          => '1,000 Sq. Yards',
                'location'    => 'DHA Phase 7, Karachi',
                'status'      => 'publish',
                'is_active'   => true,
                'order'       => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};

