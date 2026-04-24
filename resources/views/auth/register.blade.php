<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Manajemen Sertifikasi</title>
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/assets/compiled/css/auth.css') }}">
</head>

<body>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right"
                    style="background: url('{{ asset('image/lsp-hero.jpeg') }}'); background-size: cover; background-position: center;">
                    <div class="auth-logo">
                        <a href="{{ route('page.home') }}"><img src="{{ asset('image/logoplustext.png') }}"
                                alt="Logo"
                                style="width: 8rem; height: auto; left: 50px; top: 50px; position: absolute;"></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <!-- <div class="auth-logo">
                        <a href="{{ route('page.home') }}"><img src="{{ asset('image/logoplustext.png') }}"
                                alt="Logo"></a>
                    </div> -->
                    <h1 class="auth-title">Sign Up</h1>
                    <p class="auth-subtitle mb-5">Input your data to register to our website.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="text"
                                class="form-control form-control-xl @error('name') is-invalid @enderror"
                                placeholder="Name" name="name" value="{{ old('name') }}" required autofocus
                                autocomplete="name">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email"
                                class="form-control form-control-xl @error('email') is-invalid @enderror"
                                placeholder="Email" name="email" value="{{ old('email') }}" required
                                autocomplete="username">
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password"
                                class="form-control form-control-xl @error('password') is-invalid @enderror"
                                placeholder="Password" name="password" required autocomplete="new-password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" class="form-control form-control-xl" placeholder="Confirm Password"
                                name="password_confirmation" required autocomplete="new-password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>

                        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Sign Up</button>
                    </form>
                    <div class="text-center mt-5 text-base fs-8">
                        <p class="text-gray-600">Already have an account? <a href="{{ route('login') }}"
                                class="font-bold">Log
                                in</a>.</p>

                        {{-- <div class="mt-4 gap-2 d-flex flex-column">
                            <a href="/auth/google" class="btn btn-outline-danger btn-block btn-lg shadow-sm">
                                <i class="bi bi-google"></i> Register with Google
                            </a>
                            <a href="/auth/github" class="btn btn-outline-dark btn-block btn-lg shadow-sm">
                                <i class="bi bi-github"></i> Register with GitHub
                            </a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
