<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blog_categories')) {
            Schema::table('blog_categories', function (Blueprint $table) {
                if (! Schema::hasColumn('blog_categories', 'meta_title')) {
                    $table->string('meta_title')->nullable()->after('is_active');
                }
                if (! Schema::hasColumn('blog_categories', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
                if (! Schema::hasColumn('blog_categories', 'meta_keywords')) {
                    $table->string('meta_keywords')->nullable()->after('meta_description');
                }
                if (! Schema::hasColumn('blog_categories', 'canonical_url')) {
                    $table->string('canonical_url')->nullable()->after('meta_keywords');
                }
                if (! Schema::hasColumn('blog_categories', 'og_title')) {
                    $table->string('og_title')->nullable()->after('canonical_url');
                }
                if (! Schema::hasColumn('blog_categories', 'og_description')) {
                    $table->text('og_description')->nullable()->after('og_title');
                }
                if (! Schema::hasColumn('blog_categories', 'robots')) {
                    $table->string('robots', 50)->default('index, follow')->after('og_description');
                }
            });
        }

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (! Schema::hasColumn('blogs', 'image_alt')) {
                    $table->string('image_alt')->nullable()->after('image');
                }
                if (! Schema::hasColumn('blogs', 'reading_time')) {
                    $table->string('reading_time', 40)->nullable()->after('author_name');
                }
                if (! Schema::hasColumn('blogs', 'meta_title')) {
                    $table->string('meta_title')->nullable()->after('published_at');
                }
                if (! Schema::hasColumn('blogs', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
                if (! Schema::hasColumn('blogs', 'meta_keywords')) {
                    $table->string('meta_keywords')->nullable()->after('meta_description');
                }
                if (! Schema::hasColumn('blogs', 'canonical_url')) {
                    $table->string('canonical_url')->nullable()->after('meta_keywords');
                }
                if (! Schema::hasColumn('blogs', 'og_title')) {
                    $table->string('og_title')->nullable()->after('canonical_url');
                }
                if (! Schema::hasColumn('blogs', 'og_description')) {
                    $table->text('og_description')->nullable()->after('og_title');
                }
                if (! Schema::hasColumn('blogs', 'og_image')) {
                    $table->string('og_image')->nullable()->after('og_description');
                }
                if (! Schema::hasColumn('blogs', 'robots')) {
                    $table->string('robots', 50)->default('index, follow')->after('og_image');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blog_categories')) {
            Schema::table('blog_categories', function (Blueprint $table) {
                $cols = array_filter([
                    'meta_title',
                    'meta_description',
                    'meta_keywords',
                    'canonical_url',
                    'og_title',
                    'og_description',
                    'robots',
                ], fn ($col) => Schema::hasColumn('blog_categories', $col));

                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $cols = array_filter([
                    'image_alt',
                    'reading_time',
                    'meta_title',
                    'meta_description',
                    'meta_keywords',
                    'canonical_url',
                    'og_title',
                    'og_description',
                    'og_image',
                    'robots',
                ], fn ($col) => Schema::hasColumn('blogs', $col));

                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
