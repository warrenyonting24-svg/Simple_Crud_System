@extends('layouts.side-nav')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1 class="m-0">Account Management</h1>
        <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i> Add Account
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Account Management</li>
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
        <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
            <div class="card bg-primary text-white h-100 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-bold">Total Accounts</div>
                        <div class="display-6 fw-bold">{{ $totalAccounts }}</div>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
            <div class="card bg-success text-white h-100 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-bold">Active Accounts</div>
                        <div class="display-6 fw-bold">{{ $activeAccounts }}</div>
                    </div>
                    <div>
                        <i class="fas fa-user-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
            <div class="card bg-secondary text-white h-100 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-bold">Inactive Accounts</div>
                        <div class="display-6 fw-bold">{{ $inactiveAccounts }}</div>
                    </div>
                    <div>
                        <i class="fas fa-user-slash fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <i class="fas fa-filter me-1"></i> Filter & Search Accounts
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.accounts.index') }}" class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label small fw-semibold">Search by Name or Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" id="search" class="form-control"
                               placeholder="e.g. John Doe, user@example.com"
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="role" class="form-label small fw-semibold">Role</label>
                    <select name="role" id="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'role', 'status']))
                        <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Accounts Table Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-table me-1"></i> User Accounts ({{ $accounts->total() }} records)
            </div>
            <div>
                <span class="badge bg-light text-dark border">Page {{ $accounts->currentPage() }} of {{ $accounts->lastPage() }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" style="width: 70px;">#</th>
                            <th scope="col">Full Name</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end" style="width: 280px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $account)
                            <tr>
                                <td>{{ $account->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $account->name }}</div>
                                    @if($account->id === auth()->id())
                                        <span class="badge bg-info text-dark small">Current Session</span>
                                    @endif
                                </td>
                                <td>{{ $account->email }}</td>
                                <td>
                                    @if($account->role === 'admin')
                                        <span class="badge bg-dark text-white"><i class="fas fa-user-shield me-1"></i>Admin</span>
                                    @else
                                        <span class="badge bg-info text-dark"><i class="fas fa-user-graduate me-1"></i>Student</span>
                                    @endif
                                </td>
                                <td>
                                    @if((int) $account->status === 1)
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i>Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @php
                                        $isSelf = $account->id === auth()->id();
                                        $isLastAdmin = $account->role === 'admin' && $activeAccounts <= 1;
                                        $hasStudent = $account->student !== null;
                                    @endphp

                                    <div class="btn-group btn-group-sm" role="group">
                                        {{-- Edit Action --}}
                                        <a href="{{ route('admin.accounts.edit', $account->id) }}"
                                           class="btn btn-outline-primary"
                                           title="Edit Account Details">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        {{-- Activate / Deactivate Action --}}
                                        @if((int) $account->status === 1)
                                            @if($isSelf)
                                                <button type="button" class="btn btn-outline-secondary" disabled title="You cannot deactivate your own account">
                                                    <i class="fas fa-ban"></i> Deactivate
                                                </button>
                                            @elseif($isLastAdmin)
                                                <button type="button" class="btn btn-outline-secondary" disabled title="Cannot deactivate the last active administrator">
                                                    <i class="fas fa-ban"></i> Deactivate
                                                </button>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('admin.accounts.deactivate', $account->id) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to deactivate the account for {{ addslashes($account->name) }}?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning" title="Deactivate this account">
                                                        <i class="fas fa-ban"></i> Deactivate
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <form method="POST"
                                                  action="{{ route('admin.accounts.activate', $account->id) }}"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to reactivate the account for {{ addslashes($account->name) }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success" title="Activate this account">
                                                    <i class="fas fa-check"></i> Activate
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Delete Action --}}
                                        @if($isSelf)
                                            <button type="button" class="btn btn-outline-secondary" disabled title="You cannot delete your own administrator account">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        @elseif($isLastAdmin)
                                            <button type="button" class="btn btn-outline-secondary" disabled title="Cannot delete the last active administrator">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteAccountModal{{ $account->id }}"
                                                    title="Delete Account">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Delete Account Modal --}}
                                    <div class="modal fade" id="deleteAccountModal{{ $account->id }}" tabindex="-1" aria-labelledby="deleteAccountModalLabel{{ $account->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-start">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title" id="deleteAccountModalLabel{{ $account->id }}">
                                                        <i class="fas fa-exclamation-triangle me-1"></i> Confirm Account Deletion
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if($hasStudent)
                                                        <div class="alert alert-warning mb-0">
                                                            <i class="fas fa-exclamation-circle me-1"></i>
                                                            <strong>Cannot delete user account:</strong> This account has an associated student profile (Student ID: <strong>{{ $account->student->student_id }}</strong>).
                                                            Please manage or remove the associated student profile first to prevent accidental data loss.
                                                        </div>
                                                    @else
                                                        <p class="mb-2">Are you sure you want to permanently delete the account for <strong>{{ $account->name }}</strong> ({{ $account->email }})?</p>
                                                        <p class="text-danger small mb-0"><i class="fas fa-info-circle me-1"></i> This action cannot be undone.</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    @if(!$hasStudent && !$isSelf && !$isLastAdmin)
                                                        <form method="POST" action="{{ route('admin.accounts.destroy', $account->id) }}" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash-alt me-1"></i> Permanently Delete
                                                            </button>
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
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                                    No accounts found matching your filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($accounts->hasPages())
            <div class="card-footer bg-light d-flex justify-content-end py-2">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

