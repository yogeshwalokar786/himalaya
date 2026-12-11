<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchemeController extends Controller
{
    private function ensureSchemesTable(): void
    {
        if (! Schema::hasTable('schemes')) {
            Schema::create('schemes', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('design_style', 30)->default('auto');
                $table->string('subtitle', 120)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            return;
        }

        Schema::table('schemes', function (Blueprint $table) {
            if (! Schema::hasColumn('schemes', 'design_style')) {
                $table->string('design_style', 30)->default('auto')->after('name');
            }
            if (! Schema::hasColumn('schemes', 'subtitle')) {
                $table->string('subtitle', 120)->nullable()->after('design_style');
            }
        });
    }

    public function index(): View
    {
        $this->ensureSchemesTable();

        $schemes = Scheme::orderBy('sort_order')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.schemes', compact('schemes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureSchemesTable();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'design_style' => ['nullable', 'string', Rule::in(array_keys(Scheme::STYLES))],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            Scheme::create([
                'name' => $data['name'],
                'design_style' => $data['design_style'] ?? 'auto',
                'subtitle' => $data['subtitle'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Scheme create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['scheme' => 'Could not save scheme: ' . $e->getMessage()]);
        }

        return back()->with('success', "Added scheme '{$data['name']}'.");
    }

    public function update(Request $request, Scheme $scheme): RedirectResponse
    {
        $this->ensureSchemesTable();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'design_style' => ['nullable', 'string', Rule::in(array_keys(Scheme::STYLES))],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $scheme->update([
                'name' => $data['name'],
                'design_style' => $data['design_style'] ?? 'auto',
                'subtitle' => $data['subtitle'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Scheme update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['scheme' => 'Could not update scheme: ' . $e->getMessage()]);
        }

        return back()->with('success', "Updated scheme '{$scheme->name}'.");
    }

    public function destroy(Scheme $scheme): RedirectResponse
    {
        $name = $scheme->name;
        $scheme->delete();

        return back()->with('success', "Deleted scheme '{$name}'.");
    }
}
