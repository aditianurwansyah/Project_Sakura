@extends('layouts.app')

@section('content')
<style>
    /* 1. Background Halaman */
    body {
        background: linear-gradient(135deg, #fff0f3 0%, #ffdee5 100%);
        min-height: 100vh;
        overflow-x: hidden;
        font-family: 'Nunito', sans-serif;
    }

    /* 2. Kelopak Bunga Sakura Berguguran */
    .sakura-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .petal {
        width: 30px;
        height: 50px;
        background: #ffb7c5;
        display: inline-block;
        position: absolute;
        top: -50px;
        border-radius: 150% 0 150% 0;
        animation: fall 10s infinite linear;
        opacity: 0.8;
    }

    /* Variasi posisi dan delay animasi kelopak */
    .petal:nth-child(1) { left: 10%; animation-delay: 0s; width: 12px; }
    .petal:nth-child(2) { left: 25%; animation-delay: 3s; background: #ffc2d1; }
    .petal:nth-child(3) { left: 45%; animation-delay: 5s; width: 18px; }
    .petal:nth-child(4) { left: 60%; animation-delay: 1s; background: #ffe5ec; }
    .petal:nth-child(5) { left: 80%; animation-delay: 3s; }
    .petal:nth-child(6) { left: 15%; animation-delay: 7s; width: 10px; }
    .petal:nth-child(7) { left: 90%; animation-delay: 4s; }
    .petal:nth-child(8) { left: 35%; animation-delay: 6s; background: #ff8fab; }

    @keyframes fall {
        0% { top: -50px; transform: translateX(0) rotate(0deg); }
        100% { top: 100vh; transform: translateX(100px) rotate(360deg); }
    }

    /* 3. Styling Card Login */
    .card {
        border: none !important;
        border-radius: 30px !important;
        box-shadow: 0 10px 30px rgba(255, 143, 171, 0.2) !important;
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(10px); /* Efek kaca transparan */
        z-index: 10;
        margin-top: 50px;
    }

    .card-header {
        background: #ed0202 !important;
        color: white !important;
        text-align: center;
        font-weight: bold;
        font-size: 1.3rem;
        border-radius: 20px 20px 0 0 !important;
        border-bottom: none !important;
        padding: 15px !important;
    }

    .btn-primary {
        background-color: #ed0202 !important;
        border: none !important;
        padding: 10px 25px !important;
        border-radius: 10px !important;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #ed0202 !important;
        transform: translateY(-2px);
    }

    .btn-link {
        color: #fb6f92 !important;
        text-decoration: none;
    }

    .form-control:focus {
        border-color: #ffb7c5 !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 183, 197, 0.25) !important;
    }
</style>

<div class="sakura-container">
    <div class="petal"></div><div class="petal"></div>
    <div class="petal"></div><div class="petal"></div>
    <div class="petal"></div><div class="petal"></div>
    <div class="petal"></div><div class="petal"></div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('ログイン') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection