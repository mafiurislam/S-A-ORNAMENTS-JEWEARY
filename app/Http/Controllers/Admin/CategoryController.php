<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new Category(['is_active' => true, 'sort_order' => Category::max('sort_order') + 1]);

        return view('admin.categories.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $image = null;
        if ($request->hasFile('image_file')) {
            $image = MediaHelper::storeImage($request->file('image_file'), 'categories');
        } elseif (!empty($validated['image_url'])) {
            $image = $validated['image_url'];
        }

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Category::uniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category "' . $category->name . '" created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $image = $category->image;
        if ($request->hasFile('image_file')) {
            MediaHelper::deleteIfLocal($category->image);
            $image = MediaHelper::storeImage($request->file('image_file'), 'categories');
        } elseif (!empty($validated['image_url'])) {
            if ($category->image !== $validated['image_url']) {
                MediaHelper::deleteIfLocal($category->image);
            }
            $image = $validated['image_url'];
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => Category::uniqueSlug($validated['name'], $category->id),
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category "' . $category->name . '" updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete "' . $category->name . '" because it has assigned jewellery products. Reassign or delete those products first.');
        }

        MediaHelper::deleteIfLocal($category->image);
        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category "' . $name . '" deleted.');
    }

    public function toggleActive(Category $category): RedirectResponse
    {
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'Category "' . $category->name . '" is now ' . ($category->is_active ? 'Active' : 'Inactive') . '.');
    }
}
