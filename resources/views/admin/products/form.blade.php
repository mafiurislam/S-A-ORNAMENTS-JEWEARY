@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add New Product')
@section('page_title', $product->exists ? 'Edit Jewellery Product' : 'Add New Jewellery Product')
@section('page_subtitle', 'Upload Product Photo or MP4 Video at top, then complete details & specifications')

@section('content')
    <form id="productCrudForm"
          method="POST"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif

        <!-- TOP ROW: Compact Side-by-Side Media Boxes (Photo OR Video Required + Optional Additional Photos) -->
        <div id="productMediaRowWrap" class="mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-3 py-2 rounded-3"
                 style="background: linear-gradient(90deg, rgba(123,30,88,0.10), rgba(71,26,107,0.08)); border: 1px solid rgba(123,30,88,0.2);">
                <div class="small fw-semibold" style="color: #471A6B;">
                    <i class="fa-solid fa-photo-film me-2 text-danger"></i>
                    Upload at least <strong>ONE</strong>: either <strong>Product Photo</strong> or <strong>Product Video (MP4)</strong> (you can upload both). <strong>Additional Photos</strong> are optional.
                </div>
                <span class="badge rounded-pill" style="background: linear-gradient(135deg, #7B1E58, #C92A76); color: #fff;">Photo or Video Required</span>
            </div>

            <div id="clientMediaAlert" class="alert alert-danger py-2 small d-none mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i>
                Please upload or enter a URL for at least one: <strong>Product Photo</strong> or <strong>Product Video (MP4)</strong>.
            </div>

            <div class="row g-3 align-items-stretch">
                <!-- Box 1: Product Photo -->
                <div class="col-lg-4 col-md-6">
                    <div id="mediaBoxPhoto" class="ad-card h-100" style="border-top: 4px solid #7B1E58;">
                        <div class="ad-card-header py-2 px-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold" style="color: #471A6B;"><i class="fa-solid fa-camera me-2" style="color: #C92A76;"></i>Product Photo</h6>
                            <span class="badge rounded-pill bg-warning-subtle text-dark" style="font-size: 0.68rem;">Photo / Video *</span>
                        </div>
                        <div class="p-3">
                            <div class="ad-upload-zone p-2">
                                <div class="ad-preview-box mb-2" style="min-height: 92px; max-height: 110px;">
                                    <img id="mainImagePreview"
                                         src="{{ $product->main_image_url ?? '' }}"
                                         alt="Main Preview"
                                         style="max-height: 96px; object-fit: contain;"
                                         class="{{ $product->main_image_url ? '' : 'd-none' }}">
                                    @if(!$product->main_image_url)
                                        <small class="text-muted text-center" style="font-size: 0.74rem;">JPG, JPEG, PNG, WEBP (Max 5MB)</small>
                                    @endif
                                </div>

                                <label class="form-label small fw-semibold mb-1">Choose Photo</label>
                                <input id="mainImageFileInput" type="file" name="main_image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm mb-2" data-preview-target="mainImagePreview">
                                <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>

                                <label class="form-label small fw-semibold mb-1">Or Image URL</label>
                                <input id="mainImageUrlInput" type="url" name="main_image_url" value="{{ old('main_image_url', filter_var($product->main_image, FILTER_VALIDATE_URL) ? $product->main_image : '') }}" class="form-control form-control-sm" placeholder="https://example.com/photo.jpg" data-url-preview-target="mainImagePreview">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Box 2: Product Video (MP4) -->
                <div class="col-lg-4 col-md-6">
                    <div id="mediaBoxVideo" class="ad-card h-100" style="border-top: 4px solid #D97706;">
                        <div class="ad-card-header py-2 px-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold" style="color: #471A6B;"><i class="fa-solid fa-film me-2 text-danger"></i>Product Video (MP4)</h6>
                            <span class="badge rounded-pill bg-warning-subtle text-dark" style="font-size: 0.68rem;">Photo / Video *</span>
                        </div>
                        <div class="p-3">
                            <div class="ad-upload-zone p-2">
                                <div class="ad-preview-box mb-2" style="min-height: 92px; max-height: 110px;">
                                    <video id="productVideoPreview"
                                           src="{{ $product->video_url ?? '' }}"
                                           controls muted playsinline
                                           class="w-100 rounded {{ $product->video_url ? '' : 'd-none' }}"
                                           style="max-height: 96px;"></video>
                                    @if(!$product->video_url)
                                        <small class="text-muted text-center" style="font-size: 0.74rem;">MP4 / WEBM / MOV (Max 15MB)</small>
                                    @endif
                                </div>

                                @if($product->video_url)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="remove_video" value="1" id="removeVideo">
                                        <label class="form-check-label small text-danger" for="removeVideo">Remove current video</label>
                                    </div>
                                @endif

                                <label class="form-label small fw-semibold mb-1">Choose Video (MP4)</label>
                                <input id="videoFileInput" type="file" name="video_file" accept=".mp4,.webm,.mov" class="form-control form-control-sm mb-2" data-video-preview-target="productVideoPreview">
                                <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>

                                <label class="form-label small fw-semibold mb-1">Or Video URL</label>
                                <input id="videoUrlInput" type="url" name="video_url" value="{{ old('video_url', filter_var($product->video_path, FILTER_VALIDATE_URL) ? $product->video_path : '') }}" class="form-control form-control-sm" placeholder="https://example.com/video.mp4">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Box 3: Additional Photos (Optional) -->
                <div class="col-lg-4 col-md-12">
                    <div class="ad-card h-100" style="border-top: 4px solid #0D9488;">
                        <div class="ad-card-header py-2 px-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold" style="color: #471A6B;"><i class="fa-solid fa-images me-2 text-success"></i>Additional Photos</h6>
                            <span class="badge rounded-pill bg-success-subtle text-success" style="font-size: 0.68rem;">Optional</span>
                        </div>
                        <div class="p-3">
                            <div class="ad-upload-zone p-2">
                                @if($product->exists && $product->images->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        @foreach($product->images as $img)
                                            <div class="position-relative border rounded p-1 bg-light">
                                                <img src="{{ $img->image_url }}" alt="Gallery" style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px;">
                                                <button type="submit" form="delete-img-{{ $img->id }}" class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle p-0" style="width: 18px; height: 18px;" title="Remove image" onclick="return confirm('Remove this additional image?');">
                                                    <i class="fa-solid fa-xmark" style="font-size: 0.6rem;"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <label class="form-label small fw-semibold mb-1">Choose Gallery Photos (Multiple)</label>
                                <input id="additionalImagesInput" type="file" name="additional_images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm mb-2">
                                <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>
                                <div id="additionalImagesPreview" class="d-flex flex-wrap gap-1 mb-2"></div>

                                <label class="form-label small fw-semibold mb-1">Or Additional Image URLs</label>
                                <textarea name="additional_image_urls" rows="2" class="form-control form-control-sm" placeholder="One URL per line (optional)">{{ old('additional_image_urls') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Basic Details -->
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-gem text-warning me-2"></i>Basic Details</h5>
                    </div>
                    <div class="p-4 row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required placeholder="e.g. Infinia Gold Ring">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Product Code <span class="text-danger">*</span></label>
                            <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" class="form-control" required placeholder="e.g. SAO-RG-101">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Product Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string)old('category_id', $product->category_id) === (string)$cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} {{ !$cat->is_active ? '(Inactive)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Card Ribbon Badge</label>
                            <input type="text" name="badge_text" value="{{ old('badge_text', $product->badge_text) }}" class="form-control" list="badgeOptions" placeholder="e.g. BEST SELLER">
                            <datalist id="badgeOptions">
                                <option value="NEW ARRIVAL">
                                <option value="BEST SELLER">
                                <option value="TRENDING">
                                <option value="EXCLUSIVE">
                                <option value="SPECIAL">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Collection Name</label>
                            <input type="text" name="collection_name" value="{{ old('collection_name', $product->collection_name) }}" class="form-control" placeholder="e.g. Vienna Collection">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Design Type</label>
                            <input type="text" name="design_type" value="{{ old('design_type', $product->design_type) }}" class="form-control" placeholder="e.g. Solitaire Diamond Ring">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Design Number</label>
                            <input type="text" name="design_number" value="{{ old('design_number', $product->design_number) }}" class="form-control" placeholder="e.g. DGN-101">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Description</label>
                            <textarea name="description" rows="3" class="form-control" placeholder="Describe craftsmanship and design story...">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Standard Jewellery Specifications -->
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-sliders text-warning me-2"></i>Standard Jewellery Specifications</h5>
                    </div>
                    <div class="p-4 row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Metal Type</label>
                            <input type="text" name="metal_type" value="{{ old('metal_type', $product->metal_type) }}" class="form-control" placeholder="e.g. Yellow Gold">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gold Purity</label>
                            <input type="text" name="gold_purity" value="{{ old('gold_purity', $product->gold_purity) }}" class="form-control" list="purityOptions" placeholder="e.g. 22K (916)">
                            <datalist id="purityOptions">
                                <option value="14K (585)">
                                <option value="18K (750)">
                                <option value="22K (916)">
                                <option value="24K (999)">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Hallmark Information</label>
                            <input type="text" name="hallmark_info" value="{{ old('hallmark_info', $product->hallmark_info) }}" class="form-control" placeholder="e.g. BIS 916 Certified">
                        </div>

                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Gross Weight (g)</label>
                            <input type="number" step="0.001" min="0" name="gross_weight" value="{{ old('gross_weight', $product->gross_weight) }}" class="form-control">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Net Weight (g)</label>
                            <input type="number" step="0.001" min="0" name="net_gold_weight" value="{{ old('net_gold_weight', $product->net_gold_weight) }}" class="form-control">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Stone Weight (g)</label>
                            <input type="number" step="0.001" min="0" name="stone_weight" value="{{ old('stone_weight', $product->stone_weight) }}" class="form-control">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Diamond Weight (ct)</label>
                            <input type="number" step="0.001" min="0" name="diamond_weight" value="{{ old('diamond_weight', $product->diamond_weight) }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stone Type</label>
                            <input type="text" name="stone_type" value="{{ old('stone_type', $product->stone_type) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stone Colour</label>
                            <input type="text" name="stone_colour" value="{{ old('stone_colour', $product->stone_colour) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Diamond Quality</label>
                            <input type="text" name="diamond_quality" value="{{ old('diamond_quality', $product->diamond_quality) }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Making Type</label>
                            <input type="text" name="making_type" value="{{ old('making_type', $product->making_type) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jewellery Finish</label>
                            <input type="text" name="jewellery_finish" value="{{ old('jewellery_finish', $product->jewellery_finish) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">BIS Hallmark / HUID</label>
                            <input type="text" name="huid" value="{{ old('huid', $product->huid) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Occasion</label>
                            <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <input type="text" name="gender" value="{{ old('gender', $product->gender) }}" class="form-control" list="genderOptions">
                            <datalist id="genderOptions">
                                <option value="Women">
                                <option value="Men">
                                <option value="Unisex">
                                <option value="Kids">
                            </datalist>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Custom Label + Value Details Builder -->
                <div class="ad-card">
                    <div class="ad-card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-tags text-warning me-2"></i>Custom Product Details (Label & Value)</h5>
                            <small class="text-muted">Create any custom detail label and value to show on the product detail page</small>
                        </div>
                        <button type="button" id="addCustomSpecBtn" class="btn btn-sm ad-btn-gold">
                            <i class="fa-solid fa-plus me-1"></i> Add Custom Field
                        </button>
                    </div>
                    <div class="p-4">
                        <div id="customSpecsContainer" class="d-grid gap-2">
                            @php
                                $existingCustom = old('custom_spec_labels')
                                    ? collect(old('custom_spec_labels'))->map(fn ($lbl, $i) => ['label' => $lbl, 'value' => old('custom_spec_values')[$i] ?? ''])->all()
                                    : ($product->custom_specifications ?? []);
                            @endphp

                            @forelse($existingCustom as $spec)
                                <div class="row g-2 align-items-center custom-spec-row">
                                    <div class="col-md-5">
                                        <input type="text" name="custom_spec_labels[]" value="{{ $spec['label'] ?? '' }}" class="form-control" placeholder="Label (e.g. Ring Size / Certification)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="custom_spec_values[]" value="{{ $spec['value'] ?? '' }}" class="form-control" placeholder="Value (e.g. Size 14 / IGI Certified)">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-spec-row" title="Remove">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="row g-2 align-items-center custom-spec-row">
                                    <div class="col-md-5">
                                        <input type="text" name="custom_spec_labels[]" class="form-control" placeholder="Label (e.g. Size / Diamond Clarity)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="custom_spec_values[]" class="form-control" placeholder="Value (e.g. 2.4 Anna / VVS-EF)">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-spec-row" title="Remove">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar: Homepage Placement & Save -->
            <div class="col-lg-4">
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-toggle-on text-warning me-2"></i>Homepage Sections</h5>
                    </div>
                    <div class="p-3 d-grid gap-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="isBestseller" name="is_bestseller" value="1" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isBestseller">Show in BESTSELLERS Carousel</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="isOurProduct" name="is_our_product" value="1" {{ old('is_our_product', $product->is_our_product ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isOurProduct">Show in OUR PRODUCTS Grid</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="isNewArrival" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isNewArrival">Mark as New Arrival</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="isActive" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isActive">Is Active (Visible on Site)</label>
                        </div>

                        <div>
                            <label class="form-label small fw-semibold">Display Sort Order</label>
                            <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn ad-btn-gold py-2 fs-6">
                        <i class="fa-solid fa-floppy-disk me-2"></i>{{ $product->exists ? 'Update Jewellery Product' : 'Save Jewellery Product' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>

    @if($product->exists && $product->images->isNotEmpty())
        @foreach($product->images as $img)
            <form id="delete-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', $img) }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productCrudForm');
    const hasExistingPhoto = @json((bool) $product->main_image);
    const hasExistingVideo = @json((bool) $product->video_path);

    if (form) {
        form.addEventListener('submit', function (e) {
            const photoFile = document.getElementById('mainImageFileInput');
            const photoUrl = document.getElementById('mainImageUrlInput');
            const videoFile = document.getElementById('videoFileInput');
            const videoUrl = document.getElementById('videoUrlInput');
            const removeVideo = document.getElementById('removeVideo');
            const alertBox = document.getElementById('clientMediaAlert');
            const boxPhoto = document.getElementById('mediaBoxPhoto');
            const boxVideo = document.getElementById('mediaBoxVideo');

            const hasPhoto = (photoFile && photoFile.files && photoFile.files.length > 0)
                || (photoUrl && photoUrl.value.trim() !== '')
                || hasExistingPhoto;

            const removedExisting = removeVideo && removeVideo.checked;
            const hasVideo = (videoFile && videoFile.files && videoFile.files.length > 0)
                || (videoUrl && videoUrl.value.trim() !== '')
                || (hasExistingVideo && !removedExisting);

            if (!hasPhoto && !hasVideo) {
                e.preventDefault();
                if (alertBox) alertBox.classList.remove('d-none');
                if (boxPhoto) boxPhoto.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.35)';
                if (boxVideo) boxVideo.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.35)';
                document.getElementById('productMediaRowWrap')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                if (alertBox) alertBox.classList.add('d-none');
                if (boxPhoto) boxPhoto.style.boxShadow = '';
                if (boxVideo) boxVideo.style.boxShadow = '';
            }
        });
    }

    const container = document.getElementById('customSpecsContainer');
    const addBtn = document.getElementById('addCustomSpecBtn');

    if (addBtn && container) {
        addBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center custom-spec-row';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="custom_spec_labels[]" class="form-control" placeholder="Label (e.g. Size / Diamond Cut)">
                </div>
                <div class="col-md-6">
                    <input type="text" name="custom_spec_values[]" class="form-control" placeholder="Value (e.g. 16 Inches / Round)">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-spec-row" title="Remove">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>`;
            container.appendChild(row);
        });

        container.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-spec-row');
            if (!removeBtn) return;
            const row = removeBtn.closest('.custom-spec-row');
            if (container.querySelectorAll('.custom-spec-row').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach((inp) => inp.value = '');
            }
        });
    }
});
</script>
@endpush
