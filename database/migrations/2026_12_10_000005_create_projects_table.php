<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('stage', 20)->default('current'); // current | upcoming | past
            $table->string('status_pill')->nullable();
            $table->string('badge_label')->nullable();
            $table->text('short_description')->nullable();
            $table->text('subtitle')->nullable();
            $table->text('overview_text')->nullable();
            $table->string('hero_image')->nullable();

            // Key Specifications
            $table->string('location')->default('Nagpur');
            $table->string('config')->nullable();
            $table->string('floors')->nullable();
            $table->string('flats_per_floor')->nullable();
            $table->string('parking')->nullable();
            $table->string('status_year')->nullable();

            // RERA & Map
            $table->string('rera_number')->nullable();
            $table->string('rera_url')->nullable();
            $table->decimal('map_lat', 10, 7)->nullable();
            $table->decimal('map_lng', 10, 7)->nullable();

            // Dynamic JSON Sections
            $table->json('pillars')->nullable();
            $table->json('amenities')->nullable();
            $table->json('spatial_layouts')->nullable();
            $table->json('gallery')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 500)->nullable();

            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
