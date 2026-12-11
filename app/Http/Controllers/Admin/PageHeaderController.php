<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageHeader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageHeaderController extends Controller
{
    public function index(): View
    {
        PageHeader::ensureSeeded();
        $order = array_keys(PageHeader::defaults());
        $headers = PageHeader::all()->sortBy(function ($item) use ($order) {
            $pos = array_search($item->page_key, $order, true);
            return $pos === false ? 999 : $pos;
        })->values();

        return view('admin.page-headers', compact('headers'));
    }

    public function update(Request $request, PageHeader $pageHeader): RedirectResponse
    {
        PageHeader::ensureSeeded();

        $data = $request->validate([
            'pill' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:500'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $pageHeader->update([
                'pill' => (string) ($data['pill'] ?? ''),
                'title' => $data['title'],
                'subtitle' => (string) ($data['subtitle'] ?? ''),
                'image_path' => (string) ($data['image_path'] ?? ''),
            ]);
            PageHeader::clearCache();
        } catch (\Throwable $e) {
            Log::error('PageHeader update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['header' => 'Could not update page header: ' . $e->getMessage()]);
        }

        return back()->with('success', "Updated header for '{$pageHeader->page_label}'.");
    }
}
