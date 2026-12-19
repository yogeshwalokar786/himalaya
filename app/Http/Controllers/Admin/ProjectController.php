<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\ProjectIcons;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $candidate = $slug;
        $i = 2;

        while (
            Project::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = "{$slug}-{$i}";
            $i++;
        }

        return $candidate;
    }

    private function parseRepeaterData(Request $request): array
    {
        $pillars = collect($request->input('pillars', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['title'] ?? ''))))
            ->map(fn ($row) => [
                'title' => trim((string) $row['title']),
                'description' => trim((string) ($row['description'] ?? '')),
            ])
            ->values()
            ->all();

        $amenities = collect($request->input('amenities', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['title'] ?? ''))))
            ->map(fn ($row) => [
                'icon' => (string) ($row['icon'] ?? 'shield'),
                'custom_icon' => trim((string) ($row['custom_icon'] ?? '')),
                'title' => trim((string) $row['title']),
                'description' => trim((string) ($row['description'] ?? '')),
            ])
            ->values()
            ->all();

        $spatialLayouts = collect($request->input('spatial_layouts', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['heading'] ?? ''))))
            ->map(function ($row) {
                $bulletsRaw = (string) ($row['bullets_text'] ?? '');
                $bullets = collect(preg_split('/\r\n|\r|\n/', $bulletsRaw))
                    ->map(fn ($line) => trim($line))
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'heading' => trim((string) $row['heading']),
                    'description' => trim((string) ($row['description'] ?? '')),
                    'bullets' => $bullets,
                    'image' => trim((string) ($row['image'] ?? '')),
                ];
            })
            ->values()
            ->all();

        $gallery = collect($request->input('gallery', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['image'] ?? ''))))
            ->map(fn ($row) => [
                'image' => trim((string) $row['image']),
                'caption' => trim((string) ($row['caption'] ?? '')),
            ])
            ->values()
            ->all();

        return [$pillars, $amenities, $spatialLayouts, $gallery];
    }

    private function ensureBrochureColumn(): void
    {
        if (Schema::hasTable('projects') && ! Schema::hasColumn('projects', 'brochure_path')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('brochure_path')->nullable()->after('hero_image');
            });
        }
        if (Schema::hasTable('projects') && ! Schema::hasColumn('projects', 'brochures')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->longText('brochures')->nullable()->after('brochure_path');
            });
        }
        if (Schema::hasTable('projects') && ! Schema::hasColumn('projects', 'show_view_btn')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('show_view_btn')->default(true)->after('is_active');
            });
        }
    }

    private function filterExistingColumns(string $table, array $attributes): array
    {
        $columns = array_flip(Schema::getColumnListing($table));

        return array_intersect_key($attributes, $columns);
    }

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $ignoreId ? Rule::unique('projects', 'slug')->ignore($ignoreId) : 'unique:projects,slug'],
            'stage' => ['required', 'in:current,upcoming,past'],
            'status_pill' => ['nullable', 'string', 'max:255'],
            'badge_label' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'subtitle' => ['nullable', 'string'],
            'overview_text' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'string', 'max:255'],
            'brochure_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'brochure_files' => ['nullable', 'array'],
            'brochure_files.*' => ['file', 'mimes:pdf,doc,docx', 'max:20480'],
            'remove_brochure' => ['nullable', 'boolean'],
            'remove_brochures' => ['nullable', 'array'],
            'location' => ['required', 'string', 'max:255'],
            'config' => ['nullable', 'string', 'max:255'],
            'floors' => ['nullable', 'string', 'max:255'],
            'flats_per_floor' => ['nullable', 'string', 'max:255'],
            'parking' => ['nullable', 'string', 'max:255'],
            'status_year' => ['nullable', 'string', 'max:255'],
            'rera_number' => ['nullable', 'string', 'max:255'],
            'rera_url' => ['nullable', 'url', 'max:255'],
            'map_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'map_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'show_view_btn' => ['nullable', 'boolean'],
        ]);
    }

    public function index(Request $request): View
    {
        $migrationMissing = ! Schema::hasTable('projects');
        $search = trim((string) $request->query('q', ''));
        $stage = trim((string) $request->query('stage', ''));

        $projects = $migrationMissing
            ? new LengthAwarePaginator([], 0, 12)
            : Project::when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('location', 'like', "%{$search}%"))
                ->when(in_array($stage, ['current', 'upcoming', 'past'], true), fn ($q) => $q->where('stage', $stage))
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();

        session(['admin_projects_return_url' => $request->fullUrl()]);

        return view('admin.projects', compact('projects', 'migrationMissing', 'search', 'stage'));
    }

    public function create(): View
    {
        $project = new Project([
            'stage' => 'current',
            'location' => 'Nagpur',
            'rera_url' => 'https://maharera.maharashtra.gov.in/',
            'map_lat' => 21.1458,
            'map_lng' => 79.0882,
            'robots' => 'index, follow',
            'is_active' => true,
            'show_view_btn' => true,
            'sort_order' => 0,
            'pillars' => [
                ['title' => 'Cross-Ventilated Design', 'description' => 'Wide sit-out balconies and corner-open planning for abundant natural light and airflow.'],
                ['title' => 'RCC Structural Precision', 'description' => 'Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.'],
                ['title' => 'Sustainable Utilities', 'description' => 'Rainwater harvesting, solar-ready common systems, and landscaped green zones.'],
            ],
            'amenities' => [
                ['icon' => 'shield', 'title' => '24/7 Security & CCTV', 'description' => 'Gated entry, video door phones, and round-the-clock CCTV surveillance.'],
            ],
            'spatial_layouts' => [
                ['heading' => '3D Isometric Floor Plan', 'description' => '', 'bullets' => [], 'image' => ''],
            ],
            'gallery' => [],
        ]);
        $icons = ProjectIcons::all();

        return view('admin.project-form', compact('project', 'icons'));
    }

    public function edit(Project $project): View
    {
        $icons = ProjectIcons::all();

        return view('admin.project-form', compact('project', 'icons'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('projects')) {
            return back()->withInput()->withErrors(['project' => 'The projects table does not exist yet. Run migrations or import database.sql.']);
        }

        $this->ensureBrochureColumn();
        $data = $this->validateProject($request);
        [$pillars, $amenities, $spatialLayouts, $gallery] = $this->parseRepeaterData($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name']);
        $brochures = $this->uploadBrochures($request);
        $brochurePath = $brochures[0] ?? null;

        try {
            $project = Project::create($this->filterExistingColumns('projects', [
                ...$data,
                'slug' => $slug,
                'brochure_path' => $brochurePath,
                'brochures' => $brochures,
                'pillars' => $pillars,
                'amenities' => $amenities,
                'spatial_layouts' => $spatialLayouts,
                'gallery' => $gallery,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
                'show_view_btn' => $request->boolean('show_view_btn', true),
            ]));
        } catch (\Throwable $e) {
            Log::error('Project store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['project' => 'Could not save project: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Created project '{$project->name}'.");
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->ensureBrochureColumn();
        $data = $this->validateProject($request, $project->id);
        [$pillars, $amenities, $spatialLayouts, $gallery] = $this->parseRepeaterData($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name'], $project->id);

        $brochures = $project->brochureList();
        $toRemove = (array) $request->input('remove_brochures', []);
        if ($request->boolean('remove_brochure') && $project->brochure_path) {
            $toRemove[] = $project->brochure_path;
        }
        if (! empty($toRemove)) {
            foreach ($toRemove as $remPath) {
                if (is_string($remPath) && $remPath !== '' && File::exists(public_path($remPath))) {
                    File::delete(public_path($remPath));
                }
            }
            $brochures = array_values(array_filter($brochures, fn ($p) => ! in_array($p, $toRemove, true)));
        }

        $newlyUploaded = $this->uploadBrochures($request);
        if (! empty($newlyUploaded)) {
            $brochures = array_values(array_unique(array_merge($brochures, $newlyUploaded)));
        }
        $brochurePath = $brochures[0] ?? null;

        try {
            $project->update($this->filterExistingColumns('projects', [
                ...$data,
                'slug' => $slug,
                'brochure_path' => $brochurePath,
                'brochures' => $brochures,
                'pillars' => $pillars,
                'amenities' => $amenities,
                'spatial_layouts' => $spatialLayouts,
                'gallery' => $gallery,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
                'show_view_btn' => $request->boolean('show_view_btn'),
            ]));
        } catch (\Throwable $e) {
            Log::error('Project update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['project' => 'Could not update project: ' . $e->getMessage()]);
        }

        return redirect()
            ->to(session('admin_projects_return_url', route('admin.projects.index')))
            ->with('success', "Updated project '{$project->name}'.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $name = $project->name;
        $project->delete();

        return redirect()
            ->to(session('admin_projects_return_url', route('admin.projects.index')))
            ->with('success', "Deleted project '{$name}'.");
    }

    private function uploadBrochures(Request $request): array
    {
        $files = [];
        if ($request->hasFile('brochure_file')) {
            $files[] = $request->file('brochure_file');
        }
        if ($request->hasFile('brochure_files')) {
            foreach ($request->file('brochure_files') as $f) {
                $files[] = $f;
            }
        }

        $paths = [];
        $dir = public_path('uploads/brochures');
        foreach ($files as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'brochure';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $filename = time() . '-' . Str::lower(Str::random(4)) . '-' . $base . '.' . $ext;
            File::ensureDirectoryExists($dir);
            $file->move($dir, $filename);
            $paths[] = 'uploads/brochures/' . $filename;
        }

        return $paths;
    }
}
