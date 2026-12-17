<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Director;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DirectorController extends Controller
{
    private function ensureDirectorsTable(): void
    {
        if (! Schema::hasTable('directors')) {
            Schema::create('directors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('role');
                $table->string('badge')->nullable();
                $table->string('kicker')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('credentials')->nullable();
                $table->text('short_bio')->nullable();
                $table->longText('full_bio')->nullable();
                $table->string('image')->nullable();
                $table->json('facts')->nullable();
                $table->string('highlights_title')->nullable();
                $table->json('highlights')->nullable();
                $table->text('quote')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(6);
        $candidate = $slug;
        $i = 2;

        while (
            Director::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $slug . '-' . $i;
            $i++;
        }

        return $candidate;
    }

    private function validateDirector(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('directors', 'slug')->ignore($ignoreId),
            ],
            'role' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:255'],
            'kicker' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'credentials' => ['nullable', 'string', 'max:255'],
            'short_bio' => ['nullable', 'string', 'max:1000'],
            'full_bio' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'highlights_title' => ['nullable', 'string', 'max:255'],
            'quote' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function parseRepeaters(Request $request): array
    {
        $facts = collect($request->input('facts', []))
            ->filter(fn ($row) => ! empty(trim((string) ($row['label'] ?? ''))) || ! empty(trim((string) ($row['value'] ?? ''))))
            ->map(fn ($row) => [
                'label' => trim((string) ($row['label'] ?? '')),
                'value' => trim((string) ($row['value'] ?? '')),
            ])
            ->values()
            ->all();

        $highlights = collect($request->input('highlights', []))
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();

        return [$facts, $highlights];
    }

    public function index(): View
    {
        $this->ensureDirectorsTable();

        $directors = Director::orderBy('sort_order')->orderBy('id')->paginate(15)->withQueryString();

        session(['admin_directors_return_url' => request()->fullUrl()]);

        return view('admin.directors', compact('directors'));
    }

    public function create(): View
    {
        $this->ensureDirectorsTable();

        $director = new Director([
            'is_active' => true,
            'sort_order' => 0,
            'highlights_title' => 'Key Milestones & Recognition',
            'facts' => [
                ['label' => 'Designation', 'value' => ''],
                ['label' => 'Education', 'value' => ''],
                ['label' => 'Experience', 'value' => ''],
            ],
            'highlights' => [''],
        ]);

        return view('admin.director-form', compact('director'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureDirectorsTable();
        $data = $this->validateDirector($request);
        [$facts, $highlights] = $this->parseRepeaters($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name']);

        try {
            $director = Director::create([
                ...$data,
                'slug' => $slug,
                'facts' => $facts,
                'highlights' => $highlights,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Director create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['director' => 'Could not save director: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('admin.directors.index')
            ->with('success', "Added director '{$director->name}'.");
    }

    public function edit(Director $director): View
    {
        $this->ensureDirectorsTable();

        return view('admin.director-form', compact('director'));
    }

    public function update(Request $request, Director $director): RedirectResponse
    {
        $this->ensureDirectorsTable();
        $data = $this->validateDirector($request, $director->id);
        [$facts, $highlights] = $this->parseRepeaters($request);
        $slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name'], $director->id);

        try {
            $director->update([
                ...$data,
                'slug' => $slug,
                'facts' => $facts,
                'highlights' => $highlights,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Director update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['director' => 'Could not update director: ' . $e->getMessage()]);
        }

        return redirect()
            ->to(session('admin_directors_return_url', route('admin.directors.index')))
            ->with('success', "Updated director '{$director->name}'.");
    }

    public function destroy(Director $director): RedirectResponse
    {
        $name = $director->name;
        $director->delete();

        return redirect()
            ->to(session('admin_directors_return_url', route('admin.directors.index')))
            ->with('success', "Deleted director '{$name}'.");
    }
}
