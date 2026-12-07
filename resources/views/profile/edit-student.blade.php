<!DOCTYPE html>
<html lang="en">

@include('partials.header')
<title>Edit Profile - Laboratory Examination System</title>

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
                                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                                    </h4>
                                    <a href="{{ route('profile') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Profile
                                    </a>
                                </div>

                                <div class="card-body p-4">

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

                                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
                                        @csrf
                                        @method('PUT')

                                        {{-- Profile Picture --}}
                                        <h5 class="border-bottom pb-2 mb-3 text-secondary">
                                            <i class="fas fa-camera me-1"></i> Profile Picture <span class="small text-muted fw-normal">(Optional)</span>
                                        </h5>
                                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                                            @if($user->profile_picture_url)
                                                <img src="{{ $user->profile_picture_url }}"
                                                     alt="{{ $user->name }}"
                                                     class="rounded-circle img-thumbnail"
                                                     style="width: 72px; height: 72px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                     style="width: 72px; height: 72px; font-size: 1.75rem;">
                                                    <i class="fas fa-user-graduate"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <input type="file"
                                                       name="profile_picture"
                                                       id="profile_picture"
                                                       accept="image/jpeg,image/png,image/webp"
                                                       class="form-control @error('profile_picture') is-invalid @enderror">
                                                @error('profile_picture')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Accepted formats: JPG, PNG, WebP. Maximum size: 2MB.</div>

                                                @if($user->profile_picture_url)
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="remove_profile_picture" id="remove_profile_picture" value="1">
                                                        <label class="form-check-label small text-danger" for="remove_profile_picture">
                                                            Remove current profile picture
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <h5 class="border-bottom pb-2 mb-3 text-secondary">
                                            <i class="fas fa-id-card me-1"></i> Personal & Academic Information
                                        </h5>

                                        @if($student)
                                            <div class="row mb-3">
                                                <div class="col-md-4 mb-3 mb-md-0">
                                                    <label for="first_name" class="form-label fw-semibold">
                                                        First Name <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                           name="first_name"
                                                           id="first_name"
                                                           class="form-control @error('first_name') is-invalid @enderror"
                                                           value="{{ old('first_name', $student->name) }}"
                                                           required>
                                                    @error('first_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4 mb-3 mb-md-0">
                                                    <label for="middlename" class="form-label fw-semibold">
                                                        Middle Name <span class="text-muted small fw-normal">(Optional)</span>
                                                    </label>
                                                    <input type="text"
                                                           name="middlename"
                                                           id="middlename"
                                                           class="form-control @error('middlename') is-invalid @enderror"
                                                           value="{{ old('middlename', $student->middlename) }}">
                                                    @error('middlename')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4">
                                                    <label for="lastname" class="form-label fw-semibold">
                                                        Last Name <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                           name="lastname"
                                                           id="lastname"
                                                           class="form-control @error('lastname') is-invalid @enderror"
                                                           value="{{ old('lastname', $student->lastname) }}"
                                                           required>
                                                    @error('lastname')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6 mb-3 mb-md-0">
                                                    <label for="student_id" class="form-label fw-semibold">
                                                        Student ID <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                                        <input type="text"
                                                               name="student_id"
                                                               id="student_id"
                                                               class="form-control @error('student_id') is-invalid @enderror"
                                                               value="{{ old('student_id', $student->student_id) }}"
                                                               required>
                                                        @error('student_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="department_id" class="form-label fw-semibold">
                                                        Department <span class="text-danger">*</span>
                                                    </label>
                                                    <select name="department_id"
                                                            id="department_id"
                                                            class="form-select @error('department_id') is-invalid @enderror"
                                                            required>
                                                        @foreach($departments as $dept)
                                                            <option value="{{ $dept->id }}" {{ old('department_id', $student->department_id) == $dept->id ? 'selected' : '' }}>
                                                                {{ $dept->department_id }} - {{ $dept->college }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('department_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @else
                                            <div class="mb-3">
                                                <label for="name" class="form-label fw-semibold">
                                                    Full Name <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    <input type="text"
                                                           name="name"
                                                           id="name"
                                                           class="form-control @error('name') is-invalid @enderror"
                                                           value="{{ old('name', $user->name) }}"
                                                           required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label for="email" class="form-label fw-semibold">
                                                Email Address <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email"
                                                       name="email"
                                                       id="email"
                                                       class="form-control @error('email') is-invalid @enderror"
                                                       value="{{ old('email', $user->email) }}"
                                                       required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Read-only Account Status & Role --}}
                                        <div class="row mb-4 bg-light p-3 rounded mx-0">
                                            <div class="col-6">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Role <span class="fw-normal">(Read-only)</span></label>
                                                <div>
                                                    <span class="badge bg-info text-dark fs-6 text-uppercase">
                                                        <i class="fas fa-user-graduate me-1"></i> Student
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Account Status <span class="fw-normal">(Read-only)</span></label>
                                                <div>
                                                    <span class="badge bg-success fs-6">
                                                        <i class="fas fa-check-circle me-1"></i> Active
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <h5 class="border-bottom pb-2 mb-3 text-secondary pt-2">
                                            <i class="fas fa-key me-1"></i> Change Password <span class="small text-muted fw-normal">(Optional)</span>
                                        </h5>

                                        <p class="text-muted small mb-3">
                                            Leave password fields blank if you do not want to change your current password.
                                        </p>

                                        <div class="mb-3">
                                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input type="password"
                                                       name="current_password"
                                                       id="current_password"
                                                       class="form-control @error('current_password') is-invalid @enderror"
                                                       placeholder="Enter your current password">
                                                @error('current_password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <label for="password" class="form-label fw-semibold">New Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                                    <input type="password"
                                                           name="password"
                                                           id="password"
                                                           class="form-control @error('password') is-invalid @enderror"
                                                           placeholder="Min. 6 characters">
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                                    <input type="password"
                                                           name="password_confirmation"
                                                           id="password_confirmation"
                                                           class="form-control"
                                                           placeholder="Repeat new password">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('profile') }}" class="btn btn-secondary">
                                                Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Save Changes
                                            </button>
                                        </div>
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
