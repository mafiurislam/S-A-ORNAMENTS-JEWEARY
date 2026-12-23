@extends('layouts.admin')

@section('title', 'Category Management')
@section('page_title', 'Jewellery Categories')
@section('page_subtitle', 'Dynamically organize all jewellery collections shown on the public catalogue')

@section('content')
    <div class="ad-card">
        <div class="ad-card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-cinzel fw-bold">All Categories ({{ $categories->count() }})</h5>
            <a href="{{ route('admin.categories.create') }}" class="btn ad-btn-gold btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Add Category
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Order</th>
                        <th>Category</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $category->sort_order }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="ad-thumb">
                                    @else
                                        <div class="ad-thumb d-flex align-items-center justify-content-center"><i class="fa-solid fa-layer-group text-warning"></i></div>
                                    @endif
                                    <div>
                                        <div class="fw-bold">{{ $category->name }}</div>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $category->products_count }} products</span></td>
                            <td>
                                <form action="{{ route('admin.categories.toggle-active', $category) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $category->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete category {{ $category->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
