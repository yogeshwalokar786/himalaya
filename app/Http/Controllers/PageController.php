<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Director;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\MediaItem;
use App\Models\PolicyPage;
use App\Models\Project;
use App\Models\Scheme;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $heroSlides = collect();
        if (Schema::hasTable('hero_slides')) {
            $activeVideo = HeroSlide::where('is_active', true)
                ->where('media_type', 'video')
                ->whereNotNull('video_path')
                ->where('video_path', '!=', '')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            $heroSlides = $activeVideo
                ? collect([$activeVideo])
                : HeroSlide::where('is_active', true)
                    ->where('media_type', 'banner')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
        }

        $hasProjects = Schema::hasTable('projects');

        $allActiveProjects = $hasProjects
            ? Project::where('is_active', true)
                ->orderByRaw("CASE stage WHEN 'current' THEN 1 WHEN 'upcoming' THEN 2 ELSE 3 END")
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get()
            : collect();

        $homeProjects = $allActiveProjects->where('stage', 'current')->take(3)
            ->merge($allActiveProjects->where('stage', 'upcoming')->take(3))
            ->merge($allActiveProjects->where('stage', 'past')->take(6))
            ->unique('id')
            ->take(6)
            ->values();

        if ($homeProjects->count() < 6) {
            $homeProjects = $homeProjects
                ->merge($allActiveProjects->whereNotIn('id', $homeProjects->pluck('id'))->take(6 - $homeProjects->count()))
                ->values();
        }

        $mapProjects = $allActiveProjects
            ->filter(fn ($p) => $p->map_lat !== null && $p->map_lng !== null)
            ->values();

        $testimonials = collect();
        if (Schema::hasTable('testimonials')) {
            try {
                $testimonials = Testimonial::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();
            } catch (\Throwable $e) {
                Log::warning('Failed to load testimonials on home page', ['error' => $e->getMessage()]);
            }
        }

        $schemes = collect();
        if (Schema::hasTable('schemes')) {
            try {
                $schemes = Scheme::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();
            } catch (\Throwable $e) {
                Log::warning('Failed to load schemes on home page', ['error' => $e->getMessage()]);
            }
        }

        $directors = collect();
        if (Schema::hasTable('directors')) {
            try {
                $directors = Director::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            } catch (\Throwable $e) {
                Log::warning('Failed to load directors on home page', ['error' => $e->getMessage()]);
            }
        }

        return view('pages.home', compact('heroSlides', 'homeProjects', 'mapProjects', 'testimonials', 'schemes', 'directors'));
    }

    public function about(): View
    {
        $directors = Schema::hasTable('directors')
            ? Director::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();
        $about = \App\Http\Controllers\Admin\AboutPageController::content();

        return view('pages.about', compact('directors', 'about'));
    }

    public function projects(): View
    {
        $allProjects = Schema::hasTable('projects')
            ? Project::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get()
            : collect();

        $currentProjects = $allProjects->where('stage', 'current')->values();
        $upcomingProjects = $allProjects->where('stage', 'upcoming')->values();
        $pastProjects = $allProjects->where('stage', 'past')->values();

        return view('pages.projects', compact('currentProjects', 'upcomingProjects', 'pastProjects'));
    }

    public function projectShow(string $slug): View
    {
        if (! Schema::hasTable('projects')) {
            abort(404);
        }

        $project = Project::where('is_active', true)->where('slug', $slug)->first();
        if (! $project) {
            abort(404);
        }

        return view('pages.project', compact('project'));
    }

    public function downloadBrochures(string $slug)
    {
        if (! Schema::hasTable('projects')) {
            abort(404);
        }

        $project = Project::where('is_active', true)->where('slug', $slug)->first();
        if (! $project) {
            abort(404);
        }

        $files = array_values(array_filter(
            $project->brochureList(),
            fn ($rel) => File::exists(public_path($rel))
        ));

        if (empty($files)) {
            abort(404);
        }

        if (count($files) === 1) {
            return response()->download(public_path($files[0]));
        }

        if (class_exists(\ZipArchive::class)) {
            $zipName = $project->slug . '-brochures.zip';
            $tmpDir = storage_path('app');
            File::ensureDirectoryExists($tmpDir);
            $zipPath = $tmpDir . DIRECTORY_SEPARATOR . $project->slug . '-' . time() . '-brochures.zip';

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                foreach ($files as $idx => $rel) {
                    $abs = public_path($rel);
                    $entryName = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '-' . basename($abs);
                    $zip->addFile($abs, $entryName);
                }
                $zip->close();

                return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
            }
        }

        return response()->download(public_path($files[0]));
    }

    public function project(Request $request): RedirectResponse
    {
        $slug = trim((string) ($request->query('slug') ?? $request->query('id', '')));
        if ($slug !== '') {
            return redirect()->route('project.show', ['slug' => $slug], 301);
        }

        return redirect()->route('projects', [], 301);
    }

    public function media(): View
    {
        $items = Schema::hasTable('media_items')
            ? MediaItem::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get()
            : collect();

        $featuredVideo = $items->firstWhere('type', 'video');
        $clippings = $items->where('type', 'clipping')->values();

        return view('pages.media', compact('featuredVideo', 'clippings'));
    }

    public function career(): View
    {
        $postings = Schema::hasTable('job_postings')
            ? JobPosting::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get()
            : collect();

        $jobs = $postings->where('type', 'job')->values();
        $internships = $postings->where('type', 'internship')->values();

        return view('pages.career', compact('jobs', 'internships'));
    }

    public function submitCareerApplication(Request $request): JsonResponse|RedirectResponse
    {
        if (! Schema::hasTable('job_applications')) {
            $msg = 'Career applications are temporarily unavailable. Please email careers@himalayainfra.com.';
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 503)
                : back()->withErrors(['career' => $msg]);
        }

        $data = $request->validate([
            'role' => ['required', 'string', 'max:180'],
            'name' => ['required', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:40'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'resume';
            $filename = time() . '-' . $base . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/resumes');
            File::ensureDirectoryExists($dir);
            $file->move($dir, $filename);
            $resumePath = 'uploads/resumes/' . $filename;
        }

        $jobPostingId = Schema::hasTable('job_postings')
            ? JobPosting::where('title', $data['role'])->value('id')
            : null;

        JobApplication::create([
            'job_posting_id' => $jobPostingId,
            'position_title' => $data['role'],
            'applicant_name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'resume_path' => $resumePath,
            'note' => $data['note'] ?? null,
            'status' => 'new',
        ]);

        $message = "Thank you, {$data['name']}! Your application for {$data['role']} has been received by our Nagpur HR team.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function blogs(Request $request, ?string $categorySlug = null): View
    {
        $hasTables = Schema::hasTable('blogs') && Schema::hasTable('blog_categories');
        $activeCategorySlug = trim((string) ($categorySlug ?? $request->query('category', '')));
        $searchQuery = trim((string) $request->query('q', ''));
        $activeCategory = null;

        if (! $hasTables) {
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
            $categories = collect();
            $totalPublished = 0;

            return view('pages.blogs', compact('blogs', 'categories', 'activeCategorySlug', 'activeCategory', 'searchQuery', 'totalPublished'));
        }

        $totalPublished = Blog::where('is_published', true)->count();

        $categories = BlogCategory::where('is_active', true)
            ->withCount(['blogs' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('name')
            ->get()
            ->filter(fn ($cat) => $cat->blogs_count > 0);

        if ($activeCategorySlug !== '') {
            $activeCategory = BlogCategory::where('slug', $activeCategorySlug)->where('is_active', true)->first();
        }

        $blogs = Blog::with('category')
            ->where('is_published', true)
            ->when($activeCategorySlug !== '', function ($q) use ($activeCategorySlug) {
                $q->whereHas('category', fn ($cat) => $cat->where('slug', $activeCategorySlug));
            })
            ->when($searchQuery !== '', function ($q) use ($searchQuery) {
                $q->where(function ($sub) use ($searchQuery) {
                    $sub->where('title', 'like', "%{$searchQuery}%")
                        ->orWhere('excerpt', 'like', "%{$searchQuery}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('pages.blogs', compact('blogs', 'categories', 'activeCategorySlug', 'activeCategory', 'searchQuery', 'totalPublished'));
    }

    public function blogCategory(Request $request, string $slug): View
    {
        return $this->blogs($request, $slug);
    }

    public function blogShow(string $slug): View
    {
        if (! Schema::hasTable('blogs')) {
            abort(404);
        }

        $blog = Blog::with('category')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->first();

        if (! $blog) {
            abort(404);
        }

        $relatedBlogs = Blog::with('category')
            ->where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('pages.blog', compact('blog', 'relatedBlogs'));
    }

    public function blog(Request $request): RedirectResponse
    {
        $slug = trim((string) ($request->query('slug') ?? $request->query('id', '')));

        if ($slug !== '') {
            return redirect()->route('blog.show', ['slug' => $slug], 301);
        }

        return redirect()->route('blogs', [], 301);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function directors(Request $request): View
    {
        $directors = Schema::hasTable('directors')
            ? Director::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $requestedSlug = trim((string) $request->query('director', ''));
        $activeDirector = $directors->firstWhere('slug', $requestedSlug) ?: $directors->first();

        return view('pages.directors', compact('directors', 'activeDirector'));
    }

    public function nriCorner(): View
    {
        $nri = \App\Http\Controllers\Admin\NriCornerController::content();

        return view('pages.nri-corner', compact('nri'));
    }

    public function faqs(): View
    {
        $faqs = Schema::hasTable('faqs')
            ? Faq::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        return view('pages.faqs', compact('faqs'));
    }

    public function policyShow(string $slug): View
    {
        if (! Schema::hasTable('policy_pages')) {
            abort(404);
        }

        $page = PolicyPage::where('is_active', true)->where('slug', $slug)->first();
        if (! $page) {
            abort(404);
        }

        return view('pages.policy', compact('page'));
    }
}
