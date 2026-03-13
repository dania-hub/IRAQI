@php
    use App\Models\Message;
    use App\Models\Reservation;
    use App\Models\Order;
    use App\Models\User;

    $messagesCount     = Message::count();
    $reservationsCount = Reservation::count();
    $ordersCount       = Order::count();
    $usersCount        = User::count();
    $recentOrders      = Order::with('user')->latest()->limit(5)->get();
@endphp

@extends('layouts.admin')

@push('styles')
<style>
    .stat-card {
        background: var(--card-bg);
        border: 1px solid rgba(197, 160, 89, 0.1);
        border-radius: 20px;
        padding: 30px;
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-gold);
    }
    .stat-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(197, 160, 89, 0.1);
        color: var(--primary-gold);
        margin-bottom: 20px;
    }
    /* Fix for giant icons */
    .stat-icon-box i, .stat-icon-box svg {
        width: 24px !important;
        height: 24px !important;
        font-size: 24px !important;
        line-height: normal !important;
    }
    .recent-table {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(197, 160, 89, 0.05);
    }
    .table-dark-custom {
        color: #e2e8f0;
    }
    .table-dark-custom thead th {
        border-bottom: 1px solid rgb(184, 139, 139);
        color: var(--text-gray);
        font-weight: 600;
        padding: 20px;
    }
    .table-dark-custom tbody td {
        padding: 20px;
        border-bottom: 1px solid rgb(210, 195, 195);
        vertical-align: middle;
    }
    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-pending { background: rgba(201, 191, 175, 0.1); color: #f59e0b; }
    .badge-completed { background: rgba(170, 195, 187, 0.1); color: #10b981; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1">لوحة التحكم</h2>
            <p class="text-muted mb-0">أهلاً بك مجدداً في نظام إدارة مطعم مذاق الرافدين</p>
        </div>
        <div class="text-muted">
            <i class="far fa-calendar-alt me-2"></i> {{ date('Y-m-d') }}
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="fas fa-shopping-bag"></i></div>
                <h3 class="fw-bold mb-1">{{ $ordersCount }}</h3>
                <p class="text-muted mb-0">إجمالي الطلبات</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="fas fa-utensils"></i></div>
                <h3 class="fw-bold mb-1">{{ $reservationsCount }}</h3>
                <p class="text-muted mb-0">الحجوزات</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="fas fa-users"></i></div>
                <h3 class="fw-bold mb-1">{{ $usersCount }}</h3>
                <p class="text-muted mb-0">المستخدمين</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="fas fa-envelope"></i></div>
                <h3 class="fw-bold mb-1">{{ $messagesCount }}</h3>
                <p class="text-muted mb-0">الرسائل الجديدة</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
   
</div>
@endsection
