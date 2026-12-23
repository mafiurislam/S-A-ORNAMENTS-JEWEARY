@extends('layouts.public')

@section('title', 'About Us — ' . $company->company_name)

@section('content')
    <section class="kisna-section py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 text-center">
                    <div class="p-4 p-md-5 rounded-3 bg-white border shadow-sm">
                        @if($company->logo_url)
                            <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="img-fluid rounded-3 mb-4" style="max-height: 220px;">
                        @else
                            <div class="sa-brand-monogram mx-auto mb-4" style="width: 110px; height: 110px; font-size: 2.2rem;">SA</div>
                        @endif
                        <h3 class="fw-bold mb-1">{{ $company->company_name }}</h3>
                        <p class="small text-uppercase mb-0" style="color: var(--sa-primary); letter-spacing: 0.2em;">Rajkot · Gujarat · India</p>
                    </div>
                </div>

                <div class="col-lg-7">
                    <h1 class="kisna-section-title mb-3">
                        {{ $company->about_title ?: 'Crafting Timeless Gold & Royal Heritage' }}
                    </h1>
                    <div class="mb-4" style="font-size: 1.05rem; line-height: 1.85;">
                        {!! nl2br(e($company->about_description ?: 'Welcome to S A ORNAMENTS.')) !!}
                    </div>
                    <a href="{{ route('collections') }}" class="sa-btn-luxury">
                        <span>Explore Collections</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
