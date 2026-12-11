<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function jobs(Request $request): View
    {
        $migrationMissing = ! Schema::hasTable('job_postings');
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));

        $jobs = $migrationMissing
            ? new LengthAwarePaginator([], 0, 12)
            : JobPosting::withCount('applications')
                ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('requirements', 'like', "%{$search}%"))
                ->when(in_array($type, ['job', 'internship'], true), fn ($q) => $q->where('type', $type))
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();

        return view('admin.careers-jobs', compact('jobs', 'migrationMissing', 'search', 'type'));
    }

    public function storeJob(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('job_postings')) {
            return back()->withInput()->withErrors(['job' => 'The job_postings table does not exist yet. Run migrations or import database.sql.']);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:job,internship'],
            'badge' => ['required', 'string', 'max:120'],
            'experience' => ['nullable', 'string', 'max:100'],
            'requirements' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($data['title']) ?: Str::random(8);
        $base = $slug;
        $i = 2;
        while (JobPosting::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        try {
            $job = JobPosting::create([
                'title' => $data['title'],
                'slug' => $slug,
                'type' => $data['type'],
                'badge' => $data['badge'],
                'experience' => $data['experience'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'description' => $data['description'],
                'location' => ($data['location'] ?? null) ?: 'Nagpur, Maharashtra',
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('JobPosting store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['job' => 'Could not save job posting: ' . $e->getMessage()]);
        }

        return back()->with('success', "Added job posting '{$job->title}'.");
    }

    public function updateJob(Request $request, JobPosting $job): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:job,internship'],
            'badge' => ['required', 'string', 'max:120'],
            'experience' => ['nullable', 'string', 'max:100'],
            'requirements' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $job->update([
                'title' => $data['title'],
                'type' => $data['type'],
                'badge' => $data['badge'],
                'experience' => $data['experience'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'description' => $data['description'],
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('JobPosting update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['job' => 'Could not update job posting: ' . $e->getMessage()]);
        }

        return back()->with('success', "Updated '{$job->title}'.");
    }

    public function destroyJob(JobPosting $job): RedirectResponse
    {
        $title = $job->title;
        $job->delete();

        return back()->with('success', "Deleted job posting '{$title}'.");
    }

    public function applications(Request $request): View
    {
        $migrationMissing = ! Schema::hasTable('job_applications');
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $applications = $migrationMissing
            ? new LengthAwarePaginator([], 0, 15)
            : JobApplication::with('jobPosting')
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('applicant_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('position_title', 'like', "%{$search}%");
                    });
                })
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->latest('id')
                ->paginate(15)
                ->withQueryString();

        return view('admin.careers-applications', compact('applications', 'migrationMissing', 'search', 'status'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,shortlisted,interviewed,hired,rejected'],
        ]);

        $application->update(['status' => $data['status']]);

        return back()->with('success', "Updated application status for {$application->applicant_name}.");
    }

    public function destroyApplication(JobApplication $application): RedirectResponse
    {
        if ($application->resume_path && File::exists(public_path($application->resume_path))) {
            File::delete(public_path($application->resume_path));
        }

        $name = $application->applicant_name;
        $application->delete();

        return back()->with('success', "Deleted application from {$name}.");
    }
}
