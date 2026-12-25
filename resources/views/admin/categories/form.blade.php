@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page_title', $category->exists ? 'Edit Jewellery Category' : 'Add Jewellery Category')
@section('page_subtitle', 'Categories update dynamically across the homepage and collection filters')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="ad-card">
                <div class="ad-card-header">
                    <h5 class="mb-0 font-cinzel fw-bold">{{ $category->exists ? $category->name : 'New Jewellery Category' }}</h5>
                </div>
                <div class="p-4">
                    <form method="POST"
                          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        @if($category->exists)
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required placeholder="e.g. Gold Necklace">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Display Order</label>
                                <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 1) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" rows="3" class="form-control" placeholder="Short description of this collection">{{ old('description', $category->description) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <div class="ad-upload-zone h-100">
                                    <label class="form-label fw-semibold">Choose Category Photo</label>
                                    <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" data-preview-target="categoryPreview">
                                    <span class="badge bg-success-subtle text-success d-none mb-2 ad-file-status"></span>
                                    <label class="form-label small text-muted mt-1">Or Image URL</label>
                                    <input type="url" name="image_url" value="{{ old('image_url', filter_var($category->image, FILTER_VALIDATE_URL) ? $category->image : '') }}" class="form-control" placeholder="https://..." data-url-preview-target="categoryPreview">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Preview</label>
                                <div class="ad-preview-box">
                                    <img id="categoryPreview" src="{{ $category->image_url ?? '' }}" alt="Category preview" class="{{ $category->image_url ? '' : 'd-none' }}">
                                    @if(!$category->image_url)
                                        <small class="text-muted">Image preview appears here</small>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="catActive" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="catActive">Category Active (Visible on website)</label>
                                </div>
                            </div>

                            <div class="col-12 d-flex gap-2 pt-2">
                                <button type="submit" class="btn ad-btn-gold px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $category->exists ? 'Update Category' : 'Save Category' }}
                                </button>
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
