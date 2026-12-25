<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShowcaseSection;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'all');

        $discoverSpecial = ShowcaseSection::where('group_key', 'discover_special')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $exploreCollections = ShowcaseSection::where('group_key', 'explore_collection')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.showcase.index', compact('discoverSpecial', 'exploreCollections', 'tab'));
    }

    public function update(Request $request, ShowcaseSection $showcaseSection): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:100'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $imagePath = $showcaseSection->image_path;
        if ($request->hasFile('image_file')) {
            MediaHelper::deleteIfLocal($showcaseSection->image_path);
            $imagePath = MediaHelper::storeImage($request->file('image_file'), 'showcase');
        } elseif (!empty($validated['image_url'])) {
            if ($showcaseSection->image_path !== $validated['image_url']) {
                MediaHelper::deleteIfLocal($showcaseSection->image_path);
            }
            $imagePath = $validated['image_url'];
        }

        $showcaseSection->update([
            'title' => $validated['title'],
            'link_url' => $validated['link_url'] ?? $showcaseSection->link_url,
            'sort_order' => (int) ($validated['sort_order'] ?? $showcaseSection->sort_order),
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Showcase card "' . $showcaseSection->title . '" updated successfully.');
    }
}
