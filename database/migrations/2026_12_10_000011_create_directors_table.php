<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('directors')) {
            Schema::create('directors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('role');
                $table->string('badge')->nullable();
                $table->string('kicker')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('credentials')->nullable();
                $table->text('short_bio')->nullable();
                $table->longText('full_bio')->nullable();
                $table->string('image')->nullable();
                $table->json('facts')->nullable();
                $table->string('highlights_title')->nullable();
                $table->json('highlights')->nullable();
                $table->text('quote')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('directors');
    }
};
