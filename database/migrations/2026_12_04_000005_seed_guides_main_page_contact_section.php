<?php

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = Page::where('slug', 'guides')->first();
        if (!$page) {
            return;
        }

        $defaults = [
            'pretitle'   => "LET'S CONNECT",
            'heading'    => 'Request a Call Back',
            'subtitle'   => 'Discover residential and commercial properties across Pakistan with FS Real Estate and Advisory. Connect with our team to explore available properties and get honest guidance on options that suit your needs. Request a call back, and our advisory team will contact you shortly.',
            'form_small' => 'REQUEST',
            'form_large' => 'A CALL BACK',
        ];

        $section = PageSection::firstOrNew([
            'page_id'     => $page->id,
            'section_key' => 'contact',
        ]);

        if (!$section->exists) {
            $section->section_name = 'Contact & CTA';
            $section->order = 5;
            $section->is_active = true;
            $section->is_visible = true;
        }

        $content = is_array($section->content) ? $section->content : [];
        foreach ($defaults as $key => $value) {
            if (!isset($content[$key]) || trim((string) $content[$key]) === '') {
                $content[$key] = $value;
            }
        }
        $section->content = $content;
        $section->save();
    }

    public function down(): void
    {
        // Content defaults are CMS-editable; nothing to roll back.
    }
};

