<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    private const CONFIG_FIELDS = [
        'overview_image', 'overview_badge_year', 'overview_badge_caption', 'overview_tag', 'overview_title',
        'overview_body', 'overview_quote', 'vision_pill', 'vision_title', 'vision_lead', 'vision_bg_image',
        'milestones_tag', 'milestones_title', 'directors_tag', 'directors_title', 'directors_lead',
        'promoter_tag', 'promoter_title', 'promoter_lead', 'promoter_body', 'promoter_credentials_label',
        'tete_pill', 'tete_title', 'tete_lead', 'tete_image', 'tete_quote_tag', 'tete_quote', 'tete_quote_author',
        'showcase_tag', 'showcase_title', 'showcase_subtitle', 'showcase_description', 'showcase_cta_text', 'showcase_image',
    ];

    private function ensureTables(): void
    {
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

    public static function emptyStructure(): array
    {
        $data = array_fill_keys(self::CONFIG_FIELDS, '');
        $data['overview_metrics'] = [];
        $data['vision_pillars'] = [];
        $data['milestones'] = [];
        $data['promoter_credentials'] = [];
        $data['tete_qa'] = [];
        $data['accreditations'] = [];

        return $data;
    }

    public static function content(): array
    {
        $data = self::emptyStructure();

        if (Schema::hasTable('about_page_configs')) {
            $config = DB::table('about_page_configs')->first();
            if ($config) {
                foreach (self::CONFIG_FIELDS as $field) {
                    $data[$field] = (string) ($config->{$field} ?? '');
                }
            }
        }

        if (Schema::hasTable('about_metrics')) {
            $data['overview_metrics'] = DB::table('about_metrics')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['value' => (string) $i->value, 'label' => (string) $i->label])->all();
        }
        if (Schema::hasTable('about_pillars')) {
            $data['vision_pillars'] = DB::table('about_pillars')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['number' => (string) ($i->number ?? ''), 'title' => (string) $i->title, 'description' => (string) ($i->description ?? '')])->all();
        }
        if (Schema::hasTable('about_milestones')) {
            $data['milestones'] = DB::table('about_milestones')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['decade' => (string) $i->decade, 'year' => (string) ($i->year ?? ''), 'title' => (string) $i->title, 'description' => (string) ($i->description ?? '')])->all();
        }
        if (Schema::hasTable('about_credentials')) {
            $data['promoter_credentials'] = DB::table('about_credentials')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['badge' => (string) ($i->badge ?? ''), 'text' => (string) $i->text])->all();
        }
        if (Schema::hasTable('about_qas')) {
            $data['tete_qa'] = DB::table('about_qas')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['number' => (string) ($i->number ?? ''), 'question' => (string) $i->question, 'answer' => (string) $i->answer])->all();
        }
        if (Schema::hasTable('about_accreditations')) {
            $data['accreditations'] = DB::table('about_accreditations')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['tag' => (string) ($i->tag ?? ''), 'title' => (string) $i->title, 'description' => (string) ($i->description ?? '')])->all();
        }

        return $data;
    }

    public function index(): View
    {
        $this->ensureTables();
        $data = self::content();

        return view('admin.about-page', compact('data'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureTables();

        DB::transaction(function () use ($request) {
            $attrs = ['updated_at' => now()];
            foreach (self::CONFIG_FIELDS as $f) {
                $attrs[$f] = trim((string) $request->input($f, ''));
            }
            $existing = DB::table('about_page_configs')->first();
            if ($existing) {
                DB::table('about_page_configs')->where('id', $existing->id)->update($attrs);
            } else {
                DB::table('about_page_configs')->insert([...$attrs, 'created_at' => now()]);
            }

            DB::table('about_metrics')->delete();
            $ord = 1;
            foreach ((array) $request->input('overview_metrics', []) as $row) {
                $val = trim((string) ($row['value'] ?? ''));
                $lbl = trim((string) ($row['label'] ?? ''));
                if ($val === '' && $lbl === '') continue;
                DB::table('about_metrics')->insert(['value' => $val, 'label' => $lbl, 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }

            DB::table('about_pillars')->delete();
            $ord = 1;
            foreach ((array) $request->input('vision_pillars', []) as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') continue;
                DB::table('about_pillars')->insert(['number' => trim((string) ($row['number'] ?? '')), 'title' => $title, 'description' => trim((string) ($row['description'] ?? '')), 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }

            DB::table('about_milestones')->delete();
            $ord = 1;
            foreach ((array) $request->input('milestones', []) as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') continue;
                DB::table('about_milestones')->insert(['decade' => trim((string) ($row['decade'] ?? '2020s')), 'year' => trim((string) ($row['year'] ?? '')), 'title' => $title, 'description' => trim((string) ($row['description'] ?? '')), 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }

            DB::table('about_credentials')->delete();
            $ord = 1;
            foreach ((array) $request->input('promoter_credentials', []) as $row) {
                $text = trim((string) ($row['text'] ?? ''));
                if ($text === '') continue;
                DB::table('about_credentials')->insert(['badge' => trim((string) ($row['badge'] ?? '')), 'text' => $text, 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }

            DB::table('about_qas')->delete();
            $ord = 1;
            foreach ((array) $request->input('tete_qa', []) as $row) {
                $q = trim((string) ($row['question'] ?? ''));
                $a = trim((string) ($row['answer'] ?? ''));
                if ($q === '' || $a === '') continue;
                DB::table('about_qas')->insert(['number' => trim((string) ($row['number'] ?? '')), 'question' => $q, 'answer' => $a, 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }

            DB::table('about_accreditations')->delete();
            $ord = 1;
            foreach ((array) $request->input('accreditations', []) as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') continue;
                DB::table('about_accreditations')->insert(['tag' => trim((string) ($row['tag'] ?? '')), 'title' => $title, 'description' => trim((string) ($row['description'] ?? '')), 'sort_order' => $ord++, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }
        });

        return back()->with('success', 'About page saved to separate database tables.');
    }
}
