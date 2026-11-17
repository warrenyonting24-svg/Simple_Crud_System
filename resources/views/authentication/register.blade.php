@include('partials.header')
<title>Student Registration - Laboratory Examination System</title>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container mb-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header text-center py-4">
                                    <h3 class="font-weight-light mb-1">Student Registration</h3>
                                    <span class="text-muted small">Laboratory Examination System</span>
                                </div>
                                <div class="card-body p-4">

                                    {{-- General Error Alert if Any --}}
                                    @if($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Please correct the errors below to complete registration.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <form action="{{ route('process_register') }}" method="POST">
                                        @csrf

                                        {{-- 1. Full Name Row: First Name, Middle Name, Last Name --}}
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input type="text"
                                                           name="name"
                                                           id="name"
                                                           class="form-control @error('name') is-invalid @enderror"
                                                           placeholder="First name"
                                                           value="{{ old('name') }}"
                                                           required>
                                                    <label for="name">First Name <span class="text-danger">*</span></label>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input type="text"
                                                           name="middlename"
                                                           id="middlename"
                                                           class="form-control @error('middlename') is-invalid @enderror"
                                                           placeholder="Middle name"
                                                           value="{{ old('middlename') }}">
                                                    <label for="middlename">Middle Name (Optional)</label>
                                                    @error('middlename')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           name="lastname"
                                                           id="lastname"
                                                           class="form-control @error('lastname') is-invalid @enderror"
                                                           placeholder="Last name"
                                                           value="{{ old('lastname') }}"
                                                           required>
                                                    <label for="lastname">Last Name <span class="text-danger">*</span></label>
                                                    @error('lastname')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 2. Student ID and 3. Department Row --}}
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input type="text"
                                                           name="student_id"
                                                           id="student_id"
                                                           class="form-control @error('student_id') is-invalid @enderror"
                                                           placeholder="Student ID"
                                                           value="{{ old('student_id') }}"
                                                           required>
                                                    <label for="student_id">Student ID <span class="text-danger">*</span></label>
                                                    @error('student_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select name="department_id"
                                                            id="department_id"
                                                            class="form-select @error('department_id') is-invalid @enderror"
                                                            required>
                                                        <option value="" disabled {{ old('department_id') ? '' : 'selected' }}>Select Department</option>
                                                        @foreach($departments as $dept)
                                                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                                {{ $dept->department_id }} - {{ $dept->college }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="department_id">Department <span class="text-danger">*</span></label>
                                                    @error('department_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 4. Email Address --}}
                                        <div class="form-floating mb-3">
                                            <input type="email"
                                                   name="email"
                                                   id="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   placeholder="name@example.com"
                                                   value="{{ old('email') }}"
                                                   required>
                                            <label for="email">Email Address <span class="text-danger">*</span></label>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 5. Password and 6. Confirm Password Row --}}
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input type="password"
                                                           name="password"
                                                           id="password"
                                                           class="form-control @error('password') is-invalid @enderror"
                                                           placeholder="Password"
                                                           required>
                                                    <label for="password">Password (min. 6 characters) <span class="text-danger">*</span></label>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="password"
                                                           name="password_confirmation"
                                                           id="password_confirmation"
                                                           class="form-control"
                                                           placeholder="Confirm Password"
                                                           required>
                                                    <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Register Button --}}
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-user-plus me-1"></i> Register
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">
                                        <a href="{{ route('login') }}">Have an account? Go to login</a>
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
