@extends('layouts.public')

@section('title', 'Contact Information — ' . $company->company_name)

@section('content')
    <section class="kisna-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="kisna-section-title">CONTACT INFORMATION</h1>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="sa-spec-card text-center p-4 bg-white">
                        <i class="fa-solid fa-location-dot fa-2x mb-3" style="color: var(--sa-primary);"></i>
                        <h5 class="fw-bold mb-2">Showroom Address</h5>
                        <p class="mb-0 text-muted">{{ $company->address }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="sa-spec-card text-center p-4 bg-white">
                        <i class="fa-solid fa-phone fa-2x mb-3" style="color: var(--sa-primary);"></i>
                        <h5 class="fw-bold mb-2">Telephone</h5>
                        <p class="mb-0">
                            <a href="tel:{{ preg_replace('/\s+/', '', (string) $company->phone) }}" class="text-decoration-none fw-bold text-dark fs-5">
                                {{ $company->phone }}
                            </a>
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="sa-spec-card text-center p-4 bg-white">
                        <i class="fa-regular fa-envelope fa-2x mb-3" style="color: var(--sa-primary);"></i>
                        <h5 class="fw-bold mb-2">Email</h5>
                        <p class="mb-0">
                            <a href="mailto:{{ $company->email }}" class="text-decoration-none fw-semibold text-dark">
                                {{ $company->email }}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
