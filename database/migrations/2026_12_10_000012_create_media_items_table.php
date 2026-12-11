<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('media_items')) {
            Schema::create('media_items', function (Blueprint $table) {
                $table->id();
                $table->string('type', 20)->default('clipping');
                $table->string('publication')->nullable();
                $table->string('title')->nullable();
                $table->string('published_date', 100)->nullable();
                $table->string('image_path')->nullable();
                $table->string('video_url', 500)->nullable();
                $table->string('external_url', 500)->nullable();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('media_items');
    }
};
