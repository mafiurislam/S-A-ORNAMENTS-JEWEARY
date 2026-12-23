@extends('layouts.admin')

@section('title', 'Banner Management')
@section('page_title', 'Hero Banner Slider')
@section('page_subtitle', 'Manage up to 18 promotional jewellery banners and their display order')

@section('content')
    <div class="ad-card">
        <div class="ad-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 font-cinzel fw-bold">All Banners ({{ $banners->count() }} / {{ \App\Models\Banner::MAX_BANNERS }})</h5>
            </div>
            <div class="d-flex gap-2">
                @if($banners->isNotEmpty())
                    <button type="submit" form="reorderBannersForm" class="btn btn-outline-dark btn-sm">
                        <i class="fa-solid fa-arrow-up-down me-1"></i> Save Order
                    </button>
                @endif
                @if($canAddMore)
                    <a href="{{ route('admin.banners.create') }}" class="btn ad-btn-gold btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> Add Banner
                    </a>
                @endif
            </div>
        </div>

        <form id="reorderBannersForm" action="{{ route('admin.banners.reorder') }}" method="POST">
            @csrf
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th style="width: 110px;">Position</th>
                        <th>Banner Preview</th>
                        <th>Banner Details</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td>
                                <input type="number" form="reorderBannersForm" name="orders[{{ $banner->id }}]" value="{{ $banner->display_order }}" min="1" max="100" class="form-control form-control-sm text-center fw-bold" style="width: 78px;">
                            </td>
                            <td>
                                @if($banner->desktop_image_url)
                                    <img src="{{ $banner->desktop_image_url }}" alt="{{ $banner->banner_name }}" class="rounded border" style="width: 145px; height: 76px; object-fit: cover;">
                                @else
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="width: 145px; height: 76px;">
                                        <i class="fa-solid fa-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $banner->banner_name }}</div>
                                @if($banner->title)
                                    <div class="small text-dark">{{ $banner->title }}</div>
                                @endif
                                @if($banner->subtitle)
                                    <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($banner->subtitle, 80) }}</small>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.banners.toggle-active', $banner) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $banner->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete banner {{ $banner->banner_name }}?');">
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
                            <td colspan="5" class="text-center py-5 text-muted">No banners added yet. Minimum 5 recommended.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
