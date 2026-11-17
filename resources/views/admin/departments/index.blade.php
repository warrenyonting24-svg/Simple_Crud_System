@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="m-0">Department Management</h1>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Department
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Departments</li>
    </ol>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('danger'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i> {{ session('danger') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Metric Cards --}}
    <div class="row mb-4">
        <div class="col-xl-6 col-md-6 mb-3 mb-xl-0">
            <div class="card bg-primary text-white h-100 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-bold">Total Departments</div>
                        <div class="display-6 fw-bold">{{ $totalDepartments }}</div>
                    </div>
                    <div>
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-3 mb-xl-0">
            <div class="card bg-info text-white h-100 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-bold">Enrolled Students</div>
                        <div class="display-6 fw-bold">{{ $totalStudents }}</div>
                    </div>
                    <div>
                        <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <i class="fas fa-search me-1"></i> Search Departments
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.departments.index') }}" class="row g-3">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by department code, college, or description..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-filter me-1"></i> Search
                    </button>
                    @if(request()->filled('search'))
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Departments Table --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-table me-1"></i> Department List
            </div>
            <span class="badge bg-secondary">Showing {{ $departments->count() }} of {{ $departments->total() }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 140px;">Department Code</th>
                            <th scope="col">College</th>
                            <th scope="col">Description</th>
                            <th scope="col" class="text-center" style="width: 140px;">Students</th>
                            <th scope="col" class="text-end pe-4" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary text-uppercase">{{ $dept->department_id }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $dept->college }}</span>
                                </td>
                                <td class="text-muted small">
                                    {{ $dept->description }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        <i class="fas fa-user-graduate me-1"></i> {{ $dept->students_count }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.departments.edit', $dept) }}"
                                           class="btn btn-outline-secondary"
                                           title="Edit Department">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteDepartmentModal{{ $dept->id }}"
                                                title="Delete Department">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>

                                    {{-- Delete Modal --}}
                                    <div class="modal fade" id="deleteDepartmentModal{{ $dept->id }}" tabindex="-1" aria-labelledby="deleteDepartmentModalLabel{{ $dept->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-start">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteDepartmentModalLabel{{ $dept->id }}">
                                                        <i class="fas fa-exclamation-triangle text-danger me-1"></i> Confirm Delete
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if($dept->students_count > 0)
                                                        <div class="alert alert-warning mb-0">
                                                            <i class="fas fa-ban me-1"></i>
                                                            <strong>Cannot delete:</strong> This department has
                                                            <strong>{{ $dept->students_count }} enrolled student(s)</strong>.
                                                            A department assigned to existing students cannot be deleted.
                                                        </div>
                                                    @else
                                                        Are you sure you want to delete the department <strong>{{ $dept->department_id }}</strong> ({{ $dept->college }})?
                                                        This action cannot be undone.
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    @if($dept->students_count == 0)
                                                        <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Delete Department</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-building fa-2x mb-2 d-block"></i>
                                    No departments found. <a href="{{ route('admin.departments.create') }}">Add a new department</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($departments->hasPages())
            <div class="card-footer bg-light">
                {{ $departments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
