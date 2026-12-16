<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('listings') && !Schema::hasColumn('listings', 'badges')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->json('badges')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('listings') && Schema::hasColumn('listings', 'badges')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->dropColumn('badges');
            });
        }
    }
};

