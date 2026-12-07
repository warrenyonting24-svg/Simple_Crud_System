<!DOCTYPE html>
<html lang="en">

@include('partials.header')

<body class="bg-primary">

    @include('partials.student-navbar')

    <div id="layoutAuthentication">

        <div id="layoutAuthentication_content">

            <main>

                <div class="container mb-5">

                    <div class="row justify-content-center">

                        <div class="col-lg-6">

                            <div class="card shadow-lg border-0 rounded-lg mt-4">

                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                    <h4 class="m-0 font-weight-light text-primary">
                                        <i class="fas fa-user-graduate me-2"></i>Student Information
                                    </h4>
                                    <a href="{{ route('profile') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-user-edit me-1"></i> My Profile
                                    </a>
                                </div>

                                <div class="card-body p-4">

                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if($student)
                                        <form>

                                            <div class="form-floating mb-3">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $student->student_id }}"
                                                    readonly
                                                />
                                                <label>Student ID</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $student->name }}"
                                                    readonly
                                                />
                                                <label>First Name</label>
                                            </div>

                                            @if($student->middlename)
                                                <div class="form-floating mb-3">
                                                    <input
                                                        class="form-control"
                                                        type="text"
                                                        value="{{ $student->middlename }}"
                                                        readonly
                                                    />
                                                    <label>Middle Name</label>
                                                </div>
                                            @endif

                                            <div class="form-floating mb-3">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $student->lastname }}"
                                                    readonly
                                                />
                                                <label>Last Name</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $student->department ? ($student->department->department_id . ' - ' . ($student->department->description ?? '')) : 'N/A' }}"
                                                    readonly
                                                />
                                                <label>Department</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    value="{{ $student->department->college ?? 'N/A' }}"
                                                    readonly
                                                />
                                                <label>College</label>
                                            </div>

                                        </form>
                                    @else
                                        <div class="alert alert-warning text-center my-3" role="alert">
                                            <i class="fas fa-user-slash fa-2x mb-2 d-block"></i>
                                            <h5 class="alert-heading mb-1">No Student Profile Linked</h5>
                                            <p class="mb-0 small text-muted">
                                                Your account ({{ $user->name ?? $user->email }}) does not have an associated student profile yet. Please contact your administrator.
                                            </p>
                                        </div>
                                    @endif

                                </div>

                                <div class="card-footer text-center py-3 bg-light d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">
                                        Logged in as: <strong>{{ auth()->user()->email }}</strong>
                                    </span>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                                        </button>
                                    </form>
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
