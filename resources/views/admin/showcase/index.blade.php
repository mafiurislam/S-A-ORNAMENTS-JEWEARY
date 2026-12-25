@extends('layouts.admin')

@section('title', ($tab ?? 'all') === 'collections' ? 'Explore Collections' : (($tab ?? 'all') === 'discover' ? 'Discover Special' : 'Discover Special & Explore Collections'))
@section('page_title', ($tab ?? 'all') === 'collections' ? 'Explore Collections Section' : (($tab ?? 'all') === 'discover' ? 'Discover Special Section' : 'Discover Special & Explore Collections'))
@section('page_subtitle', 'Upload images, edit titles, and set target links for your homepage showcase sections')

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.showcase.index', ['tab' => 'discover']) }}" class="btn btn-sm {{ ($tab ?? 'all') === 'discover' ? 'ad-btn-gold' : 'btn-outline-dark bg-white' }}">
            <i class="fa-solid fa-table-cells-large me-1"></i> Discover Special (4 Bento Cards)
        </a>
        <a href="{{ route('admin.showcase.index', ['tab' => 'collections']) }}" class="btn btn-sm {{ ($tab ?? 'all') === 'collections' ? 'ad-btn-gold' : 'btn-outline-dark bg-white' }}">
            <i class="fa-solid fa-panorama me-1"></i> Explore Collections (4 Wide Banners)
        </a>
        <a href="{{ route('admin.showcase.index') }}" class="btn btn-sm {{ ($tab ?? 'all') === 'all' ? 'ad-btn-gold' : 'btn-outline-dark bg-white' }}">
            Show Both
        </a>
    </div>

    @if(($tab ?? 'all') !== 'collections')
        <div id="discover-special" class="ad-card mb-4">
            <div class="ad-card-header">
                <h5 class="mb-0 font-display-admin fw-bold" style="color: #471A6B;">
                    <i class="fa-solid fa-table-cells-large text-warning me-2"></i>Discover Special (Bento Showcase Cards)
                </h5>
            </div>
            <div class="p-4 row g-4">
                @foreach($discoverSpecial as $item)
                    <div class="col-lg-6">
                        <form method="POST" action="{{ route('admin.showcase.update', $item) }}" enctype="multipart/form-data" class="border rounded-4 p-3 bg-light bg-opacity-50 h-100">
                            @csrf
                            @method('PUT')
                            <div class="d-flex gap-3 align-items-center mb-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="rounded-3 border" style="width: 90px; height: 90px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <span class="badge bg-primary-subtle text-primary mb-1">{{ strtoupper(str_replace('_', ' ', $item->slot_key)) }}</span>
                                    <input type="text" name="title" value="{{ $item->title }}" class="form-control form-control-sm fw-bold" required>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-8">
                                    <label class="form-label small fw-semibold mb-1">Link URL</label>
                                    <input type="text" name="link_url" value="{{ $item->link_url }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Order</label>
                                    <input type="number" name="sort_order" value="{{ $item->sort_order }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <div class="ad-upload-zone p-2">
                                        <label class="form-label small fw-semibold mb-1">Choose New Image</label>
                                        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                        <span class="badge bg-success-subtle text-success d-none mt-1 ad-file-status"></span>
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-between align-items-center pt-2">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label small">Active</label>
                                    </div>
                                    <button type="submit" class="btn btn-sm ad-btn-gold">Save Card</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(($tab ?? 'all') !== 'discover')
        <div id="explore-collections" class="ad-card">
            <div class="ad-card-header">
                <h5 class="mb-0 font-display-admin fw-bold" style="color: #471A6B;">
                    <i class="fa-solid fa-panorama text-warning me-2"></i>Explore Collections (2x2 Wide Banners)
                </h5>
            </div>
            <div class="p-4 row g-4">
                @foreach($exploreCollections as $item)
                    <div class="col-lg-6">
                        <form method="POST" action="{{ route('admin.showcase.update', $item) }}" enctype="multipart/form-data" class="border rounded-4 p-3 bg-light bg-opacity-50 h-100">
                            @csrf
                            @method('PUT')
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-100 rounded-3 border mb-3" style="height: 135px; object-fit: cover;">

                            <div class="row g-2">
                                <div class="col-md-8">
                                    <label class="form-label small fw-semibold mb-1">Collection Title</label>
                                    <input type="text" name="title" value="{{ $item->title }}" class="form-control form-control-sm fw-bold" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Order</label>
                                    <input type="number" name="sort_order" value="{{ $item->sort_order }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold mb-1">Link URL</label>
                                    <input type="text" name="link_url" value="{{ $item->link_url }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <div class="ad-upload-zone p-2">
                                        <label class="form-label small fw-semibold mb-1">Choose New Banner Image</label>
                                        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                        <span class="badge bg-success-subtle text-success d-none mt-1 ad-file-status"></span>
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-between align-items-center pt-2">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label small">Active</label>
                                    </div>
                                    <button type="submit" class="btn btn-sm ad-btn-gold">Save Collection</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
