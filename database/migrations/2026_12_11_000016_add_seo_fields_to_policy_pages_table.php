<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policy_pages')) {
            Schema::table('policy_pages', function (Blueprint $table) {
                if (! Schema::hasColumn('policy_pages', 'meta_keywords')) {
                    $table->string('meta_keywords', 500)->nullable()->after('meta_description');
                }
                if (! Schema::hasColumn('policy_pages', 'canonical_url')) {
                    $table->string('canonical_url', 500)->nullable()->after('meta_keywords');
                }
                if (! Schema::hasColumn('policy_pages', 'og_title')) {
                    $table->string('og_title')->nullable()->after('canonical_url');
                }
                if (! Schema::hasColumn('policy_pages', 'og_description')) {
                    $table->text('og_description')->nullable()->after('og_title');
                }
                if (! Schema::hasColumn('policy_pages', 'og_image')) {
                    $table->string('og_image')->nullable()->after('og_description');
                }
                if (! Schema::hasColumn('policy_pages', 'robots')) {
                    $table->string('robots', 50)->default('index, follow')->after('og_image');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policy_pages')) {
            Schema::table('policy_pages', function (Blueprint $table) {
                foreach (['robots', 'og_image', 'og_description', 'og_title', 'canonical_url', 'meta_keywords'] as $col) {
                    if (Schema::hasColumn('policy_pages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
