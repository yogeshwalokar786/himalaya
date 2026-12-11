<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MediaItemController extends Controller
{
    private function ensureMediaItemsTable(): void
    {
        if (! Schema::hasTable('media_items')) {
            Schema::create('media_items', function (Blueprint $table) {
                $table->id();
                $table->string('type', 20)->default('clipping');
                $table->string('publication')->nullable();
                $table->string('title')->nullable();
                $table->string('published_date', 100)->nullable();
                $table->string('image_path')->nullable();
                $table->string('video_url', 500)->nullable();
                $table->string('external_url', 500)->nullable();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    private function validateMedia(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:clipping,video'],
            'publication' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'published_date' => ['nullable', 'string', 'max:100'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'external_url' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public function index(): View
    {
        $this->ensureMediaItemsTable();

        $mediaItems = MediaItem::orderByRaw("CASE type WHEN 'video' THEN 0 ELSE 1 END")
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.media', compact('mediaItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureMediaItemsTable();
        $data = $this->validateMedia($request);

        try {
            MediaItem::create([
                ...$data,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Media item create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['media' => 'Could not save media item: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Media item added.');
    }

    public function update(Request $request, MediaItem $mediaItem): RedirectResponse
    {
        $this->ensureMediaItemsTable();
        $data = $this->validateMedia($request);

        try {
            $mediaItem->update([
                ...$data,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Media item update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['media' => 'Could not update media item: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Media item updated.');
    }

    public function destroy(MediaItem $mediaItem): RedirectResponse
    {
        $mediaItem->delete();

        return back()->with('success', 'Media item deleted.');
    }
}
