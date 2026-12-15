<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plots')) {
            Schema::table('plots', function (Blueprint $table) {
                if (!Schema::hasColumn('plots', 'community_id')) {
                    $table->foreignId('community_id')->nullable()->after('sq')->constrained('communities')->nullOnDelete();
                }
                if (!Schema::hasColumn('plots', 'location')) {
                    $table->string('location')->nullable()->after('community_id');
                }
            });
        }

        // Add default plot_cards section to any existing plot pages that don't have it yet
        $plotPageIds = DB::table('plots')->whereNotNull('page_id')->pluck('page_id')->all();
        $now = now();
        foreach ($plotPageIds as $pid) {
            if (!DB::table('page_sections')->where('page_id', $pid)->where('section_key', 'plot_cards')->exists()) {
                DB::table('page_sections')->insert([
                    'page_id'      => $pid,
                    'section_key'  => 'plot_cards',
                    'section_name' => 'Plot Cards',
                    'order'        => 5,
                    'is_active'    => true,
                    'is_visible'   => true,
                    'content'      => json_encode([
                        'heading'      => 'Available Plots',
                        'subtitle'     => 'Explore verified residential and commercial plots.',
                        'selected_ids' => [],
                    ]),
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('plots')) {
            Schema::table('plots', function (Blueprint $table) {
                if (Schema::hasColumn('plots', 'community_id')) {
                    $table->dropForeign(['community_id']);
                    $table->dropColumn('community_id');
                }
                if (Schema::hasColumn('plots', 'location')) {
                    $table->dropColumn('location');
                }
            });
        }
    }
};

