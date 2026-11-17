@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="m-0">Add New Department</h1>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Departments
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.departments.index') }}">Departments</a></li>
        <li class="breadcrumb-item active">Add Department</li>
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
                    <i class="fas fa-building me-1"></i> Department Information Form
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.departments.store') }}" novalidate>
                        @csrf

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
                                           value="{{ old('department_id') }}"
                                           placeholder="e.g. BSIT, BSCS, BSEE"
                                           required>
                                    @error('department_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Unique identification code for the department.</div>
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
                                           value="{{ old('college') }}"
                                           placeholder="e.g. College of Information and Computing Studies"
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
                                      placeholder="e.g. Bachelor of Science in Information Technology"
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Detailed title or description of the department/program.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Department
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
