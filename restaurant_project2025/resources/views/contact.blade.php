@extends('layouts.app')

@push('title')
    <title>تواصل معنا | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .contact-header {
        background: linear-gradient(rgba(15, 18, 24, 0.8), rgba(15, 18, 24, 0.9)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 80px 0 40px;
        color: #fff;
        text-align: center;
        border-bottom: 3px solid var(--primary-gold);
    }
    .contact-header h1 {
        font-weight: 800;
        color: var(--primary-gold);
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    .contact-section {
        padding: 60px 15px;
    }

    .contact-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        padding: 3rem 2.5rem;
        max-width: 600px;
        width: 100%;
        margin: auto;
        border: 1px solid #f0f0f0;
        position: relative;
    }

    .contact-box::before {
        content: '';
        position: absolute;
        top: 0; left: 5%; right: 5%;
        height: 4px;
        background: var(--primary-gold);
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark-bg);
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background: #fafafa;
    }
    
    .form-control:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 0.2rem rgba(197, 160, 89, 0.15);
        background: #fff;
    }

    .alert-success {
        background: #f8fff9;
        color: #10b981;
        border: 1px solid #10b981;
        border-radius: 10px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="contact-header">
    <div class="container">
        <h1>تواصل معنا</h1>
        <p class="lead opacity-75 mt-3">نحن دائما هنا للاستماع لآرائكم واستفساراتكم</p>
    </div>
</div>

<div class="contact-section container">
    <div class="contact-box">
        <div class="text-center mb-4">
            <i class="fas fa-envelope-open-text mb-3" style="font-size: 3rem; color: var(--primary-gold);"></i>
            <h2 style="font-weight: 700; color: var(--dark-bg);">أرسل رسالتك</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success text-center mt-3"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="mt-4">
            @csrf

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-user text-muted me-1"></i> الاسم الكامل</label>
                <input type="text" name="name" class="form-control" placeholder="اكتب اسمك هنا" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-at text-muted me-1"></i> البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-comment-alt text-muted me-1"></i> رسالتك</label>
                <textarea name="message" rows="5" class="form-control" placeholder="اكتب رسالتك أو استفسارك هنا..." required></textarea>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-luxury w-100 py-3 fs-5">
                    <i class="fas fa-paper-plane me-2"></i> إرسال الرسالة
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
