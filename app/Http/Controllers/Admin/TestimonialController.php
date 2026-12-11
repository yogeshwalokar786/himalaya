<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    private function ensureTestimonialsTable(): void
    {
        if (! Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->string('author_name');
                $table->string('author_initials', 8)->nullable();
                $table->string('role_project')->nullable();
                $table->text('quote');
                $table->unsignedTinyInteger('rating')->default(5);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function index(): View
    {
        $this->ensureTestimonialsTable();

        $testimonials = Testimonial::orderBy('sort_order')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.testimonials', compact('testimonials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureTestimonialsTable();

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_initials' => ['nullable', 'string', 'max:8'],
            'role_project' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            Testimonial::create([
                'author_name' => $data['author_name'],
                'author_initials' => $data['author_initials'] ?? null,
                'role_project' => $data['role_project'] ?? null,
                'quote' => $data['quote'],
                'rating' => (int) $data['rating'],
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Testimonial create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['testimonial' => 'Could not save testimonial: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Testimonial added.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $this->ensureTestimonialsTable();

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_initials' => ['nullable', 'string', 'max:8'],
            'role_project' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $testimonial->update([
                'author_name' => $data['author_name'],
                'author_initials' => $data['author_initials'] ?? null,
                'role_project' => $data['role_project'] ?? null,
                'quote' => $data['quote'],
                'rating' => (int) $data['rating'],
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Testimonial update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['testimonial' => 'Could not update testimonial: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }
}
