@extends('layouts.app')

@push('title')
    <title>الحساب الشخصي | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .profile-hero {
        background: linear-gradient(rgba(15, 18, 24, 0.84), rgba(15, 18, 24, 0.94)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 72px 0 36px;
        border-bottom: 3px solid var(--primary-gold);
        margin-bottom: 36px;
        color: #fff;
    }

    .profile-shell {
        padding-bottom: 56px;
    }

    .profile-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,248,248,0.96));
        border: 1px solid rgba(197, 160, 89, 0.14);
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(15, 18, 24, 0.10);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .profile-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(15, 18, 24, 0.08);
    }

    .profile-card-body {
        padding: 24px;
    }

    .profile-title {
        margin: 0;
        color: var(--dark-bg);
        font-weight: 900;
        font-size: 1.18rem;
    }

    .profile-subtitle {
        margin: 8px 0 0;
        color: #777;
    }

    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 16px;
    }

    .profile-meta-item {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.10);
        border-radius: 16px;
        padding: 12px 16px;
        min-width: 170px;
        backdrop-filter: blur(10px);
    }

    .profile-meta-item .label {
        color: rgba(255,255,255,0.70);
        font-size: 0.8rem;
        margin-bottom: 4px;
    }

    .profile-meta-item .value {
        color: #fff;
        font-weight: 800;
    }

    .profile-input {
        background: #fff;
        border: 1px solid rgba(15, 18, 24, 0.10);
        border-radius: 14px;
        padding: 14px 16px;
        min-height: 52px;
    }

    .profile-input:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.12);
    }

    .profile-label {
        color: var(--dark-bg);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .danger-box {
        border: 1px solid rgba(220, 53, 69, 0.18);
        background: rgba(220, 53, 69, 0.04);
        border-radius: 18px;
        padding: 18px;
    }

    @media (max-width: 767px) {
        .profile-hero {
            padding: 56px 0 28px;
        }

        .profile-card-header,
        .profile-card-body {
            padding: 18px;
        }

        .profile-meta-item {
            min-width: calc(50% - 7px);
        }
    }
</style>
@endpush

@section('content')
<div class="profile-hero">
    <div class="container">
        <h1 style="font-weight: 900; color: var(--primary-gold); margin-bottom: 10px;">الحساب الشخصي</h1>
        <p style="margin: 0; color: rgba(255,255,255,0.78); max-width: 720px;">إدارة بياناتك الأساسية، تغيير كلمة المرور، والتحكم بحسابك من صفحة واضحة ومتكاملة.</p>

        <div class="profile-meta">
            <div class="profile-meta-item">
                <div class="label">الاسم</div>
                <div class="value">{{ $user->name }}</div>
            </div>
            <div class="profile-meta-item">
                <div class="label">البريد الإلكتروني</div>
                <div class="value">{{ $user->email }}</div>
            </div>
            <div class="profile-meta-item">
                <div class="label">التحقق من البريد</div>
                <div class="value">{{ $user->email_verified_at ? 'تم التحقق' : 'غير مؤكد' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="container profile-shell">
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success">تم تحديث بيانات الحساب بنجاح.</div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="alert alert-success">تم تحديث كلمة المرور بنجاح.</div>
    @endif
    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success">تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-title">تعديل المعلومات الشخصية</h2>
                    <p class="profile-subtitle">حدّث اسمك وبريدك الإلكتروني الظاهرين في حسابك.</p>
                </div>
                <div class="profile-card-body">
                    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="name" class="form-label profile-label">الاسم الكامل</label>
                            <input id="name" name="name" type="text" class="form-control profile-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label profile-label">البريد الإلكتروني</label>
                            <input id="email" name="email" type="email" class="form-control profile-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username" dir="ltr">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span>بريدك الإلكتروني غير مؤكد حتى الآن.</span>
                                <button form="send-verification" class="btn btn-sm btn-outline-dark" type="submit">إعادة إرسال رابط التحقق</button>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-luxury px-4 py-2">حفظ التعديلات</button>
                    </form>
                </div>
            </div>

        </div>

        <div class="col-lg-5">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-title">روابط سريعة</h2>
                    <p class="profile-subtitle">الوصول السريع إلى الصفحات المرتبطة بحسابك.</p>
                </div>
                <div class="profile-card-body d-grid gap-3">
                    <a href="{{ route('settings.index') }}" class="btn btn-luxury py-3">
                        <i class="fas fa-cog me-2"></i> فتح الإعدادات
                    </a>
                    <a href="{{ route('myorders.index') }}" class="btn btn-luxury py-3">
                        <i class="fas fa-box-open me-2"></i> عرض طلباتي
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-dark py-3">
                        <i class="fas fa-shopping-cart me-2"></i> الذهاب إلى السلة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
