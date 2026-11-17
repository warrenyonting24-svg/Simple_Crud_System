@include('partials.header')
<title>Login - Laboratory Examination System</title>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header text-center py-4">
                                    <h3 class="font-weight-light mb-1">Login</h3>
                                    <span class="text-muted small">Laboratory Examination System</span>
                                </div>
                                <div class="card-body p-4">
                                    {{-- Flash Error / Success Notifications --}}
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @elseif(session('danger'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            {{ session('danger') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    {{-- Validation Errors --}}
                                    @if($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <ul class="mb-0 ps-3">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    {{-- Login Form: Only Email, Password, Remember Me, and Login Button --}}
                                    <form action="{{ route('process_login') }}" method="POST">
                                        @csrf

                                        {{-- 1. Email Field --}}
                                        <div class="form-floating mb-3">
                                            <input type="email"
                                                   name="email"
                                                   id="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   placeholder="name@example.com"
                                                   value="{{ old('email') }}"
                                                   required
                                                   autofocus>
                                            <label for="email">Email Address</label>
                                        </div>

                                        {{-- 2. Password Field --}}
                                        <div class="form-floating mb-3">
                                            <input type="password"
                                                   name="password"
                                                   id="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="Password"
                                                   required>
                                            <label for="password">Password</label>
                                        </div>

                                        {{-- Login Button --}}
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-sign-in-alt me-1"></i> Login
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">
                                        <a href="{{ route('register') }}">Need an account? Sign up!</a>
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
