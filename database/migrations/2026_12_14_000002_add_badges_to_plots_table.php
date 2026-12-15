<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plots') && !Schema::hasColumn('plots', 'badges')) {
            Schema::table('plots', function (Blueprint $table) {
                $table->json('badges')->nullable()->after('slug');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('plots') && Schema::hasColumn('plots', 'badges')) {
            Schema::table('plots', function (Blueprint $table) {
                $table->dropColumn('badges');
            });
        }
    }
};

