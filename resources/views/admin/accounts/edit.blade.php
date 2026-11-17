@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="m-0">Edit Account</h1>
        <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Accounts
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.accounts.index') }}">Account Management</a></li>
        <li class="breadcrumb-item active">Edit Account ({{ $account->name }})</li>
    </ol>

    {{-- Error Flash Notification --}}
    @if(session('danger'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i> {{ session('danger') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-user-edit me-1"></i> Editing: <strong>{{ $account->name }}</strong>
                    </div>
                    <div>
                        @if((int) $account->status === 1)
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>
                        @else
                            <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i>Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.accounts.update', $account->id) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $account->name) }}"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email"
                                           name="email"
                                           id="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $account->email) }}"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="role" class="form-label fw-semibold">
                                    Account Role <span class="text-danger">*</span>
                                </label>
                                <select name="role"
                                        id="role"
                                        class="form-select @error('role') is-invalid @enderror"
                                        required>
                                    <option value="student" {{ old('role', $account->role) === 'student' ? 'selected' : '' }}>Student</option>
                                    <option value="admin" {{ old('role', $account->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if($account->id === auth()->id())
                                    <div class="form-text text-warning">
                                        <i class="fas fa-info-circle me-1"></i> You are currently editing your own account. Removing your administrator role is prohibited.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card bg-light border-0 p-3 mb-4 rounded-3">
                            <div class="fw-semibold mb-2">
                                <i class="fas fa-key me-1 text-primary"></i> Change Password <span class="text-muted small fw-normal">(Optional — leave blank to keep current password)</span>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="password" class="form-label small fw-semibold">New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password"
                                               name="password"
                                               id="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Enter new password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-text small">Minimum 6 characters.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password"
                                               name="password_confirmation"
                                               id="password_confirmation"
                                               class="form-control"
                                               placeholder="Re-enter new password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <div>
                                <span class="text-muted small">
                                    Account Status is managed via Activate / Deactivate on the accounts list.
                                </span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

