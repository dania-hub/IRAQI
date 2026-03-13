@extends('layouts.admin')

@push('styles')
<style>
    .meal-card-table {
        background: var(--card-bg);
        border: 1px solid rgb(197, 159, 89);
        border-radius: 20px;
        padding: 0;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .add-meal-section {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid rgb(197, 159, 89);
    }
    .form-control-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff !important;
        border-radius: 12px;
        padding: 12px 18px;
    }
    .form-control-custom:focus {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--primary-gold);
        box-shadow: none;
    }
    .table-custom {
        color: #e2e8f0;
        margin-bottom: 0;
    }
    .table-custom thead th {
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-gray);
        font-weight: 700;
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        text-align: right;
    }
    .table-custom tbody td {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.02);
        vertical-align: middle;
        text-align: right;
    }
    .meal-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid rgba(197, 160, 89, 0.2);
    }
    .btn-action {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(255, 255, 255, 0.03);
        margin: 0 2px;
    }
    .btn-edit { color: #3b82f6; }
    .btn-edit:hover { background: #3b82f6; color: #fff; }
    .btn-delete { color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: #fff; }
    
    .btn-gold {
        background: var(--primary-gold);
        color: #000;
        border: none;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px 25px;
        transition: 0.3s;
    }
    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        color: #000;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-2">🍽️ إدارة قائمة الطعام</h2>
            <p class="text-muted mb-0">أضف، عدل، أو احذف الوجبات من قائمتك الموسيقية</p>
        </div>
        <div class="stat-mini-card p-3 rounded-4 border border-secondary bg-dark">
            <span >إجمالي الوجبات</span>
            <h4 class="fw-bold text-white mb-0">{{ count($meals) }}</h4>
        </div>
    </div>

    <!-- نموذج إضافة وجبة جديدة -->
    <div class="add-meal-section shadow-lg">
        <h5 class="text-white mb-4 fw-bold">➕ إضافة وجبة جديدة</h5>
        <form action="{{ route('meals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-lg-3">
                    <input type="text" name="name" class="form-control form-control-custom" placeholder="اسم الوجبة" required>
                </div>
                <div class="col-lg-4">
                    <input type="text" name="description" class="form-control form-control-custom" placeholder="وصف سريع للوجبة" required>
                </div>
                <div class="col-lg-2">
                    <input type="number" name="price" class="form-control form-control-custom" placeholder="السعر (د.ع)" required>
                </div>
                <div class="col-lg-3">
                    <input type="file" name="image" class="form-control form-control-custom" required title="اختر صورة الوجبة">
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-gold">أضف للقمائمة</button>
                </div>
            </div>
        </form>
    </div>

    <div class="meal-card-table shadow-lg">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 100px;">الصورة</th>
                        <th>اسم الوجبة</th>
                        <th>الوصف</th>
                        <th>السعر</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($meals as $meal)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/meals/'.$meal->image) }}" class="meal-img shadow" alt="{{ $meal->name }}">
                            </td>
                            <td>
                                <div class="fw-bold  fs-5">{{ $meal->name }}</div>
                            </td>
                            <td class="text-muted small" style="max-width: 300px;">
                                {{ $meal->description }}
                            </td>
                            <td>
                                <span class="badge bg-dark border border-warning text-warning px-3 py-2 fs-6">
                                    {{ number_format($meal->price, 0) }} د.ع
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('meals.edit', $meal->id) }}" class="btn-action btn-edit" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('meals.destroy', $meal->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">لا توجد وجبات في القائمة حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
