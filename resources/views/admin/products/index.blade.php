@extends('layouts.admin')

@section('title', $onlyNewArrivals ? 'New Arrivals' : 'All Jewellery Products')
@section('page_title', $onlyNewArrivals ? 'New Arrivals Management' : 'Jewellery Products')
@section('page_subtitle', $onlyNewArrivals ? 'Products highlighted in the New Arrivals showcase' : 'Manage your complete showroom digital catalogue')

@section('content')
    <div class="ad-card mb-4">
        <div class="ad-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 font-cinzel fw-bold">
                {{ $onlyNewArrivals ? 'New Arrivals List' : 'All Products' }} ({{ $products->total() }})
            </h5>
            <a href="{{ route('admin.products.create') }}" class="btn ad-btn-gold btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Add New Product
            </a>
        </div>

        <div class="p-3 border-bottom bg-light bg-opacity-50">
            <form method="GET" action="{{ $onlyNewArrivals ? route('admin.products.new-arrivals') : route('admin.products.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, code, design no...">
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
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-grow-1"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    <a href="{{ $onlyNewArrivals ? route('admin.products.new-arrivals') : route('admin.products.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Jewellery Design</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Purity / Weight</th>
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
                            <td class="small text-muted">
                                {{ $product->gold_purity ?: '—' }}
                                @if($product->gross_weight)
                                    <div>{{ rtrim(rtrim(number_format((float)$product->gross_weight, 3, '.', ''), '0'), '.') }} g</div>
                                @endif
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
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-dark" title="Edit">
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
                                No jewellery products matched your criteria.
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
