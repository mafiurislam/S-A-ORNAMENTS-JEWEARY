@extends('layouts.admin')

@section('title', 'Admin Profile')
@section('page_title', 'Administrator Profile')
@section('page_subtitle', 'Update your administrator name, Admin ID, email, or security password')

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="ad-card h-100">
                <div class="ad-card-header">
                    <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-user-pen text-warning me-2"></i>Profile Details</h5>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Admin Login ID (Username)</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>

                        <button type="submit" class="btn ad-btn-gold px-4">
                            <i class="fa-solid fa-check me-1"></i> Save Profile Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="ad-card h-100">
                <div class="ad-card-header">
                    <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-key text-warning me-2"></i>Change Password</h5>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="6" required>
                        </div>

                        <button type="submit" class="btn btn-dark px-4">
                            <i class="fa-solid fa-shield-halved me-1 text-warning"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
