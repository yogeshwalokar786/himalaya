<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Blog;
use App\Models\Director;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\MediaItem;
use App\Models\Permission;
use App\Models\PolicyPage;
use App\Models\Project;
use App\Models\Role;
use App\Models\Scheme;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $admin = Auth::guard('admin')->user()->load('role.permissions');

        $safeCount = static function (string $table, callable $callback, int $default = 0): int {
            try {
                return Schema::hasTable($table) ? (int) $callback() : $default;
            } catch (\Throwable $e) {
                return $default;
            }
        };

        $stats = [
            'total_admins' => Admin::count(),
            'active_admins' => Admin::where('is_active', true)->count(),
            'total_roles' => Role::count(),
            'total_permissions' => Permission::count(),
            'projects_total' => $safeCount('projects', fn () => Project::count()),
            'projects_current' => $safeCount('projects', fn () => Project::where('stage', 'current')->count()),
            'projects_upcoming' => $safeCount('projects', fn () => Project::where('stage', 'upcoming')->count()),
            'projects_past' => $safeCount('projects', fn () => Project::where('stage', 'past')->count()),
            'blogs_total' => $safeCount('blogs', fn () => Blog::count()),
            'blogs_published' => $safeCount('blogs', fn () => Blog::where('is_published', true)->count()),
            'jobs_open' => $safeCount('job_postings', fn () => JobPosting::where('is_active', true)->count()),
            'applications_total' => $safeCount('job_applications', fn () => JobApplication::count()),
            'media_total' => $safeCount('media_items', fn () => MediaItem::count()),
            'testimonials_active' => $safeCount('testimonials', fn () => Testimonial::where('is_active', true)->count()),
            'hero_active' => $safeCount('hero_slides', fn () => HeroSlide::where('is_active', true)->count()),
            'schemes_total' => $safeCount('schemes', fn () => Scheme::where('is_active', true)->count()),
            'faqs_total' => $safeCount('faqs', fn () => Faq::where('is_active', true)->count()),
            'directors_total' => $safeCount('directors', fn () => Director::where('is_active', true)->count()),
            'policies_total' => $safeCount('policy_pages', fn () => PolicyPage::where('is_active', true)->count()),
        ];

        $settings = SiteSetting::allCached();
        $trackingKeys = ['gtm_container_id', 'ga4_measurement_id', 'google_ads_id', 'meta_pixel_id', 'clarity_project_id'];
        $activeTrackers = collect($trackingKeys)->filter(fn ($k) => trim((string) ($settings[$k] ?? '')) !== '')->count();
        $sitemapExists = File::exists(public_path('sitemap.xml'));

        $recentProjects = collect();
        try {
            if (Schema::hasTable('projects')) {
                $recentProjects = Project::orderByDesc('updated_at')->orderByDesc('id')->take(6)->get();
            }
        } catch (\Throwable $e) {
            $recentProjects = collect();
        }

        $recentApplications = collect();
        try {
            if (Schema::hasTable('job_applications')) {
                $recentApplications = JobApplication::with('jobPosting')->latest()->take(5)->get();
            }
        } catch (\Throwable $e) {
            $recentApplications = collect();
        }

        $recentAdmins = Admin::with('role')->latest()->take(5)->get();
        $roles = Role::with('permissions')->withCount('admins')->get();

        return view('admin.dashboard', compact(
            'admin',
            'stats',
            'activeTrackers',
            'sitemapExists',
            'recentProjects',
            'recentApplications',
            'recentAdmins',
            'roles'
        ));
    }

    public function staff(): View
    {
        $admin = Auth::guard('admin')->user();
        $staffMembers = Admin::with('role')->orderByDesc('is_super_admin')->orderBy('name')->get();
        $roles = Role::orderBy('id')->get();

        return view('admin.staff', compact('admin', 'staffMembers', 'roles'));
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $role = Role::find($data['role_id']);

        Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'is_active' => $request->boolean('is_active', true),
            'is_super_admin' => $role?->slug === 'super-admin',
        ]);

        return back()->with('success', "Created account for {$data['name']}.");
    }

    public function updateStaff(Request $request, Admin $member): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $current = Auth::guard('admin')->user();
        if ($member->id === $current->id && ! $request->boolean('is_active')) {
            return back()->withErrors(['staff' => 'You cannot deactivate your own active session.']);
        }

        $role = Role::find($data['role_id']);

        $member->update([
            'role_id' => $data['role_id'],
            'is_active' => $request->boolean('is_active'),
            'is_super_admin' => $role?->slug === 'super-admin',
        ]);

        return back()->with('success', "Updated {$member->name}'s role and status.");
    }

    public function destroyStaff(Admin $member): RedirectResponse
    {
        $current = Auth::guard('admin')->user();
        if ($member->id === $current->id) {
            return back()->withErrors(['staff' => 'You cannot delete your own account.']);
        }

        if ($member->isSuperAdmin() && Admin::where('is_super_admin', true)->count() <= 1) {
            return back()->withErrors(['staff' => 'Cannot delete the last Super Admin account.']);
        }

        $name = $member->name;
        $member->delete();

        return back()->with('success', "Removed {$name} from admin/staff.");
    }

    public function roles(): View
    {
        $admin = Auth::guard('admin')->user();
        $roles = Role::with('permissions')->withCount('admins')->orderBy('id')->get();
        $permissions = Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');

        return view('admin.roles', compact('admin', 'roles', 'permissions'));
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $slug = Str::slug($data['name']);
        if (Role::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'is_system' => false,
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);

        return back()->with('success', "Created role '{$role->name}'.");
    }

    public function updateRolePermissions(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);

        return back()->with('success', "Updated permissions for '{$role->name}'.");
    }

    public function destroyRole(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'System roles cannot be deleted.']);
        }

        $name = $role->name;
        $role->delete();

        return back()->with('success', "Deleted role '{$name}'.");
    }
}
