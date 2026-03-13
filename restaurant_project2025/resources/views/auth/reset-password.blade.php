@extends('layouts.app')

@push('title')
    <title>إعادة تعيين كلمة المرور | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .auth-wrap { min-height: calc(100vh - 76px); display:flex; align-items:center; justify-content:center; padding:48px 16px; background: linear-gradient(rgba(15,18,24,0.84), rgba(15,18,24,0.94)), url('{{ asset("images/login_background.png") }}') center/cover fixed; }
    .auth-card { width:100%; max-width:620px; background:rgba(15,18,24,0.74); border-radius:20px; padding:28px; border:1px solid rgba(197,160,89,0.12); color:#fff; }
    .auth-title { color:var(--primary-gold); font-weight:900; margin-bottom:8px; }
    .form-control { border-radius:10px; background:rgba(255,255,255,0.03); color:#fff; border:1px solid rgba(255,255,255,0.06); }
    .btn-luxury { background: linear-gradient(90deg,var(--primary-gold), #f7e1a6); color:#0f1218; font-weight:800; border-radius:10px; }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">إعادة تعيين كلمة المرور</h1>
        <p class="text-muted mb-3">أدخل كلمة المرور الجديدة لتحديث حسابك.</p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" required autofocus>
                @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">كلمة المرور الجديدة</label>
                <input id="password" type="password" name="password" class="form-control" required>
                @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">تأكيد كلمة المرور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                @error('password_confirmation') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid mt-2">
                <button type="submit" class="btn btn-luxury py-2">تحديث كلمة المرور</button>
            </div>

            <div class="mt-3 text-center">
                <a href="{{ route('login') }}" class="text-muted">العودة لتسجيل الدخول</a>
            </div>
        </form>
    </div>
</div>
@endsection
