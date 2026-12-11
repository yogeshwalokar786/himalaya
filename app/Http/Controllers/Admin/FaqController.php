<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class FaqController extends Controller
{
    private function ensureFaqsTable(): void
    {
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('category', 100)->default('General');
                $table->string('question', 500);
                $table->text('answer');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:4000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public function index(): View
    {
        $this->ensureFaqsTable();

        $faqs = Faq::orderBy('sort_order')->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.faqs', compact('faqs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureFaqsTable();
        $data = $this->validateFaq($request);

        try {
            Faq::create([
                ...$data,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('FAQ create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['faq' => 'Could not save FAQ: ' . $e->getMessage()]);
        }

        return back()->with('success', 'FAQ added.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $this->ensureFaqsTable();
        $data = $this->validateFaq($request);

        try {
            $faq->update([
                ...$data,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active'),
            ]);
        } catch (\Throwable $e) {
            Log::error('FAQ update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['faq' => 'Could not update FAQ: ' . $e->getMessage()]);
        }

        return back()->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted.');
    }
}
