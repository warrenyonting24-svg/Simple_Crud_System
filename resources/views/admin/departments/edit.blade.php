@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="m-0">Edit Department</h1>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Departments
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.departments.index') }}">Departments</a></li>
        <li class="breadcrumb-item active">Edit Department ({{ $department->department_id }})</li>
    </ol>

    {{-- Validation Error Alerts --}}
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
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-edit me-1"></i> Edit Department Information
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.departments.update', $department) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-5">
                                <label for="department_id" class="form-label fw-semibold">
                                    Department Code <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    <input type="text"
                                           name="department_id"
                                           id="department_id"
                                           class="form-control text-uppercase @error('department_id') is-invalid @enderror"
                                           value="{{ old('department_id', $department->department_id) }}"
                                           required>
                                    @error('department_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Unique identification code.</div>
                            </div>

                            <div class="col-md-7">
                                <label for="college" class="form-label fw-semibold">
                                    College <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                    <input type="text"
                                           name="college"
                                           id="college"
                                           class="form-control @error('college') is-invalid @enderror"
                                           value="{{ old('college', $department->college) }}"
                                           required>
                                    @error('college')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">College or school name.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Department Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description"
                                      id="description"
                                      rows="3"
                                      class="form-control @error('description') is-invalid @enderror"
                                      required>{{ old('description', $department->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Detailed title or description.</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-info-circle me-1"></i> {{ $department->students()->count() }} enrolled student(s)
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Department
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
