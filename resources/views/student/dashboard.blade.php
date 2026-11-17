<!DOCTYPE html>
<html lang="en">

@include('partials.header')

<body class="bg-primary">

    <div id="layoutAuthentication">

        <div id="layoutAuthentication_content">

            <main>

                <div class="container">

                    <div class="row justify-content-center">

                        <div class="col-lg-5">

                            <div class="card shadow-lg border-0 rounded-lg mt-5">

                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">
                                        Student Information
                                    </h3>
                                </div>

                                <div class="card-body">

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

                                <div class="card-footer text-center py-3">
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

    <script src="{{ asset('dist/js/scripts.js') }}"></script>

</body>

</html>
