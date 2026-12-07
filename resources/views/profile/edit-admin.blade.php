@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-3 gap-2">
        <h1 class="m-0">Edit Profile</h1>
        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Profile
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('profile') }}">Profile</a></li>
        <li class="breadcrumb-item active">Edit Profile</li>
    </ol>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-circle me-1"></i> Please correct the errors below:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Account Information Card --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-user-circle me-1"></i> Account Details
                    </div>
                    <div class="card-body p-4">
                        {{-- Profile Picture --}}
                        <div class="mb-4">
                            <label for="profile_picture" class="form-label fw-semibold">Profile Picture</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                @if($user->profile_picture_url)
                                    <img src="{{ $user->profile_picture_url }}"
                                         alt="{{ $user->name }}"
                                         class="rounded-circle img-thumbnail"
                                         style="width: 64px; height: 64px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                                         style="width: 64px; height: 64px; font-size: 1.5rem;">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <input type="file"
                                           name="profile_picture"
                                           id="profile_picture"
                                           accept="image/jpeg,image/png,image/webp"
                                           class="form-control form-control-sm @error('profile_picture') is-invalid @enderror">
                                    @error('profile_picture')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">JPG, PNG, or WebP. Max size: 2MB.</div>
                                </div>
                            </div>
                            @if($user->profile_picture_url)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_profile_picture" id="remove_profile_picture" value="1">
                                    <label class="form-check-label small text-danger" for="remove_profile_picture">
                                        Remove current profile picture
                                    </label>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Used for logging into your account.</div>
                        </div>

                        {{-- Read-only Fields --}}
                        <div class="row bg-light p-3 rounded mx-0 mt-3">
                            <div class="col-6">
                                <label class="form-label small text-muted text-uppercase fw-bold">Role <span class="fw-normal">(Read-only)</span></label>
                                <div>
                                    <span class="badge bg-dark fs-6 text-uppercase">
                                        <i class="fas fa-user-shield me-1"></i> {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted text-uppercase fw-bold">Status <span class="fw-normal">(Read-only)</span></label>
                                <div>
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i> Active
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Security / Change Password Card --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-key me-1"></i> Change Password <span class="small opacity-75">(Optional)</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            Leave password fields blank if you do not wish to change your current password.
                        </p>

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password"
                                       name="current_password"
                                       id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Enter your current password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimum 6 characters">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-control"
                                       placeholder="Repeat new password">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('profile') }}" class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
