<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('nri_corner_configs')) {
            Schema::create('nri_corner_configs', function (Blueprint $table) {
                $table->id();
                $table->string('guide_tag')->nullable();
                $table->string('guide_title')->nullable();
                $table->string('steps_tag')->nullable();
                $table->string('steps_title')->nullable();
                $table->text('steps_lead')->nullable();
                $table->string('faqs_tag')->nullable();
                $table->string('faqs_title')->nullable();
                $table->text('faqs_lead')->nullable();
                $table->string('cta_tag')->nullable();
                $table->string('cta_title')->nullable();
                $table->string('cta_wa_text')->nullable();
                $table->text('cta_wa_message')->nullable();
                $table->string('cta_secondary_text')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('nri_pillars')) {
            Schema::create('nri_pillars', function (Blueprint $table) {
                $table->id();
                $table->string('number', 40)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('nri_guide_items')) {
            Schema::create('nri_guide_items', function (Blueprint $table) {
                $table->id();
                $table->string('tab_key', 60);
                $table->string('tab_label');
                $table->string('topic_key')->nullable();
                $table->longText('content')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('nri_steps')) {
            Schema::create('nri_steps', function (Blueprint $table) {
                $table->id();
                $table->string('badge', 60)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('nri_faqs')) {
            Schema::create('nri_faqs', function (Blueprint $table) {
                $table->id();
                $table->text('question');
                $table->longText('answer');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('nri_contacts')) {
            Schema::create('nri_contacts', function (Blueprint $table) {
                $table->id();
                $table->string('role')->nullable();
                $table->string('name');
                $table->string('phone', 60)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_page_configs')) {
            Schema::create('about_page_configs', function (Blueprint $table) {
                $table->id();
                $table->string('overview_image')->nullable();
                $table->string('overview_badge_year', 40)->nullable();
                $table->string('overview_badge_caption')->nullable();
                $table->string('overview_tag')->nullable();
                $table->string('overview_title')->nullable();
                $table->longText('overview_body')->nullable();
                $table->text('overview_quote')->nullable();
                $table->string('vision_pill')->nullable();
                $table->string('vision_title')->nullable();
                $table->text('vision_lead')->nullable();
                $table->string('vision_bg_image')->nullable();
                $table->string('milestones_tag')->nullable();
                $table->string('milestones_title')->nullable();
                $table->string('directors_tag')->nullable();
                $table->string('directors_title')->nullable();
                $table->text('directors_lead')->nullable();
                $table->string('promoter_tag')->nullable();
                $table->string('promoter_title')->nullable();
                $table->text('promoter_lead')->nullable();
                $table->longText('promoter_body')->nullable();
                $table->string('promoter_credentials_label')->nullable();
                $table->string('tete_pill')->nullable();
                $table->string('tete_title')->nullable();
                $table->text('tete_lead')->nullable();
                $table->string('tete_image')->nullable();
                $table->string('tete_quote_tag')->nullable();
                $table->text('tete_quote')->nullable();
                $table->string('tete_quote_author')->nullable();
                $table->string('showcase_tag')->nullable();
                $table->string('showcase_title')->nullable();
                $table->string('showcase_subtitle')->nullable();
                $table->longText('showcase_description')->nullable();
                $table->string('showcase_cta_text')->nullable();
                $table->string('showcase_image')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_metrics')) {
            Schema::create('about_metrics', function (Blueprint $table) {
                $table->id();
                $table->string('value', 60);
                $table->string('label');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_pillars')) {
            Schema::create('about_pillars', function (Blueprint $table) {
                $table->id();
                $table->string('number', 40)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_milestones')) {
            Schema::create('about_milestones', function (Blueprint $table) {
                $table->id();
                $table->string('decade', 40);
                $table->string('year', 40)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_credentials')) {
            Schema::create('about_credentials', function (Blueprint $table) {
                $table->id();
                $table->string('badge', 60)->nullable();
                $table->text('text');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_qas')) {
            Schema::create('about_qas', function (Blueprint $table) {
                $table->id();
                $table->string('number', 40)->nullable();
                $table->text('question');
                $table->longText('answer');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('about_accreditations')) {
            Schema::create('about_accreditations', function (Blueprint $table) {
                $table->id();
                $table->string('tag', 80)->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('about_accreditations');
        Schema::dropIfExists('about_qas');
        Schema::dropIfExists('about_credentials');
        Schema::dropIfExists('about_milestones');
        Schema::dropIfExists('about_pillars');
        Schema::dropIfExists('about_metrics');
        Schema::dropIfExists('about_page_configs');
        Schema::dropIfExists('nri_contacts');
        Schema::dropIfExists('nri_faqs');
        Schema::dropIfExists('nri_steps');
        Schema::dropIfExists('nri_guide_items');
        Schema::dropIfExists('nri_pillars');
        Schema::dropIfExists('nri_corner_configs');
    }
};
