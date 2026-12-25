<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        $settings = CompanySetting::current();
        $presets = CompanySetting::themePresets();

        return view('admin.settings.company', compact('settings', 'presets'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp_number' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_description' => ['nullable', 'string', 'max:5000'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'theme_preset' => ['required', 'string', 'max:60'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'surface_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'dark_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'favicon_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,ico', 'max:1024'],
        ]);

        $settings = CompanySetting::first() ?? new CompanySetting();

        if ($request->boolean('remove_logo')) {
            MediaHelper::deleteIfLocal($settings->logo_path);
            $settings->logo_path = null;
        }

        if ($request->hasFile('logo_file')) {
            MediaHelper::deleteIfLocal($settings->logo_path);
            $settings->logo_path = MediaHelper::storeImage($request->file('logo_file'), 'company');
        }

        if ($request->hasFile('favicon_file')) {
            MediaHelper::deleteIfLocal($settings->favicon_path);
            $settings->favicon_path = MediaHelper::storeImage($request->file('favicon_file'), 'company');
        }

        $settings->fill([
            'company_name' => $validated['company_name'],
            'tagline' => $validated['tagline'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'about_title' => $validated['about_title'] ?? null,
            'about_description' => $validated['about_description'] ?? null,
            'copyright_text' => $validated['copyright_text'] ?? null,
            'theme_preset' => $validated['theme_preset'],
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'surface_color' => $validated['surface_color'],
            'background_color' => $validated['background_color'],
            'dark_text_color' => $validated['dark_text_color'],
        ]);
        $settings->save();

        app()->forgetInstance('company.settings');

        return back()->with('success', 'Company settings & website colour theme updated successfully.');
    }
}
