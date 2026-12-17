<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    private function uniqueSlug(string $table, string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $candidate = $slug;
        $counter = 2;

        while (
            \Illuminate\Support\Facades\DB::table($table)
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = "{$slug}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function uploadImage(Request $request, string $field, string $subdir): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = time() . '-' . $baseName . '.' . $file->getClientOriginalExtension();
        $targetDir = public_path("uploads/{$subdir}");
        File::ensureDirectoryExists($targetDir);
        $file->move($targetDir, $filename);

        return "uploads/{$subdir}/{$filename}";
    }

    private function filterExistingColumns(string $table, array $attributes): array
    {
        $columns = array_flip(Schema::getColumnListing($table));

        return array_intersect_key($attributes, $columns);
    }

    private function seoRules(): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'robots' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function categories(Request $request): View
    {
        $migrationMissing = ! Schema::hasTable('blog_categories');
        $search = trim((string) $request->query('q', ''));

        $categories = $migrationMissing
            ? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12)
            : BlogCategory::withCount('blogs')
                ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%"))
                ->orderBy('name')
                ->paginate(12)
                ->withQueryString();

        session(['admin_blog_categories_return_url' => $request->fullUrl()]);

        return view('admin.blog-categories', compact('categories', 'migrationMissing', 'search'));
    }

    public function createCategory(): View
    {
        $category = new BlogCategory(['is_active' => true, 'robots' => 'index, follow']);

        return view('admin.blog-category-form', compact('category'));
    }

    public function editCategory(BlogCategory $category): View
    {
        return view('admin.blog-category-form', compact('category'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('blog_categories')) {
            return back()->withInput()->withErrors(['category' => 'The blog_categories table does not exist yet. Please run migrations or import database.sql.']);
        }

        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:blog_categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->seoRules()));

        $slug = $this->uniqueSlug('blog_categories', ($data['slug'] ?? '') ?: $data['name']);

        try {
            $category = BlogCategory::create($this->filterExistingColumns('blog_categories', [
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                'og_title' => $data['og_title'] ?? null,
                'og_description' => $data['og_description'] ?? null,
                'robots' => $data['robots'] ?? 'index, follow',
            ]));
        } catch (\Throwable $e) {
            Log::error('BlogCategory store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['category' => 'Could not save category: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', "Created blog category '{$category->name}'.");
    }

    public function updateCategory(Request $request, BlogCategory $category): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', Rule::unique('blog_categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->seoRules()));

        $slug = $this->uniqueSlug('blog_categories', ($data['slug'] ?? '') ?: $data['name'], $category->id);

        try {
            $category->update($this->filterExistingColumns('blog_categories', [
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                'og_title' => $data['og_title'] ?? null,
                'og_description' => $data['og_description'] ?? null,
                'robots' => $data['robots'] ?? 'index, follow',
            ]));
        } catch (\Throwable $e) {
            Log::error('BlogCategory update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['category' => 'Could not update category: ' . $e->getMessage()]);
        }

        return redirect()
            ->to(session('admin_blog_categories_return_url', route('admin.blog-categories.index')))
            ->with('success', "Updated blog category '{$category->name}'.");
    }

    public function destroyCategory(BlogCategory $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();

        return redirect()
            ->to(session('admin_blog_categories_return_url', route('admin.blog-categories.index')))
            ->with('success', "Deleted blog category '{$name}'.");
    }

    public function index(Request $request): View
    {
        $migrationMissing = ! Schema::hasTable('blogs') || ! Schema::hasTable('blog_categories');
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $blogs = $migrationMissing
            ? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12)
            : Blog::with('category')
                ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%"))
                ->when($status === 'published', fn ($q) => $q->where('is_published', true))
                ->when($status === 'draft', fn ($q) => $q->where('is_published', false))
                ->latest('published_at')
                ->latest('id')
                ->paginate(12)
                ->withQueryString();

        session(['admin_blogs_return_url' => $request->fullUrl()]);

        return view('admin.blogs', compact('blogs', 'migrationMissing', 'search', 'status'));
    }

    public function create(): View
    {
        $blog = new Blog([
            'author_name' => Auth::guard('admin')->user()?->name,
            'is_published' => true,
            'published_at' => now(),
            'robots' => 'index, follow',
        ]);
        $categories = Schema::hasTable('blog_categories')
            ? BlogCategory::where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('admin.blog-form', compact('blog', 'categories'));
    }

    public function edit(Blog $blog): View
    {
        $categories = BlogCategory::orderBy('name')->get();

        return view('admin.blog-form', compact('blog', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('blogs') || ! Schema::hasTable('blog_categories')) {
            return back()->withInput()->withErrors(['blog' => 'The blogs / blog_categories tables do not exist yet. Please run migrations or import database.sql.']);
        }

        $data = $request->validate(array_merge([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blogs,slug'],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'reading_time' => ['nullable', 'string', 'max:40'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ], $this->seoRules()));

        $slug = $this->uniqueSlug('blogs', ($data['slug'] ?? '') ?: $data['title']);
        $imagePath = $this->uploadImage($request, 'image_file', 'blogs') ?? ($data['image'] ?? null);
        $ogImagePath = $this->uploadImage($request, 'og_image_file', 'blogs') ?? ($data['og_image'] ?? null);
        $published = $request->boolean('is_published');

        $wordCount = str_word_count(strip_tags($data['content'] ?? ''));
        $readingTime = ($data['reading_time'] ?? null) ?: max(1, (int) ceil($wordCount / 200)) . ' min read';

        try {
            $blog = Blog::create($this->filterExistingColumns('blogs', [
                'blog_category_id' => $data['blog_category_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'author_name' => ($data['author_name'] ?? null) ?: Auth::guard('admin')->user()?->name,
                'reading_time' => $readingTime,
                'excerpt' => $data['excerpt'] ?? null,
                'content' => $data['content'] ?? null,
                'image' => $imagePath,
                'image_alt' => $data['image_alt'] ?? null,
                'is_published' => $published,
                'published_at' => $published ? ($data['published_at'] ?? now()) : null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                'og_title' => $data['og_title'] ?? null,
                'og_description' => $data['og_description'] ?? null,
                'og_image' => $ogImagePath,
                'robots' => $data['robots'] ?? 'index, follow',
            ]));
        } catch (\Throwable $e) {
            Log::error('Blog store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['blog' => 'Could not publish article: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Created article '{$blog->title}'.");
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blogs', 'slug')->ignore($blog->id)],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'reading_time' => ['nullable', 'string', 'max:40'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ], $this->seoRules()));

        $slug = $this->uniqueSlug('blogs', ($data['slug'] ?? '') ?: $data['title'], $blog->id);
        $imagePath = $this->uploadImage($request, 'image_file', 'blogs') ?? ($data['image'] ?? $blog->image);
        $ogImagePath = $this->uploadImage($request, 'og_image_file', 'blogs') ?? ($data['og_image'] ?? $blog->og_image);
        $published = $request->boolean('is_published');

        $wordCount = str_word_count(strip_tags($data['content'] ?? ''));
        $readingTime = ($data['reading_time'] ?? null) ?: max(1, (int) ceil($wordCount / 200)) . ' min read';

        try {
            $blog->update($this->filterExistingColumns('blogs', [
                'blog_category_id' => $data['blog_category_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'author_name' => ($data['author_name'] ?? null) ?: $blog->author_name,
                'reading_time' => $readingTime,
                'excerpt' => $data['excerpt'] ?? null,
                'content' => $data['content'] ?? null,
                'image' => $imagePath,
                'image_alt' => $data['image_alt'] ?? null,
                'is_published' => $published,
                'published_at' => $published ? ($data['published_at'] ?? $blog->published_at ?? now()) : null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                'og_title' => $data['og_title'] ?? null,
                'og_description' => $data['og_description'] ?? null,
                'og_image' => $ogImagePath,
                'robots' => $data['robots'] ?? 'index, follow',
            ]));
        } catch (\Throwable $e) {
            Log::error('Blog update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['blog' => 'Could not update article: ' . $e->getMessage()]);
        }

        return redirect()
            ->to(session('admin_blogs_return_url', route('admin.blogs.index')))
            ->with('success', "Updated article '{$blog->title}'.");
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $blog->delete();

        return redirect()
            ->to(session('admin_blogs_return_url', route('admin.blogs.index')))
            ->with('success', "Deleted article '{$title}'.");
    }
}
