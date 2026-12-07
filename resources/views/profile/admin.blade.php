@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-3 gap-2">
        <h1 class="m-0">My Profile</h1>
        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
            <i class="fas fa-user-edit me-1"></i> Edit Profile
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Profile</li>
    </ol>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- Profile Summary Card --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        @if($user->profile_picture_url)
                            <img src="{{ $user->profile_picture_url }}"
                                 alt="{{ $user->name }}"
                                 class="rounded-circle img-thumbnail shadow-sm"
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-sm"
                                 style="width: 120px; height: 120px; font-size: 3rem;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        @endif
                    </div>

                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>

                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="badge bg-dark text-uppercase">
                            <i class="fas fa-user-shield me-1"></i> {{ ucfirst($user->role) }}
                        </span>
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i> Active
                        </span>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="fas fa-user-edit me-1"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>

        {{-- Account Details Card --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-id-card me-1"></i> Account Information
                </div>
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-semibold">Full Name</div>
                        <div class="col-sm-8 fw-bold">{{ $user->name }}</div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-semibold">Email Address</div>
                        <div class="col-sm-8">{{ $user->email }}</div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-semibold">Account Role</div>
                        <div class="col-sm-8">
                            <span class="badge bg-dark text-uppercase">{{ ucfirst($user->role) }}</span>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-0">
                        <div class="col-sm-4 text-muted fw-semibold">Account Status</div>
                        <div class="col-sm-8">
                            @if((int) $user->status === 1)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
