<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PolicyPage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PolicyPageController extends Controller
{
    private function ensurePolicyPagesTable(): void
    {
        if (! Schema::hasTable('policy_pages')) {
            Schema::create('policy_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('subtitle')->nullable();
                $table->longText('content')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('meta_keywords', 500)->nullable();
                $table->string('canonical_url', 500)->nullable();
                $table->string('og_title')->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image')->nullable();
                $table->string('robots', 50)->default('index, follow');
                $table->boolean('show_in_footer')->default(true);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            return;
        }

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

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(6);
        $candidate = $slug;
        $i = 2;

        while (
            PolicyPage::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $slug . '-' . $i;
            $i++;
        }

        return $candidate;
    }

    private function validatePolicy(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('policy_pages', 'slug')->ignore($ignoreId),
            ],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:1000'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:50'],
            'show_in_footer' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public function index(): View
    {
        $this->ensurePolicyPagesTable();

        $pages = PolicyPage::orderBy('sort_order')->orderBy('id')->paginate(15)->withQueryString();

        session(['admin_policy_pages_return_url' => request()->fullUrl()]);

        return view('admin.policy-pages', compact('pages'));
    }

    public function create(): View
    {
        $this->ensurePolicyPagesTable();

        $page = new PolicyPage([
            'show_in_footer' => true,
            'robots' => 'index, follow',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.policy-page-form', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensurePolicyPagesTable();
        $data = $this->validatePolicy($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title']);

        try {
            $page = PolicyPage::create([
                ...$data,
                'slug' => $slug,
                'robots' => ($data['robots'] ?? '') ?: 'index, follow',
                'show_in_footer' => $request->boolean('show_in_footer', true),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Policy page create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['policy' => 'Could not save policy page: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('admin.policy-pages.index')
            ->with('success', "Created '{$page->title}'.");
    }

    public function edit(PolicyPage $policyPage): View
    {
        $this->ensurePolicyPagesTable();

        return view('admin.policy-page-form', ['page' => $policyPage]);
    }

    public function update(Request $request, PolicyPage $policyPage): RedirectResponse
    {
        $this->ensurePolicyPagesTable();
        $data = $this->validatePolicy($request, $policyPage->id);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title'], $policyPage->id);

        try {
            $policyPage->update([
                ...$data,
                'slug' => $slug,
                'robots' => ($data['robots'] ?? '') ?: 'index, follow',
                'show_in_footer' => $request->boolean('show_in_footer'),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Policy page update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['policy' => 'Could not update policy page: ' . $e->getMessage()]);
        }

        return redirect()
            ->to(session('admin_policy_pages_return_url', route('admin.policy-pages.index')))
            ->with('success', "Updated '{$policyPage->title}'.");
    }

    public function destroy(PolicyPage $policyPage): RedirectResponse
    {
        $title = $policyPage->title;
        $policyPage->delete();

        return redirect()
            ->to(session('admin_policy_pages_return_url', route('admin.policy-pages.index')))
            ->with('success', "Deleted '{$title}'.");
    }
}
