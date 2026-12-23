<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('display_order')->orderBy('id')->get();
        $canAddMore = $banners->count() < Banner::MAX_BANNERS;

        return view('admin.banners.index', compact('banners', 'canAddMore'));
    }

    public function create(): View|RedirectResponse
    {
        if (Banner::count() >= Banner::MAX_BANNERS) {
            return redirect()->route('admin.banners.index')
                ->with('error', 'Maximum limit of ' . Banner::MAX_BANNERS . ' banners reached. Delete an existing banner before adding a new one.');
        }

        $banner = new Banner([
            'is_active' => true,
            'display_order' => ((int) Banner::max('display_order')) + 1,
        ]);

        return view('admin.banners.form', compact('banner'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (Banner::count() >= Banner::MAX_BANNERS) {
            return redirect()->route('admin.banners.index')
                ->with('error', 'Maximum limit of ' . Banner::MAX_BANNERS . ' banners reached.');
        }

        $validated = $this->validateBanner($request, true);

        $desktopPath = null;
        if ($request->hasFile('desktop_image_file')) {
            $desktopPath = MediaHelper::storeImage($request->file('desktop_image_file'), 'banners');
        }

        $mobilePath = null;
        if ($request->hasFile('mobile_image_file')) {
            $mobilePath = MediaHelper::storeImage($request->file('mobile_image_file'), 'banners');
        }

        $banner = Banner::create([
            'banner_name' => $validated['banner_name'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'desktop_image' => $desktopPath,
            'mobile_image' => $mobilePath,
            'image_url' => $validated['image_url'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'display_order' => (int) ($validated['display_order'] ?? 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner "' . $banner->banner_name . '" created successfully.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $this->validateBanner($request, false);

        $desktopPath = $banner->desktop_image;
        if ($request->hasFile('desktop_image_file')) {
            MediaHelper::deleteIfLocal($banner->desktop_image);
            $desktopPath = MediaHelper::storeImage($request->file('desktop_image_file'), 'banners');
        }

        $mobilePath = $banner->mobile_image;
        if ($request->hasFile('mobile_image_file')) {
            MediaHelper::deleteIfLocal($banner->mobile_image);
            $mobilePath = MediaHelper::storeImage($request->file('mobile_image_file'), 'banners');
        }

        $banner->update([
            'banner_name' => $validated['banner_name'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'desktop_image' => $desktopPath,
            'mobile_image' => $mobilePath,
            'image_url' => $validated['image_url'] ?? $banner->image_url,
            'button_text' => $validated['button_text'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'display_order' => (int) ($validated['display_order'] ?? $banner->display_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner "' . $banner->banner_name . '" updated successfully.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        MediaHelper::deleteIfLocal($banner->desktop_image);
        MediaHelper::deleteIfLocal($banner->mobile_image);
        $name = $banner->banner_name;
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner "' . $name . '" deleted.');
    }

    public function toggleActive(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', 'Banner "' . $banner->banner_name . '" is now ' . ($banner->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $bannerId => $position) {
            Banner::where('id', (int) $bannerId)->update([
                'display_order' => max(1, (int) $position),
            ]);
        }

        return back()->with('success', 'Banner display order updated.');
    }

    private function validateBanner(Request $request, bool $isCreate): array
    {
        $rules = [
            'banner_name' => ['required', 'string', 'max:140'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'desktop_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'mobile_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'button_link' => ['nullable', 'string', 'max:300'],
            'display_order' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];

        $validated = $request->validate($rules);

        if ($isCreate && !$request->hasFile('desktop_image_file') && empty($validated['image_url'])) {
            $request->validate([
                'desktop_image_file' => ['required_without:image_url'],
            ], [
                'desktop_image_file.required_without' => 'Please upload a Desktop Banner Image or provide an Image URL.',
            ]);
        }

        return $validated;
    }
}
