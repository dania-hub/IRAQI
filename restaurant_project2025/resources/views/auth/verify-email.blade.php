@extends('layouts.app')

@push('title')
    <title>تأكيد البريد الإلكتروني | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .verify-wrap {
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 16px;
        background: linear-gradient(rgba(15, 18, 24, 0.84), rgba(15, 18, 24, 0.94)), url('{{ asset("images/login_background.png") }}') center/cover fixed;
    }

    .verify-card {
        width: 100%;
        max-width: 620px;
        background: rgba(15, 18, 24, 0.74);
        border: 1px solid rgba(197, 160, 89, 0.24);
        border-radius: 24px;
        backdrop-filter: blur(14px);
        box-shadow: 0 18px 45px rgba(0,0,0,0.32);
        padding: 30px;
        color: #fff;
    }

    .verify-title {
        color: var(--primary-gold);
        font-weight: 900;
        margin-bottom: 12px;
    }

    .verify-note {
        color: rgba(255,255,255,0.82);
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .verify-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .verify-actions form {
        margin: 0;
    }
</style>
@endpush

@section('content')
<div class="verify-wrap">
    <div class="verify-card">
        <h1 class="verify-title">تأكيد البريد الإلكتروني</h1>
        <p class="verify-note">
            تم إرسال رابط التحقق إلى بريدك الإلكتروني. افتح الرسالة واضغط على رابط التفعيل لإتمام التحقق من الحساب.
            إذا لم تصلك الرسالة يمكنك إعادة الإرسال من الزر أدناه.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success">تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.</div>
        @endif

        <div class="verify-actions">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-luxury px-4 py-2">
                    <i class="fas fa-paper-plane me-2"></i>إعادة إرسال رابط التحقق
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light px-4 py-2">
                    <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
