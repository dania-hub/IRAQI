@extends('layouts.app')

@push('title')
    <title>الإعدادات | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .settings-hero {
        background: linear-gradient(rgba(15, 18, 24, 0.84), rgba(15, 18, 24, 0.94)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 72px 0 36px;
        border-bottom: 3px solid var(--primary-gold);
        margin-bottom: 36px;
        color: #fff;
    }

    .settings-shell {
        padding-bottom: 56px;
    }

    .settings-tabs {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .settings-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 999px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.10);
        color: #fff;
        text-decoration: none;
        font-weight: 700;
    }

    .settings-tab:hover {
        color: var(--primary-gold);
        border-color: rgba(197, 160, 89, 0.45);
    }

    .settings-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,248,248,0.96));
        border: 1px solid rgba(197, 160, 89, 0.14);
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(15, 18, 24, 0.10);
        overflow: hidden;
        margin-bottom: 24px;
        scroll-margin-top: 120px;
    }

    .settings-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(15, 18, 24, 0.08);
    }

    .settings-card-body {
        padding: 24px;
    }

    .settings-title {
        margin: 0;
        color: var(--dark-bg);
        font-weight: 900;
        font-size: 1.18rem;
    }

    .settings-subtitle {
        margin: 8px 0 0;
        color: #777;
    }

    .settings-input {
        background: #fff;
        border: 1px solid rgba(15, 18, 24, 0.10);
        border-radius: 14px;
        padding: 14px 16px;
        min-height: 52px;
    }

    .settings-input:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.12);
    }

    .settings-label {
        color: var(--dark-bg);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .settings-side-card {
        background: rgba(15, 18, 24, 0.96);
        border: 1px solid rgba(197, 160, 89, 0.16);
        border-radius: 24px;
        color: #fff;
        padding: 24px;
        position: sticky;
        top: 110px;
    }

    .settings-side-item {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px dashed rgba(255,255,255,0.10);
    }

    .settings-side-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .danger-box {
        border: 1px solid rgba(220, 53, 69, 0.18);
        background: rgba(220, 53, 69, 0.04);
        border-radius: 18px;
        padding: 18px;
    }

    @media (max-width: 991px) {
        .settings-side-card {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .settings-hero {
            padding: 56px 0 28px;
        }

        .settings-card-header,
        .settings-card-body,
        .settings-side-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="settings-hero">
    <div class="container">
        <h1 style="font-weight: 900; color: var(--primary-gold); margin-bottom: 10px;">الإعدادات</h1>
        <p style="margin: 0; color: rgba(255,255,255,0.78); max-width: 780px;">هنا تجد كل إعدادات الحساب المهمة: تعديل المعلومات الشخصية، تغيير كلمة المرور، إدارة البريد الإلكتروني، وحذف الحساب عند الحاجة.</p>

        <div class="settings-tabs">
            <a href="#account-info" class="settings-tab"><i class="fas fa-user-edit"></i><span>المعلومات الشخصية</span></a>
            <a href="#security" class="settings-tab"><i class="fas fa-lock"></i><span>الأمان وكلمة المرور</span></a>
            <a href="#danger-zone" class="settings-tab"><i class="fas fa-exclamation-triangle"></i><span>المنطقة الحساسة</span></a>
        </div>
    </div>
</div>

<div class="container settings-shell">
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
        <div class="col-lg-8">
            <div class="settings-card" id="account-info">
                <div class="settings-card-header">
                    <h2 class="settings-title">المعلومات الشخصية</h2>
                    <p class="settings-subtitle">تحديث الاسم والبريد الإلكتروني الأساسيين للحساب.</p>
                </div>
                <div class="settings-card-body">
                    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="name" class="form-label settings-label">الاسم الكامل</label>
                            <input id="name" name="name" type="text" class="form-control settings-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label settings-label">البريد الإلكتروني</label>
                            <input id="email" name="email" type="email" class="form-control settings-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username" dir="ltr">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span>البريد الإلكتروني غير مؤكد حتى الآن.</span>
                                <button form="send-verification" class="btn btn-sm btn-outline-dark" type="submit">إعادة إرسال رابط التحقق</button>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-luxury px-4 py-2">حفظ المعلومات</button>
                    </form>
                </div>
            </div>

            <div class="settings-card" id="security">
                <div class="settings-card-header">
                    <h2 class="settings-title">الأمان وكلمة المرور</h2>
                    <p class="settings-subtitle">تغيير كلمة المرور الحالية إلى كلمة أقوى وأكثر أماناً.</p>
                </div>
                <div class="settings-card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="update_password_current_password" class="form-label settings-label">كلمة المرور الحالية</label>
                            <input id="update_password_current_password" name="current_password" type="password" class="form-control settings-input @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
                            @if($errors->updatePassword->has('current_password'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="update_password_password" class="form-label settings-label">كلمة المرور الجديدة</label>
                            <input id="update_password_password" name="password" type="password" class="form-control settings-input @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
                            @if($errors->updatePassword->has('password'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="update_password_password_confirmation" class="form-label settings-label">تأكيد كلمة المرور الجديدة</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control settings-input @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
                            @if($errors->updatePassword->has('password_confirmation'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-luxury px-4 py-2">تحديث كلمة المرور</button>
                    </form>
                </div>
            </div>

            <div class="settings-card" id="danger-zone">
                <div class="settings-card-header">
                    <h2 class="settings-title text-danger">حذف الحساب</h2>
                    <p class="settings-subtitle">هذا الإجراء نهائي ويؤدي إلى حذف الحساب وجميع بياناته المرتبطة.</p>
                </div>
                <div class="settings-card-body">
                    <div class="danger-box mb-4">
                        إذا كنت متأكداً تماماً من رغبتك في حذف الحساب، أدخل كلمة المرور الحالية ثم نفّذ العملية. لا يمكن التراجع بعد ذلك.
                    </div>

                    <form method="POST" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('DELETE')

                        <div class="mb-4">
                            <label for="delete_password" class="form-label settings-label">كلمة المرور الحالية</label>
                            <input id="delete_password" name="password" type="password" class="form-control settings-input @if($errors->userDeletion->has('password')) is-invalid @endif" autocomplete="current-password">
                            @if($errors->userDeletion->has('password'))
                                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-danger px-4 py-2" onclick="return confirm('هل أنت متأكد من حذف الحساب نهائياً؟');">حذف الحساب نهائياً</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="settings-side-card">
                <h3 style="margin: 0 0 14px; color: var(--primary-gold); font-weight: 900;">ملخص الحساب</h3>
                <div class="settings-side-item">
                    <span>الاسم</span>
                    <strong>{{ $user->name }}</strong>
                </div>
                <div class="settings-side-item">
                    <span>البريد</span>
                    <strong>{{ $user->email }}</strong>
                </div>
                <div class="settings-side-item">
                    <span>التحقق</span>
                    <strong>{{ $user->email_verified_at ? 'مؤكد' : 'غير مؤكد' }}</strong>
                </div>
                <div class="settings-side-item">
                    <span>الطلبات</span>
                    <a href="{{ route('myorders.index') }}" style="color: var(--primary-gold); text-decoration: none; font-weight: 800;">عرض الطلبات</a>
                </div>
                <div class="settings-side-item">
                    <span>الملف الشخصي</span>
                    <a href="{{ route('profile.edit') }}" style="color: var(--primary-gold); text-decoration: none; font-weight: 800;">فتح الملف الشخصي</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection