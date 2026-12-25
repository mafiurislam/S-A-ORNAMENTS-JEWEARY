@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add New Product')
@section('page_title', $product->exists ? 'Edit Jewellery Product' : 'Add New Jewellery Product')
@section('page_subtitle', 'Configure images, MP4 product video, specifications, and custom detail labels')

@section('content')
    <form method="POST"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif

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

            <!-- Right Column: Images, MP4 Video & Placement -->
            <div class="col-lg-4">
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-camera text-warning me-2"></i>Product Photo (Optional)</h5>
                        <small class="text-muted">Upload a photo, an MP4 video below, or both</small>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3">
                                <img id="mainImagePreview"
                                     src="{{ $product->main_image_url ?? '' }}"
                                     alt="Main Preview"
                                     class="{{ $product->main_image_url ? '' : 'd-none' }}">
                                @if(!$product->main_image_url)
                                    <small class="text-muted">Upload JPG, JPEG, PNG or WEBP (Max 5MB)</small>
                                @endif
                            </div>

                            <label class="form-label small fw-semibold">Choose Product Photo</label>
                            <input type="file" name="main_image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" data-preview-target="mainImagePreview">
                            <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>

                            <label class="form-label small fw-semibold mt-2">Or Add Image URL</label>
                            <input type="url" name="main_image_url" value="{{ old('main_image_url', filter_var($product->main_image, FILTER_VALIDATE_URL) ? $product->main_image : '') }}" class="form-control" placeholder="https://example.com/jewellery.jpg" data-url-preview-target="mainImagePreview">
                        </div>
                    </div>
                </div>

                <!-- Product Autoplay Video (MP4) -->
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-film text-danger me-2"></i>Product Video MP4 (Optional)</h5>
                        <small class="text-muted">Plays automatically in product cards & detail view</small>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            <div class="ad-preview-box mb-3" style="min-height: 120px;">
                                <video id="productVideoPreview"
                                       src="{{ $product->video_url ?? '' }}"
                                       controls muted playsinline
                                       class="w-100 rounded {{ $product->video_url ? '' : 'd-none' }}"
                                       style="max-height: 170px;"></video>
                                @if(!$product->video_url)
                                    <small class="text-muted">Optional auto-playing MP4 / WEBM video</small>
                                @endif
                            </div>

                            @if($product->video_url)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="remove_video" value="1" id="removeVideo">
                                    <label class="form-check-label small text-danger" for="removeVideo">Remove current video</label>
                                </div>
                            @endif

                            <label class="form-label small fw-semibold">Choose MP4 / WEBM Video (Max 15MB)</label>
                            <input type="file" name="video_file" accept=".mp4,.webm,.mov" class="form-control mb-2" data-video-preview-target="productVideoPreview">
                            <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>

                            <label class="form-label small fw-semibold mt-2">Or Video URL</label>
                            <input type="url" name="video_url" value="{{ old('video_url', filter_var($product->video_path, FILTER_VALIDATE_URL) ? $product->video_path : '') }}" class="form-control" placeholder="https://example.com/video.mp4">
                        </div>
                    </div>
                </div>

                <!-- Additional Photos -->
                <div class="ad-card mb-4">
                    <div class="ad-card-header">
                        <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-images text-warning me-2"></i>Additional Photos</h5>
                    </div>
                    <div class="p-3">
                        <div class="ad-upload-zone">
                            @if($product->exists && $product->images->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($product->images as $img)
                                        <div class="position-relative border rounded p-1 bg-light">
                                            <img src="{{ $img->image_url }}" alt="Gallery" class="ad-thumb">
                                            <button type="submit" form="delete-img-{{ $img->id }}" class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle p-0" style="width: 22px; height: 22px;" title="Remove image" onclick="return confirm('Remove this additional image?');">
                                                <i class="fa-solid fa-xmark" style="font-size: 0.7rem;"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <label class="form-label small fw-semibold">Choose Multiple Gallery Photos</label>
                            <input id="additionalImagesInput" type="file" name="additional_images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2">
                            <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>
                            <div id="additionalImagesPreview" class="d-flex flex-wrap gap-2 mb-3"></div>

                            <label class="form-label small fw-semibold">Or Additional Image URLs (one per line)</label>
                            <textarea name="additional_image_urls" rows="2" class="form-control" placeholder="https://...">{{ old('additional_image_urls') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Display & Homepage Placement -->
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
