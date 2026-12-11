<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('page_headers')) {
            Schema::create('page_headers', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 60)->unique();
                $table->string('page_label', 100);
                $table->string('pill')->nullable();
                $table->string('title', 500);
                $table->text('subtitle')->nullable();
                $table->string('image_path')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_headers');
    }
};
