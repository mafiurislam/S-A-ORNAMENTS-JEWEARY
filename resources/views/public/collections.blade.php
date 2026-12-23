@extends('layouts.public')

@section('title', 'All Collections — ' . $company->company_name)

@section('content')
    <section class="kisna-section py-4 py-lg-5">
        <div class="kisna-section-header justify-content-center text-center mb-4">
            <h1 class="kisna-section-title">
                {{ $onlyNew ? 'NEW ARRIVALS' : 'ALL JEWELLERY COLLECTIONS' }}
            </h1>
        </div>

        <div class="sa-category-pills">
            <a href="{{ route('collections') }}" class="sa-pill {{ ($categorySlug === '' && !$onlyNew) ? 'active' : '' }}">
                All Jewellery
            </a>
            @foreach($categories as $category)
                @if($category->products_count > 0 || $categorySlug === $category->slug)
                    <a href="{{ route('collections', ['category' => $category->slug]) }}"
                       class="sa-pill {{ $categorySlug === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endif
            @endforeach
        </div>

        @if($products->isNotEmpty())
            <div class="row g-3 g-lg-4">
                @foreach($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('public.partials.product-card', ['product' => $product, 'showCardVideo' => true])
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 border rounded-3">
                <p class="text-muted mb-3">No jewellery designs matched this category.</p>
                <a href="{{ route('collections') }}" class="sa-btn-luxury">View All Jewellery</a>
            </div>
        @endif
    </section>
@endsection
