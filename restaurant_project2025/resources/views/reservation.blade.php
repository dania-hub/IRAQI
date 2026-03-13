@extends('layouts.app')

@push('title')
    <title>احجز طاولة | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .reservation-header {
        background: linear-gradient(rgba(15, 18, 24, 0.8), rgba(15, 18, 24, 0.9)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 80px 0 40px;
        color: #fff;
        text-align: center;
        border-bottom: 3px solid var(--primary-gold);
    }
    .reservation-header h1 {
        font-weight: 800;
        color: var(--primary-gold);
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    .form-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        padding: 3rem;
        max-width: 700px;
        margin: -40px auto 40px;
        position: relative;
        z-index: 10;
        border: 1px solid #f0f0f0;
    }

    .form-box::before {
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
<div class="reservation-header">
    <div class="container">
        <h1>احجز طاولتك</h1>
        <p class="lead opacity-75 mt-3">استمتع بتجربة طعام استثنائية وأجواء راقية</p>
    </div>
</div>

<div class="container pb-5">
    <div class="form-box">
        <div class="text-center mb-4">
            <i class="fas fa-calendar-alt mb-3" style="font-size: 3rem; color: var(--primary-gold);"></i>
            <h3 style="font-weight: 700; color: var(--dark-bg);">تفاصيل الحجز</h3>
        </div>

        @if (session('success'))
            <div class="alert alert-success text-center mb-4"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
        @elseif (session('error'))
            <div class="alert alert-danger text-center mb-4"><i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}</div>
        @endif

        <form action="{{ route('reservation.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-user text-muted me-1"></i> الاسم</label>
                    <input type="text" name="name" class="form-control" required placeholder="الاسم الكامل">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-phone text-muted me-1"></i> رقم الهاتف</label>
                    <input type="text" name="phone" class="form-control" required placeholder="09X XXX XXXX">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label"><i class="fas fa-envelope text-muted me-1"></i> البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required placeholder="example@gmail.com">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-calendar-day text-muted me-1"></i> تاريخ الحجز</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-clock text-muted me-1"></i> الوقت</label>
                    <input type="time" name="time" class="form-control" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label"><i class="fas fa-users text-muted me-1"></i> عدد الضيوف (اختياري)</label>
                    <input type="number" name="guests" class="form-control" placeholder="1" min="1" max="20">
                </div>

                <div class="col-md-12 mb-4">
                    <label class="form-label"><i class="fas fa-comment-alt text-muted me-1"></i> ملاحظات إضافية (اختياري)</label>
                    <textarea name="note" class="form-control" rows="3" placeholder="أي طلبات خاصة أو مناسبة تحتفل بها"></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-luxury w-100 py-3 fs-5 mt-2">
                <i class="fas fa-check-circle me-2"></i> تأكيد الحجز
            </button>
        </form>
    </div>
</div>
@endsection
