@extends('layouts.admin')

@section('title', 'Company Settings & Colour Theme')
@section('page_title', 'Company Settings, Branding & Colour Theme')
@section('page_subtitle', 'Update S A ORNAMENTS logo, website colour theme, and showroom contact information')

@section('content')
    <form method="POST" action="{{ route('admin.settings.company.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-7">
                <!-- Website Colour Theme Customizer -->
                <div class="ad-card mb-4">
                    <div class="ad-card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 font-cinzel fw-bold">
                            <i class="fa-solid fa-palette text-warning me-2"></i>Website Colour Theme
                        </h5>
                        <span class="badge bg-danger-subtle text-danger rounded-pill">Live Theme Switcher</span>
                    </div>
                    <div class="p-4">
                        <label class="form-label fw-semibold">Choose Luxury Palette Preset</label>
                        <div class="row g-2 mb-4">
                            @foreach($presets as $key => $preset)
                                <div class="col-md-6">
                                    <button type="button"
                                            class="btn w-100 text-start p-2 border rounded-3 d-flex align-items-center gap-3 preset-btn {{ old('theme_preset', $settings->theme_preset) === $key ? 'border-dark bg-light shadow-sm' : 'bg-white' }}"
                                            data-preset="{{ $key }}"
                                            data-primary="{{ $preset['primary_color'] }}"
                                            data-secondary="{{ $preset['secondary_color'] }}"
                                            data-surface="{{ $preset['surface_color'] }}"
                                            data-bg="{{ $preset['background_color'] }}"
                                            data-text="{{ $preset['dark_text_color'] }}">
                                        <span class="d-flex gap-1 flex-shrink-0">
                                            <span class="rounded-circle border" style="width: 18px; height: 18px; background: {{ $preset['primary_color'] }};"></span>
                                            <span class="rounded-circle border" style="width: 18px; height: 18px; background: {{ $preset['secondary_color'] }};"></span>
                                            <span class="rounded-circle border" style="width: 18px; height: 18px; background: {{ $preset['surface_color'] }};"></span>
                                        </span>
                                        <span class="small fw-semibold">{{ $preset['label'] }}</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <input type="hidden" id="themePresetInput" name="theme_preset" value="{{ old('theme_preset', $settings->theme_preset ?: 'rose_gold') }}">

                        <div class="row g-3">
                            <div class="col-6 col-md-4">
                                <label class="form-label small fw-semibold">Primary (Dark Pink / Brand)</label>
                                <input type="color" id="primaryColorInput" name="primary_color" value="{{ old('primary_color', $settings->primary_color ?: '#8B2252') }}" class="form-control form-control-color w-100">
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="form-label small fw-semibold">Gold Accent</label>
                                <input type="color" id="secondaryColorInput" name="secondary_color" value="{{ old('secondary_color', $settings->secondary_color ?: '#C9A24A') }}" class="form-control form-control-color w-100">
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="form-label small fw-semibold">Soft Section Tint</label>
                                <input type="color" id="surfaceColorInput" name="surface_color" value="{{ old('surface_color', $settings->surface_color ?: '#FDF2F6') }}" class="form-control form-control-color w-100">
                            </div>
                            <div class="col-6 col-md-6">
                                <label class="form-label small fw-semibold">Page Background</label>
                                <input type="color" id="bgColorInput" name="background_color" value="{{ old('background_color', $settings->background_color ?: '#FFFDF9') }}" class="form-control form-control-color w-100">
                            </div>
                            <div class="col-6 col-md-6">
                                <label class="form-label small fw-semibold">Heading & Text Colour</label>
                                <input type="color" id="textColorInput" name="dark_text_color" value="{{ old('dark_text_color', $settings->dark_text_color ?: '#2A1520') }}" class="form-control form-control-color w-100">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Showroom Details -->
                <div class="ad-card">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Showroom Details</h5>
                    </div>
                    <div class="p-4 row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" value="{{ old('company_name', $settings->company_name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand Tagline</label>
                            <input type="text" name="tagline" value="{{ old('tagline', $settings->tagline) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Phone Number (Header & Footer)</label>
                            <input type="text" name="phone" value="{{ old('phone', $settings->phone) }}" class="form-control" placeholder="e.g. 62943 69976">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">WhatsApp Number (Header)</label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number ?: $settings->phone) }}" class="form-control" placeholder="e.g. 62943 69976">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $settings->email) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Showroom Address</label>
                            <textarea name="address" rows="2" class="form-control">{{ old('address', $settings->address) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">About Us Heading</label>
                            <input type="text" name="about_title" value="{{ old('about_title', $settings->about_title) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">About Us Description</label>
                            <textarea name="about_description" rows="4" class="form-control">{{ old('about_description', $settings->about_description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Footer Copyright Text</label>
                            <input type="text" name="copyright_text" value="{{ old('copyright_text', $settings->copyright_text) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Header & Footer Logo (PNG / JPG)</h5>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3">
                                <img id="logoPreview" src="{{ $settings->logo_url ?? '' }}" alt="Company Logo" class="{{ $settings->logo_url ? '' : 'd-none' }}">
                                @if(!$settings->logo_url)
                                    <small class="text-muted">Using signature monogram for {{ $settings->company_name }}</small>
                                @endif
                            </div>

                            <label class="form-label small fw-semibold">Choose Logo File (Transparent PNG Recommended)</label>
                            <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" data-preview-target="logoPreview">
                            <span class="badge bg-success-subtle text-success d-none ad-file-status"></span>

                            @if($settings->logo_path)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo">
                                    <label class="form-check-label small text-danger" for="removeLogo">Remove uploaded logo & use text monogram</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Website Favicon</h5>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3" style="min-height: 90px;">
                                <img id="faviconPreview" src="{{ $settings->favicon_url ?? '' }}" alt="Favicon" style="max-height: 64px;" class="{{ $settings->favicon_url ? '' : 'd-none' }}">
                            </div>
                            <input type="file" name="favicon_file" accept=".jpg,.jpeg,.png,.webp,.ico" class="form-control mb-2" data-preview-target="faviconPreview">
                            <span class="badge bg-success-subtle text-success d-none ad-file-status"></span>
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn ad-btn-gold py-2 fs-6">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Save Settings & Theme
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const presetButtons = document.querySelectorAll('.preset-btn');
    const presetInput = document.getElementById('themePresetInput');
    const primaryInput = document.getElementById('primaryColorInput');
    const secondaryInput = document.getElementById('secondaryColorInput');
    const surfaceInput = document.getElementById('surfaceColorInput');
    const bgInput = document.getElementById('bgColorInput');
    const textInput = document.getElementById('textColorInput');

    presetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            presetButtons.forEach((b) => b.classList.remove('border-dark', 'bg-light', 'shadow-sm'));
            btn.classList.add('border-dark', 'bg-light', 'shadow-sm');
            presetInput.value = btn.dataset.preset;
            primaryInput.value = btn.dataset.primary;
            secondaryInput.value = btn.dataset.secondary;
            surfaceInput.value = btn.dataset.surface;
            bgInput.value = btn.dataset.bg;
            textInput.value = btn.dataset.text;
        });
    });

    [primaryInput, secondaryInput, surfaceInput, bgInput, textInput].forEach((picker) => {
        picker.addEventListener('input', () => {
            presetInput.value = 'custom';
            presetButtons.forEach((b) => b.classList.remove('border-dark', 'bg-light', 'shadow-sm'));
        });
    });
});
</script>
@endpush
