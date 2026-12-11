<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schemes')) {
            Schema::table('schemes', function (Blueprint $table) {
                if (! Schema::hasColumn('schemes', 'design_style')) {
                    $table->string('design_style', 30)->default('auto')->after('name');
                }
                if (! Schema::hasColumn('schemes', 'subtitle')) {
                    $table->string('subtitle', 120)->nullable()->after('design_style');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('schemes')) {
            Schema::table('schemes', function (Blueprint $table) {
                if (Schema::hasColumn('schemes', 'subtitle')) {
                    $table->dropColumn('subtitle');
                }
                if (Schema::hasColumn('schemes', 'design_style')) {
                    $table->dropColumn('design_style');
                }
            });
        }
    }
};
