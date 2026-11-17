<!DOCTYPE html>
<html lang="en">
    @include('partials.header')
    <body>
        <div id="layoutError">
            <div id="layoutError_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="text-center mt-4">
                                    <img class="mb-4 img-error" src="{{ asset('dist/assets/img/error-404-monochrome.svg') }}" style="max-width: 250px;" />
                                    <p class="lead">This requested URL was not found on this server.</p>
                                    <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->check() ? route('dashboard') : route('login')) }}">
                                        <i class="fas fa-arrow-left me-1"></i>
                                        Return to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            @include('partials.footer')
        </div>
        @include('partials.scripts')
    </body>
</html>
