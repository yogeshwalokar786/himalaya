<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (! Schema::hasColumn('projects', 'canonical_url')) {
                    $table->string('canonical_url', 500)->nullable()->after('meta_keywords');
                }
                if (! Schema::hasColumn('projects', 'og_title')) {
                    $table->string('og_title')->nullable()->after('canonical_url');
                }
                if (! Schema::hasColumn('projects', 'og_description')) {
                    $table->text('og_description')->nullable()->after('og_title');
                }
                if (! Schema::hasColumn('projects', 'og_image')) {
                    $table->string('og_image')->nullable()->after('og_description');
                }
                if (! Schema::hasColumn('projects', 'robots')) {
                    $table->string('robots', 50)->default('index, follow')->after('og_image');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                $cols = array_filter([
                    'canonical_url',
                    'og_title',
                    'og_description',
                    'og_image',
                    'robots',
                ], fn ($col) => Schema::hasColumn('projects', $col));

                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
