<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hero_slides')) {
            Schema::table('hero_slides', function (Blueprint $table) {
                if (! Schema::hasColumn('hero_slides', 'primary_btn_color')) {
                    $table->string('primary_btn_color', 20)->nullable()->after('primary_btn_url');
                }
                if (! Schema::hasColumn('hero_slides', 'secondary_btn_color')) {
                    $table->string('secondary_btn_color', 20)->nullable()->after('secondary_btn_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hero_slides')) {
            Schema::table('hero_slides', function (Blueprint $table) {
                $cols = array_filter([
                    'primary_btn_color',
                    'secondary_btn_color',
                ], fn ($col) => Schema::hasColumn('hero_slides', $col));

                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
