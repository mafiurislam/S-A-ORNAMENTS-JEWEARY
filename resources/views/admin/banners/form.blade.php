@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')
@section('page_title', $banner->exists ? 'Edit Hero Banner' : 'Add Hero Banner')
@section('page_subtitle', 'Upload your designed offer/banner image cleanly — banners render as pure full-width images without text overlay')

@section('content')
    <form method="POST"
          action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($banner->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="ad-card">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Banner Information</h5>
                    </div>
                    <div class="p-4 row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Banner Name (Internal) <span class="text-danger">*</span></label>
                            <input type="text" name="banner_name" value="{{ old('banner_name', $banner->banner_name) }}" class="form-control" required placeholder="e.g. Royal Rajwadi Bridal Suite">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Display Position</label>
                            <input type="number" min="1" max="100" name="display_order" value="{{ old('display_order', $banner->display_order ?? 1) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Banner Heading / Title</label>
                            <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="form-control" placeholder="e.g. The Royal Bridal Couture">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Banner Subtitle</label>
                            <textarea name="subtitle" rows="2" class="form-control" placeholder="Short promotional subtitle...">{{ old('subtitle', $banner->subtitle) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Optional Button Text</label>
                            <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" class="form-control" placeholder="e.g. Explore Collection">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Optional Button Link</label>
                            <input type="text" name="button_link" value="{{ old('button_link', $banner->button_link) }}" class="form-control" placeholder="e.g. #all-collections or /collections">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="bannerActive" name="is_active" value="1" {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="bannerActive">Banner Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Desktop & URL Image</h5>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3">
                                <img id="desktopBannerPreview" src="{{ $banner->desktop_image_url ?? '' }}" alt="Desktop preview" class="{{ $banner->desktop_image_url ? '' : 'd-none' }}">
                                @if(!$banner->desktop_image_url)
                                    <small class="text-muted">Recommended 16:9 widescreen (e.g. 1920x900)</small>
                                @endif
                            </div>

                            <label class="form-label small fw-semibold">Choose Desktop Banner Photo</label>
                            <input type="file" name="desktop_image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" data-preview-target="desktopBannerPreview">
                            <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>

                            <label class="form-label small fw-semibold mt-2">Or External Image URL</label>
                            <input type="url" name="image_url" value="{{ old('image_url', $banner->image_url) }}" class="form-control" placeholder="https://..." data-url-preview-target="desktopBannerPreview">
                        </div>
                    </div>
                </div>

                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold">Mobile Banner Image (Optional)</h5>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3" style="min-height: 110px;">
                                <img id="mobileBannerPreview" src="{{ $banner->mobile_image ? \App\Support\MediaHelper::url($banner->mobile_image) : '' }}" alt="Mobile preview" class="{{ $banner->mobile_image ? '' : 'd-none' }}">
                                @if(!$banner->mobile_image)
                                    <small class="text-muted">Uses Desktop Image automatically if left blank</small>
                                @endif
                            </div>
                            <input type="file" name="mobile_image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" data-preview-target="mobileBannerPreview">
                            <span class="badge bg-success-subtle text-success d-none ad-file-status"></span>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn ad-btn-gold py-2 fs-6">
                        <i class="fa-solid fa-floppy-disk me-2"></i>{{ $banner->exists ? 'Update Banner' : 'Save Banner' }}
                    </button>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
@endsection
