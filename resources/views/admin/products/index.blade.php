@extends('layouts.admin')

@section('title', $sectionContext['title'] ?? 'Jewellery Products')
@section('page_title', $sectionContext['title'] ?? 'Jewellery Products')
@section('page_subtitle', $sectionContext['subtitle'] ?? 'Manage photos, MP4 videos, and specifications')

@section('content')
    <div class="ad-card mb-4">
        <div class="ad-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 font-cinzel fw-bold" style="color: #221361;">
                    {{ $sectionContext['title'] }} ({{ $products->total() }})
                </h5>
            </div>
            <a href="{{ route('admin.products.create', $sectionContext['create_params'] ?? []) }}" class="btn ad-btn-gold btn-sm">
                <i class="fa-solid fa-plus me-1"></i> {{ $sectionContext['create_label'] ?? 'Add Photo / Video Product' }}
            </a>
        </div>

        <div class="p-3 border-bottom bg-light bg-opacity-50">
            <form method="GET" action="{{ $onlyNewArrivals ? route('admin.products.new-arrivals') : route('admin.products.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search name or code...">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="section" class="form-select">
                        <option value="">All Sections</option>
                        <option value="video" {{ ($section ?? '') === 'video' ? 'selected' : '' }}>Has Video (MP4)</option>
                        <option value="bestsellers" {{ ($section ?? '') === 'bestsellers' ? 'selected' : '' }}>Bestsellers</option>
                        <option value="our_products" {{ ($section ?? '') === 'our_products' ? 'selected' : '' }}>Our Products</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-grow-1"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    <a href="{{ $onlyNewArrivals ? route('admin.products.new-arrivals') : route('admin.products.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Photo / Video Preview</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Homepage Sections</th>
                        <th>New Arrival</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($product->main_image_url)
                                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="ad-thumb">
                                    @else
                                        <div class="ad-thumb d-flex align-items-center justify-content-center"><i class="fa-solid fa-gem text-warning"></i></div>
                                    @endif

                                    @if($product->video_url)
                                        <video src="{{ $product->video_url }}" muted loop autoplay playsinline class="ad-thumb border-danger" title="Autoplay MP4 Video"></video>
                                    @endif

                                    <div>
                                        <div class="fw-bold">{{ $product->name }}</div>
                                        @if($product->collection_name)
                                            <small class="text-muted">{{ $product->collection_name }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $product->product_code }}</span></td>
                            <td class="small fw-semibold">{{ $product->category?->name ?? '—' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @if($product->video_url)
                                        <span class="badge bg-danger-subtle text-danger rounded-pill"><i class="fa-solid fa-video me-1"></i>MP4 Video</span>
                                    @endif
                                    @if($product->is_bestseller)
                                        <span class="badge bg-primary-subtle text-primary rounded-pill">Bestsellers</span>
                                    @endif
                                    @if($product->is_our_product)
                                        <span class="badge bg-warning-subtle text-dark rounded-pill">Our Products</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-new-arrival', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $product->is_new_arrival ? 'btn-danger' : 'btn-outline-secondary' }}">
                                        <i class="fa-solid fa-star me-1"></i>{{ $product->is_new_arrival ? 'Yes' : 'No' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-active', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $product->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                @if($product->is_active)
                                    <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Preview">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-dark" title="Edit Photo / Video / Details">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this jewellery product permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No jewellery products matched this section yet. Click <strong>{{ $sectionContext['create_label'] ?? 'Add Photo / Video Product' }}</strong> above to upload one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
