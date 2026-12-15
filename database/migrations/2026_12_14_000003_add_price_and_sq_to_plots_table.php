<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plots')) {
            Schema::table('plots', function (Blueprint $table) {
                if (!Schema::hasColumn('plots', 'price')) {
                    $table->string('price')->nullable()->after('badges');
                }
                if (!Schema::hasColumn('plots', 'sq')) {
                    $table->string('sq')->nullable()->after('price');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('plots')) {
            Schema::table('plots', function (Blueprint $table) {
                $cols = array_filter(['price', 'sq'], fn($c) => Schema::hasColumn('plots', $c));
                if (!empty($cols)) {
                    $table->dropColumn(array_values($cols));
                }
            });
        }
    }
};

