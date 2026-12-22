<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NriCornerController extends Controller
{
    private function ensureTables(): void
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
    }

    public static function emptyStructure(): array
    {
        return [
            'pillars' => [],
            'guide_tag' => '',
            'guide_title' => '',
            'guide_tabs' => [],
            'steps_tag' => '',
            'steps_title' => '',
            'steps_lead' => '',
            'steps' => [],
            'faqs_tag' => '',
            'faqs_title' => '',
            'faqs_lead' => '',
            'faqs' => [],
            'cta_tag' => '',
            'cta_title' => '',
            'cta_wa_text' => '',
            'cta_wa_message' => '',
            'cta_secondary_text' => '',
            'contacts' => [],
        ];
    }

    public static function content(): array
    {
        $data = self::emptyStructure();

        if (Schema::hasTable('nri_corner_configs')) {
            $config = DB::table('nri_corner_configs')->first();
            if ($config) {
                foreach (['guide_tag', 'guide_title', 'steps_tag', 'steps_title', 'steps_lead', 'faqs_tag', 'faqs_title', 'faqs_lead', 'cta_tag', 'cta_title', 'cta_wa_text', 'cta_wa_message', 'cta_secondary_text'] as $field) {
                    $data[$field] = (string) ($config->{$field} ?? '');
                }
            }
        }

        if (Schema::hasTable('nri_pillars')) {
            $data['pillars'] = DB::table('nri_pillars')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['number' => (string) ($i->number ?? ''), 'title' => (string) $i->title, 'description' => (string) ($i->description ?? '')])
                ->all();
        }

        if (Schema::hasTable('nri_guide_items')) {
            $guideGroups = DB::table('nri_guide_items')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->groupBy(fn ($i) => $i->tab_key ?: 'tab');
            $tabs = [];
            foreach ($guideGroups as $gKey => $rows) {
                $tabs[] = [
                    'key' => (string) $gKey,
                    'label' => (string) ($rows->first()?->tab_label ?: $gKey),
                    'rows' => $rows->map(fn ($r) => ['key' => (string) ($r->topic_key ?? ''), 'text' => (string) ($r->content ?? '')])->values()->all(),
                ];
            }
            $data['guide_tabs'] = $tabs;
        }

        if (Schema::hasTable('nri_steps')) {
            $data['steps'] = DB::table('nri_steps')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['badge' => (string) ($i->badge ?? ''), 'title' => (string) $i->title, 'description' => (string) ($i->description ?? '')])
                ->all();
        }

        if (Schema::hasTable('nri_faqs')) {
            $data['faqs'] = DB::table('nri_faqs')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['question' => (string) $i->question, 'answer' => (string) $i->answer])
                ->all();
        }

        if (Schema::hasTable('nri_contacts')) {
            $data['contacts'] = DB::table('nri_contacts')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($i) => ['role' => (string) ($i->role ?? ''), 'name' => (string) $i->name, 'phone' => (string) ($i->phone ?? '')])
                ->all();
        }

        return $data;
    }

    public function index(): View
    {
        $this->ensureTables();
        $data = self::content();

        return view('admin.nri-corner', compact('data'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureTables();

        DB::transaction(function () use ($request) {
            $cfgAttrs = [
                'guide_tag' => trim((string) $request->input('guide_tag', '')),
                'guide_title' => trim((string) $request->input('guide_title', '')),
                'steps_tag' => trim((string) $request->input('steps_tag', '')),
                'steps_title' => trim((string) $request->input('steps_title', '')),
                'steps_lead' => trim((string) $request->input('steps_lead', '')),
                'faqs_tag' => trim((string) $request->input('faqs_tag', '')),
                'faqs_title' => trim((string) $request->input('faqs_title', '')),
                'faqs_lead' => trim((string) $request->input('faqs_lead', '')),
                'cta_tag' => trim((string) $request->input('cta_tag', '')),
                'cta_title' => trim((string) $request->input('cta_title', '')),
                'cta_wa_text' => trim((string) $request->input('cta_wa_text', '')),
                'cta_wa_message' => trim((string) $request->input('cta_wa_message', '')),
                'cta_secondary_text' => trim((string) $request->input('cta_secondary_text', '')),
                'updated_at' => now(),
            ];
            $existing = DB::table('nri_corner_configs')->first();
            if ($existing) {
                DB::table('nri_corner_configs')->where('id', $existing->id)->update($cfgAttrs);
            } else {
                DB::table('nri_corner_configs')->insert([...$cfgAttrs, 'created_at' => now()]);
            }

            DB::table('nri_pillars')->delete();
            $ord = 1;
            foreach ((array) $request->input('pillars', []) as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') continue;
                DB::table('nri_pillars')->insert([
                    'number' => trim((string) ($row['number'] ?? '')),
                    'title' => $title,
                    'description' => trim((string) ($row['description'] ?? '')),
                    'sort_order' => $ord++,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('nri_guide_items')->delete();
            $ord = 1;
            foreach ((array) $request->input('guide_tabs', []) as $tIdx => $tab) {
                $tabLabel = trim((string) ($tab['label'] ?? ''));
                if ($tabLabel === '') continue;
                $tabKey = trim((string) ($tab['key'] ?? 'tab-' . ($tIdx + 1))) ?: 'tab-' . ($tIdx + 1);
                foreach ((array) ($tab['rows'] ?? []) as $r) {
                    $k = trim((string) ($r['key'] ?? ''));
                    $txt = trim((string) ($r['text'] ?? ''));
                    if ($k === '' && $txt === '') continue;
                    DB::table('nri_guide_items')->insert([
                        'tab_key' => $tabKey,
                        'tab_label' => $tabLabel,
                        'topic_key' => $k,
                        'content' => $txt,
                        'sort_order' => $ord++,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::table('nri_steps')->delete();
            $ord = 1;
            foreach ((array) $request->input('steps', []) as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') continue;
                DB::table('nri_steps')->insert([
                    'badge' => trim((string) ($row['badge'] ?? '')),
                    'title' => $title,
                    'description' => trim((string) ($row['description'] ?? '')),
                    'sort_order' => $ord++,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('nri_faqs')->delete();
            $ord = 1;
            foreach ((array) $request->input('faqs', []) as $row) {
                $q = trim((string) ($row['question'] ?? ''));
                $a = trim((string) ($row['answer'] ?? ''));
                if ($q === '' || $a === '') continue;
                DB::table('nri_faqs')->insert([
                    'question' => $q,
                    'answer' => $a,
                    'sort_order' => $ord++,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('nri_contacts')->delete();
            $ord = 1;
            foreach ((array) $request->input('contacts', []) as $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') continue;
                DB::table('nri_contacts')->insert([
                    'role' => trim((string) ($row['role'] ?? '')),
                    'name' => $name,
                    'phone' => trim((string) ($row['phone'] ?? '')),
                    'sort_order' => $ord++,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'NRI Corner saved to separate database tables.');
    }
}
