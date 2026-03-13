@extends('layouts.app')

@push('title')
    <title>إنشاء حساب جديد | مطعم المذاق الراقي</title>
@endpush

@push('styles')
<style>
    .register-section {
        background: linear-gradient(rgba(15, 18, 24, 0.85), rgba(15, 18, 24, 0.95)), url('{{ asset("images/login_background.png") }}') center/cover fixed;
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 50px 20px;
    }

    .register-card {
        background: rgba(15, 18, 24, 0.6);
        border: 1px solid rgba(197, 160, 89, 0.2);
        border-radius: 20px;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        max-width: 500px;
        width: 100%;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }

    .register-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
    }

    .register-logo {
        width: 80px;
        margin: 0 auto 20px;
        display: block;
        filter: drop-shadow(0 0 15px rgba(197, 160, 89, 0.4));
        transition: transform 0.3s;
    }

    .register-logo:hover {
        transform: scale(1.05);
    }

    .register-title {
        color: var(--primary-gold);
        text-align: center;
        font-weight: 800;
        margin-bottom: 30px;
        font-size: 1.8rem;
    }

    .custom-input {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        border-radius: 12px;
        padding: 14px 20px;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: var(--primary-gold) !important;
        box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1) !important;
    }

    .custom-input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .form-label {
        color: #eaeaea;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .btn-register {
        background: var(--primary-gold);
        color: var(--dark-bg);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin-top: 15px;
    }

    .btn-register:hover {
        background: #d4b271;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(197, 160, 89, 0.3);
        color: var(--dark-bg);
    }

    .login-link {
        color: var(--primary-gold);
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        margin-right: 5px;
    }

    .login-link:hover {
        color: #d4b271;
        text-shadow: 0 0 10px rgba(197, 160, 89, 0.4);
    }
    
    .invalid-feedback {
        color: #ff6b6b;
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>
@endpush

@section('content')
<div class="register-section">
    <div class="register-card">
        <a href="/">
            <img src="{{ asset('images/22.svg') }}" alt="Logo" class="register-logo" onerror="this.style.display='none'">
        </a>
        <h2 class="register-title">حساب جديد</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="form-label"><i class="fas fa-user ms-2" style="color: var(--primary-gold);"></i>الاسم الكامل</label>
                <input id="name" type="text" name="name" class="form-control custom-input @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus placeholder="أدخل اسمك الكامل">
                @error('name')
                    <div class="invalid-feedback mt-2"><i class="fas fa-exclamation-circle ms-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="form-label"><i class="fas fa-envelope ms-2" style="color: var(--primary-gold);"></i>البريد الإلكتروني</label>
                <input id="email" type="email" name="email" class="form-control custom-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="your@email.com" dir="ltr" style="text-align: right;">
                @error('email')
                    <div class="invalid-feedback mt-2"><i class="fas fa-exclamation-circle ms-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label"><i class="fas fa-lock ms-2" style="color: var(--primary-gold);"></i>كلمة المرور</label>
                <input id="password" type="password" name="password" class="form-control custom-input @error('password') is-invalid @enderror" required placeholder="********" dir="ltr" style="text-align: right;">
                @error('password')
                    <div class="invalid-feedback mt-2"><i class="fas fa-exclamation-circle ms-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label"><i class="fas fa-shield-alt ms-2" style="color: var(--primary-gold);"></i>تأكيد كلمة المرور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control custom-input" required placeholder="********" dir="ltr" style="text-align: right;">
            </div>

            <button type="submit" class="btn btn-register w-100 mb-4">
                <i class="fas fa-user-plus ms-2"></i> إنشاء الحساب
            </button>

            <div class="text-center mt-3">
                <p class="text-light mb-0" style="opacity: 0.8;">لديك حساب بالفعل 
                    <a href="{{ route('login') }}" class="login-link">تسجيل الدخول</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
