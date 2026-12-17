<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects') && !Schema::hasColumn('projects', 'category')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('category')->nullable()->after('badges');
            });
        }

        if (Schema::hasTable('listings') && !Schema::hasColumn('listings', 'category')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->string('category')->nullable()->after('badges');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'category')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }

        if (Schema::hasTable('listings') && Schema::hasColumn('listings', 'category')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};

