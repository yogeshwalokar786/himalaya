<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FileManagerController extends Controller
{
    private const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    private const VIDEO_EXT = ['mp4', 'webm', 'mov'];
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'mp4', 'webm', 'mov'];

    private function collectFiles(): array
    {
        $items = [];
        $roots = [
            'uploads' => public_path('uploads'),
            'assets' => public_path('assets'),
        ];

        foreach ($roots as $folder => $dir) {
            if (! File::isDirectory($dir)) {
                continue;
            }

            foreach (File::allFiles($dir) as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, self::ALLOWED_EXT, true)) {
                    continue;
                }

                $relPath = str_replace('\\', '/', $folder . '/' . $file->getRelativePathname());
                $isVideo = in_array($ext, self::VIDEO_EXT, true);
                $items[] = [
                    'name' => $file->getFilename(),
                    'path' => $relPath,
                    'url' => asset($relPath),
                    'folder' => $folder,
                    'kind' => $isVideo ? 'video' : 'image',
                    'size_kb' => round($file->getSize() / 1024, 1),
                    'modified' => $file->getMTime(),
                    'deletable' => true,
                    'editable' => ! $isVideo && $ext !== 'svg',
                ];
            }
        }

        usort($items, fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return $items;
    }

    public function index(Request $request): View|JsonResponse
    {
        $allFiles = $this->collectFiles();

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json(['files' => $allFiles]);
        }

        $q = trim((string) $request->query('q', ''));
        $filtered = $q !== ''
            ? array_values(array_filter($allFiles, fn ($f) => str_contains(strtolower($f['name'] . ' ' . $f['path']), strtolower($q))))
            : $allFiles;

        $perPage = 24;
        $page = max(1, (int) $request->query('page', 1));
        $slice = array_slice($filtered, ($page - 1) * $perPage, $perPage);
        $files = (new LengthAwarePaginator($slice, count($filtered), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]));

        return view('admin.filemanager', compact('files', 'q'));
    }

    public function upload(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,mov'],
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,mov'],
        ]);

        $incoming = [];
        if ($request->hasFile('file')) {
            $incoming[] = $request->file('file');
        }
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $f) {
                $incoming[] = $f;
            }
        }

        if (empty($incoming)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['message' => 'Please select at least one valid file.'], 422);
            }

            return back()->withErrors(['file' => 'Please select at least one valid file.']);
        }

        $uploaded = [];
        foreach ($incoming as $file) {
            $ext = strtolower($file->getClientOriginalExtension());
            $isVideo = in_array($ext, self::VIDEO_EXT, true);
            $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'media';
            $filename = time() . '-' . Str::lower(Str::random(4)) . '-' . $baseName . '.' . $ext;
            $subdir = $isVideo ? 'uploads/videos' : 'uploads/media';
            $targetDir = public_path($subdir);

            if (! File::isDirectory($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $file->move($targetDir, $filename);
            $relPath = $subdir . '/' . $filename;

            $uploaded[] = [
                'name' => $filename,
                'path' => $relPath,
                'url' => asset($relPath),
                'folder' => 'uploads',
                'kind' => $isVideo ? 'video' : 'image',
                'size_kb' => round(File::size(public_path($relPath)) / 1024, 1),
                'deletable' => true,
            ];
        }

        if ($request->wantsJson() || $request->ajax()) {
            if (count($uploaded) === 1) {
                return response()->json($uploaded[0]);
            }

            return response()->json([
                'uploaded' => $uploaded,
                'count' => count($uploaded),
            ]);
        }

        $count = count($uploaded);
        $msg = $count === 1
            ? "Uploaded '{$uploaded[0]['name']}' to File Manager."
            : "Uploaded {$count} files to File Manager.";

        return back()->with('success', $msg);
    }

    private function resolveAllowedMediaPath(string $rawPath): ?string
    {
        $rel = ltrim(str_replace('\\', '/', $rawPath), '/');
        if (str_contains($rel, '..')) {
            return null;
        }
        if (! str_starts_with($rel, 'uploads/') && ! str_starts_with($rel, 'assets/')) {
            return null;
        }

        $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
        if (! in_array($ext, self::ALLOWED_EXT, true)) {
            return null;
        }

        return $rel;
    }

    public function saveEdited(Request $request): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'image', 'max:8192'],
            'original_path' => ['required', 'string'],
            'mode' => ['required', 'in:overwrite,copy'],
        ]);

        $rel = $this->resolveAllowedMediaPath($data['original_path']);
        if (! $rel) {
            return response()->json(['message' => 'Invalid target path.'], 422);
        }

        $uploaded = $request->file('file');

        if ($data['mode'] === 'overwrite') {
            $fullPath = public_path($rel);
            File::ensureDirectoryExists(dirname($fullPath));
            $uploaded->move(dirname($fullPath), basename($fullPath));
            $savedRel = $rel;
        } else {
            $targetDir = public_path('uploads/media');
            File::ensureDirectoryExists($targetDir);
            $base = Str::slug(pathinfo($rel, PATHINFO_FILENAME)) ?: 'edited';
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION)) ?: 'png';
            $filename = time() . '-' . $base . '-cropped.' . $ext;
            $uploaded->move($targetDir, $filename);
            $savedRel = 'uploads/media/' . $filename;
        }

        return response()->json([
            'path' => $savedRel,
            'url' => asset($savedRel) . '?v=' . time(),
            'mode' => $data['mode'],
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'path' => ['required', 'string'],
        ]);

        $rel = $this->resolveAllowedMediaPath($data['path']);
        if (! $rel) {
            return back()->withErrors(['file' => 'Invalid file path.']);
        }

        $fullPath = public_path($rel);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        return back()->with('success', 'File deleted from File Manager.');
    }
}
