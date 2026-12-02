@extends('layouts.app')

@section('title', 'Portal Akademik | SIMAK-NG Universitas Udayana')

@push('styles')
<style>
    .login-body {
        background: #111827;
        background-image: radial-gradient(circle at 20% 30%, rgba(220, 38, 38, 0.15) 0%, transparent 40%),
                          radial-gradient(circle at 80% 70%, rgba(10, 37, 64, 0.3) 0%, transparent 50%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .sliding-container {
        background-color: #fff;
        border-radius: 30px;
        box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
        position: relative;
        overflow: hidden;
        width: 920px;
        max-width: 100%;
        min-height: 600px;
    }

    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    .sign-in-container {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .sign-up-container {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
    }

    .sliding-container.right-panel-active .sign-in-container {
        transform: translateX(100%);
    }

    .sliding-container.right-panel-active .sign-up-container {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        animation: show 0.6s;
    }

    @keyframes show {
        0%, 49.99% {
            opacity: 0;
            z-index: 1;
        }
        50%, 100% {
            opacity: 1;
            z-index: 5;
        }
    }

    .overlay-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: transform 0.6s ease-in-out;
        z-index: 100;
    }

    .sliding-container.right-panel-active .overlay-container {
        transform: translateX(-100%);
    }

    .overlay {
        background: linear-gradient(135deg, #b91c1c 0%, #dc2626 50%, #991b1b 100%);
        color: #FFFFFF;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    .sliding-container.right-panel-active .overlay {
        transform: translateX(50%);
    }

    .overlay-panel {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        text-align: center;
        top: 0;
        height: 100%;
        width: 50%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    .overlay-left {
        transform: translateX(-20%);
    }

    .sliding-container.right-panel-active .overlay-left {
        transform: translateX(0);
    }

    .overlay-right {
        right: 0;
        transform: translateX(0);
    }

    .sliding-container.right-panel-active .overlay-right {
        transform: translateX(20%);
    }

    .social-container {
        margin: 10px 0;
    }

    .social-container a {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        margin: 0 4px;
        height: 36px;
        width: 36px;
        color: #475569;
        text-decoration: none;
        transition: background-color 0.2s, color 0.2s;
    }

    .social-container a:hover {
        background-color: #f1f5f9;
        color: #dc2626;
    }

    .form-styled {
        background-color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 20px 38px;
        height: 100%;
        text-align: center;
    }

    .input-field {
        background-color: #f1f5f9;
        border: 1px solid transparent;
        padding: 10px 14px;
        margin: 5px 0;
        width: 100%;
        border-radius: 10px;
        font-size: 0.87rem;
        outline: none;
        transition: box-shadow 0.2s, border-color 0.2s;
    }

    .input-field:focus {
        box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2);
        border-color: rgba(220, 38, 38, 0.4);
    }

    .input-row {
        display: flex;
        gap: 8px;
        width: 100%;
    }

    .btn-action {
        border-radius: 12px;
        border: none;
        background-color: #dc2626;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: bold;
        padding: 12px 45px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: transform 80ms ease-in, background-color 0.2s;
        cursor: pointer;
        margin-top: 12px;
    }

    .btn-action:hover {
        background-color: #b91c1c;
    }

    .btn-outline {
        background-color: transparent;
        border: 2px solid #FFFFFF;
        border-radius: 12px;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: bold;
        padding: 12px 45px;
        letter-spacing: 1px;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
    }

    .btn-outline:hover {
        background-color: #FFFFFF;
        color: #dc2626;
    }

    .brand-section {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .brand-logo-container {
        width: 34px;
        height: 34px;
        background-color: #fcd34d;
        color: #1e3a8a;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .brand-text {
        text-align: left;
        line-height: 1.1;
    }

    .brand-title {
        font-weight: 800;
        font-size: 0.95rem;
        color: #0f172a;
        margin: 0;
    }

    .brand-subtitle {
        font-size: 0.7rem;
        color: #64748b;
        margin: 0;
    }

    @media (max-width: 768px) {
        .sliding-container {
            min-height: 650px;
        }
        .form-container {
            width: 100% !important;
        }
        .sign-in-container {
            z-index: 5;
            opacity: 1;
        }
        .sliding-container.right-panel-active .sign-in-container {
            transform: translateX(-100%);
            opacity: 0;
            z-index: 1;
        }
        .sign-up-container {
            transform: translateX(100%);
        }
        .sliding-container.right-panel-active .sign-up-container {
            transform: translateX(0);
        }
        .overlay-container {
            display: none !important;
        }
        .toggle-mobile-btn {
            display: inline-block !important;
            margin-top: 12px;
            color: #dc2626;
            font-size: 0.85rem;
            text-decoration: underline;
            cursor: pointer;
        }
    }

    .toggle-mobile-btn {
        display: none;
    }
</style>
@endpush

@section('content')
@php
    $isRegisterError = old('form_type') === 'register';
@endphp

<div class="login-body">
    <div class="sliding-container shadow-lg {{ $isRegisterError ? 'right-panel-active' : '' }}" id="slidingContainer">

        {{-- ================= PANEL SIGN UP (DAFTAR MAHASISWA) ================= --}}
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register.post') }}" class="form-styled">
                @csrf
                <input type="hidden" name="form_type" value="register">

                <div class="brand-section">
                    <div class="brand-logo-container">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="brand-text">
                        <p class="brand-title">SIMAK-NG</p>
                        <p class="brand-subtitle">Universitas Udayana</p>
                    </div>
                </div>

                <h3 class="fw-bold text-dark m-0">Create Account</h3>
                <span class="text-muted small mb-2">Daftar akun Mahasiswa baru</span>

                @if($isRegisterError && $errors->any())
                    <div class="alert alert-danger py-1.5 px-3 my-1 w-100 rounded-3 text-start small border-0" style="background-color: #fef2f2; color: #991b1b;">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <div class="input-row">
                    <input type="text" name="nim" class="input-field" placeholder="NIM (maks. 15)" maxlength="15" required value="{{ old('nim') }}" />
                    <input type="number" name="angkatan" class="input-field" placeholder="Angkatan" min="2000" max="2099" required value="{{ old('angkatan', date('Y')) }}" style="max-width: 125px;" />
                </div>
                <input type="text" name="name" class="input-field" placeholder="Nama Lengkap" maxlength="100" required value="{{ old('name') }}" />
                <input type="text" name="prodi" class="input-field" placeholder="Program Studi (misal: Teknik Elektro)" maxlength="100" required value="{{ old('prodi', 'Teknik Elektro') }}" />
                <input type="email" name="email" class="input-field" placeholder="Enter E-mail" required value="{{ $isRegisterError ? old('email') : '' }}" />
                <input type="password" name="password" class="input-field" placeholder="Enter Password (min. 6 karakter)" minlength="6" required />

                <button type="submit" class="btn-action">SIGN UP</button>
                <span class="toggle-mobile-btn" onclick="togglePanel(false)">Sudah punya akun? Masuk</span>
            </form>
        </div>

        {{-- ================= PANEL SIGN IN (MASUK SIMAK-NG) ================= --}}
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login.post') }}" class="form-styled">
                @csrf
                <input type="hidden" name="form_type" value="login">

                <div class="brand-section">
                    <div class="brand-logo-container">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="brand-text">
                        <p class="brand-title">SIMAK-NG</p>
                        <p class="brand-subtitle">Universitas Udayana</p>
                    </div>
                </div>

                <h2 class="fw-bold text-dark m-0">Sign In</h2>

                <div class="social-container">
                    <a href="#"><i class="bi bi-google"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-github"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>

                <span class="text-muted small mb-1">Sign in with Email &amp; Password</span>

                @if(session('error') || (!$isRegisterError && $errors->any()))
                    <div class="alert alert-danger py-1.5 px-3 my-2 w-100 rounded-3 text-start small border-0" style="background-color: #fef2f2; color: #991b1b;">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                        {{ session('error') ?? $errors->first() }}
                    </div>
                @endif

                <input type="email" name="email" class="input-field" placeholder="Enter E-mail" value="{{ !$isRegisterError ? old('email') : '' }}" required autofocus />
                <input type="password" name="password" class="input-field" placeholder="Enter Password" required />

                <a href="#" class="text-muted small mt-2 text-decoration-none">Forget Password?</a>

                <button type="submit" class="btn-action">SIGN IN</button>
                <span class="toggle-mobile-btn" onclick="togglePanel(true)">Belum punya akun? Daftar</span>
            </form>
        </div>

        {{-- ================= OVERLAY SLIDING EFFECT (PANEL MERAH) ================= --}}
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <img src="{{ asset('images/logo-unud.png') }}" 
                        alt="Logo UNUD" 
                        style="width: 105px; height: 105px; object-fit: contain; background-color: #ffffff; padding: 6px;" 
                        class="mb-3 rounded-circle shadow-sm">
                    <h1 class="fw-bold m-0">Welcome To</h1>
                    <h3 class="fw-bold text-warning mb-2" style="letter-spacing: 1px;">SIMAK-NG</h3>
                    <p class="small text-white-50 px-3">Sudah memiliki akun akses? Silakan masuk untuk mengelola KRS dan jadwal perkuliahan Anda.</p>
                    <button type="button" class="btn-outline" id="signIn">SIGN IN</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <img src="{{ asset('images/logo-unud.png') }}" 
                        alt="Logo UNUD" 
                        style="width: 105px; height: 105px; object-fit: contain; background-color: #ffffff; padding: 6px;" 
                        class="mb-3 rounded-circle shadow-sm">
                    <h1 class="fw-bold m-0">Belum Punya Akun?</h1>
                    <p class="small text-white-50 px-3 mb-4">Mulai rancang rencana perkuliahanmu! Daftarkan akun barumu untuk mengakses pengambilan kelas online.</p>
                    <button type="button" class="btn-outline" id="signUp">SIGN UP</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const container = document.getElementById('slidingContainer');

    if (signUpButton && signInButton) {
        signUpButton.addEventListener('click', () => {
            container.classList.add("right-panel-active");
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove("right-panel-active");
        });
    }

    function togglePanel(isActive) {
        container.classList.toggle("right-panel-active", isActive);
    }
</script>
@endpush