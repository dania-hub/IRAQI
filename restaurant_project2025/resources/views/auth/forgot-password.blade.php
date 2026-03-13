@extends('layouts.app')

@push('title')
    <title>استعادة كلمة المرور | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .auth-wrap {
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 16px;
        background: linear-gradient(rgba(15,18,24,0.84), rgba(15,18,24,0.94)), url('{{ asset("images/login_background.png") }}') center/cover fixed;
    }

    .auth-card {
        width: 100%;
        max-width: 620px;
        background: rgba(15,18,24,0.74);
        border: 1px solid rgba(197,160,89,0.16);
        border-radius: 20px;
        backdrop-filter: blur(12px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.32);
        padding: 28px;
        color: #fff;
    }

    .auth-title {
        color: var(--primary-gold);
        font-weight: 900;
        margin-bottom: 8px;
    }

    .auth-note {
        color: rgba(255,255,255,0.85);
        margin-bottom: 20px;
        line-height: 1.8;
    }

    .form-control {
        border-radius: 10px;
        background: rgba(255,255,255,0.04);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .form-control::placeholder { color: rgba(255,255,255,0.5); }

    .btn-luxury { background: linear-gradient(90deg,var(--primary-gold), #f7e1a6); color:#0f1218; font-weight:800; border-radius:10px; }

    .mb-err { color: #ffb4a6; font-size: 0.95rem; }

    @media (max-width:576px){ .auth-card{ padding:18px; border-radius:12px; } }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">استعادة كلمة المرور</h1>
        <p class="auth-note">أدخل بريدك الإلكتروني وسنرسل لك رابطًا لإعادة تعيين كلمة المرور. تابع تعليمات البريد لإكمال العملية.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-white">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                @error('email')
                    <div class="mb-err">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-luxury py-2">إرسال رابط إعادة التعيين</button>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center">
                <a href="{{ route('login') }}" class="text-muted text-decoration-none">🔙 العودة لتسجيل الدخول</a>
                <a href="{{ route('register') }}" class="text-muted text-decoration-none">إنشاء حساب جديد</a>
            </div>
        </form>
    </div>
</div>
@endsection
