<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    private function uploadVideo(Request $request, string $field): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'hero-video';
        $filename = time() . '-' . $base . '.' . $file->getClientOriginalExtension();
        $dir = public_path('uploads/videos');
        File::ensureDirectoryExists($dir);
        $file->move($dir, $filename);

        return 'uploads/videos/' . $filename;
    }

    private function filterExistingColumns(string $table, array $attributes): array
    {
        $columns = array_flip(Schema::getColumnListing($table));

        return array_intersect_key($attributes, $columns);
    }

    public function index(): View
    {
        $migrationMissing = ! Schema::hasTable('hero_slides');
        $slides = $migrationMissing
            ? collect()
            : HeroSlide::orderBy('sort_order')->orderBy('id')->get();

        $activeVideoCount = $slides->where('is_active', true)->where('media_type', 'video')->filter(fn ($s) => ! empty($s->video_path))->count();
        $activeBannerCount = $slides->where('is_active', true)->where('media_type', 'banner')->count();

        return view('admin.hero-slides', compact('slides', 'migrationMissing', 'activeVideoCount', 'activeBannerCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('hero_slides')) {
            return back()->withInput()->withErrors(['slide' => 'The hero_slides table does not exist yet. Run migrations or import database.sql.']);
        }

        $data = $request->validate([
            'media_type' => ['required', 'in:video,banner'],
            'eyebrow' => ['nullable', 'string', 'max:180'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'video_path' => ['nullable', 'string', 'max:255'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'primary_btn_text' => ['nullable', 'string', 'max:100'],
            'primary_btn_url' => ['nullable', 'string', 'max:255'],
            'secondary_btn_text' => ['nullable', 'string', 'max:100'],
            'secondary_btn_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $videoPath = $this->uploadVideo($request, 'video_file') ?? ($data['video_path'] ?? null);
        $isActive = $request->boolean('is_active', true);

        $hasActiveVideo = HeroSlide::where('is_active', true)
            ->where('media_type', 'video')
            ->whereNotNull('video_path')
            ->where('video_path', '!=', '')
            ->exists();

        if ($data['media_type'] === 'banner' && $hasActiveVideo) {
            return back()
                ->withInput()
                ->withErrors(['slide' => 'Cannot add a Banner Image slide while a Video slide is running. Deactivate the active Video slide first.']);
        }

        if ($data['media_type'] === 'video' && $isActive) {
            HeroSlide::query()->update(['is_active' => false]);
        }

        try {
            HeroSlide::create($this->filterExistingColumns('hero_slides', [
                'media_type' => $data['media_type'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'subtitle' => $data['subtitle'] ?? null,
                'video_path' => $data['media_type'] === 'video' ? $videoPath : null,
                'image_path' => $data['media_type'] === 'banner' ? ($data['image_path'] ?? null) : null,
                'primary_btn_text' => $data['primary_btn_text'] ?? null,
                'primary_btn_url' => $data['primary_btn_url'] ?? null,
                'secondary_btn_text' => $data['secondary_btn_text'] ?? null,
                'secondary_btn_url' => $data['secondary_btn_url'] ?? null,
                'sort_order' => $data['media_type'] === 'banner' ? (int) ($data['sort_order'] ?? 0) : 0,
                'is_active' => $isActive,
            ]));
        } catch (\Throwable $e) {
            Log::error('HeroSlide store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['slide' => 'Could not save slide: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Added hero slide successfully.');
    }

    public function update(Request $request, HeroSlide $slide): RedirectResponse
    {
        $data = $request->validate([
            'media_type' => ['required', 'in:video,banner'],
            'title' => ['required', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'video_path' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'primary_btn_text' => ['nullable', 'string', 'max:100'],
            'primary_btn_url' => ['nullable', 'string', 'max:255'],
            'secondary_btn_text' => ['nullable', 'string', 'max:100'],
            'secondary_btn_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');
        $otherActiveVideo = HeroSlide::where('is_active', true)
            ->where('media_type', 'video')
            ->where('id', '!=', $slide->id)
            ->whereNotNull('video_path')
            ->where('video_path', '!=', '')
            ->exists();

        if ($data['media_type'] === 'banner' && $isActive && $otherActiveVideo) {
            return back()
                ->withInput()
                ->withErrors(['slide' => 'Cannot activate a Banner Image slide while a Video slide is running. Deactivate the active Video slide first.']);
        }

        if ($data['media_type'] === 'video' && $isActive) {
            HeroSlide::where('id', '!=', $slide->id)->update(['is_active' => false]);
        }

        try {
            $slide->update($this->filterExistingColumns('hero_slides', [
                'media_type' => $data['media_type'],
                'title' => $data['title'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'video_path' => $data['media_type'] === 'video' ? ($data['video_path'] ?? $slide->video_path) : null,
                'image_path' => $data['media_type'] === 'banner' ? ($data['image_path'] ?? $slide->image_path) : null,
                'primary_btn_text' => $data['primary_btn_text'] ?? null,
                'primary_btn_url' => $data['primary_btn_url'] ?? null,
                'secondary_btn_text' => $data['secondary_btn_text'] ?? null,
                'secondary_btn_url' => $data['secondary_btn_url'] ?? null,
                'sort_order' => $data['media_type'] === 'banner' ? (int) ($data['sort_order'] ?? 0) : 0,
                'is_active' => $isActive,
            ]));
        } catch (\Throwable $e) {
            Log::error('HeroSlide update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['slide' => 'Could not update slide: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Updated hero slide.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        if ($slide->video_path && str_starts_with($slide->video_path, 'uploads/') && File::exists(public_path($slide->video_path))) {
            File::delete(public_path($slide->video_path));
        }

        $slide->delete();

        return back()->with('success', 'Deleted hero slide.');
    }
}
