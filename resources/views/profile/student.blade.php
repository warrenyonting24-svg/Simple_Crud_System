<!DOCTYPE html>
<html lang="en">

@include('partials.header')
<title>My Profile - Laboratory Examination System</title>

<body class="bg-primary">

    @include('partials.student-navbar')

    <div id="layoutAuthentication">

        <div id="layoutAuthentication_content">

            <main>

                <div class="container mb-5">

                    <div class="row justify-content-center">

                        <div class="col-lg-8">

                            <div class="card shadow-lg border-0 rounded-lg mt-4">

                                <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
                                    <h4 class="m-0 font-weight-light text-primary">
                                        <i class="fas fa-user-circle me-2"></i>My Profile
                                    </h4>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-arrow-left me-1"></i> Dashboard
                                        </a>
                                        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-user-edit me-1"></i> Edit Profile
                                        </a>
                                    </div>
                                </div>

                                <div class="card-body p-4">

                                    {{-- Flash Notifications --}}
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    {{-- Profile Header --}}
                                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3 pb-4 mb-4 border-bottom">
                                        @if($user->profile_picture_url)
                                            <img src="{{ $user->profile_picture_url }}"
                                                 alt="{{ $user->name }}"
                                                 class="rounded-circle img-thumbnail shadow-sm"
                                                 style="width: 96px; height: 96px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                                 style="width: 96px; height: 96px; font-size: 2.5rem;">
                                                <i class="fas fa-user-graduate"></i>
                                            </div>
                                        @endif
                                        <div class="text-center text-sm-start">
                                            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                                            <p class="text-muted mb-2">{{ $user->email }}</p>
                                            <span class="badge bg-info text-dark text-uppercase me-1">
                                                <i class="fas fa-user-graduate me-1"></i> Student
                                            </span>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Active
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Personal & Academic Details --}}
                                    <h5 class="text-secondary mb-3">
                                        <i class="fas fa-id-card me-1"></i> Student & Account Information
                                    </h5>

                                    @if($student)
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">First Name</div>
                                                    <div class="fw-semibold">{{ $student->name }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">Middle Name</div>
                                                    <div class="fw-semibold">{{ $student->middlename ?: '—' }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">Last Name</div>
                                                    <div class="fw-semibold">{{ $student->lastname }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">Student ID</div>
                                                    <div class="fw-bold text-primary">{{ $student->student_id }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">Department</div>
                                                    <div class="fw-bold">{{ $student->department->department_id ?? 'N/A' }}</div>
                                                    <div class="small text-muted">{{ $student->department->description ?? '' }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="p-3 bg-light rounded h-100">
                                                    <div class="text-uppercase small fw-bold text-muted">College</div>
                                                    <div class="fw-semibold">{{ $student->department->college ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-3" role="alert">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            No linked student academic record found for this account.
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                                            <i class="fas fa-user-edit me-1"></i> Edit Profile
                                        </a>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('dist/js/scripts.js') }}"></script>

</body>

</html>
