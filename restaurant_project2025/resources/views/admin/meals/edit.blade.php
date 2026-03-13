@extends('layouts.admin')

@push('styles')
<style>
    .edit-meal-card {
        background: var(--card-bg);
        border: 1px solid rgba(197, 160, 89, 0.1);
        border-radius: 20px;
        padding: 40px;
        max-width: 800px;
        margin: 20px auto;
        position: relative;
    }
    .form-control-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff !important;
        border-radius: 12px;
        padding: 12px 18px;
        margin-bottom: 20px;
    }
    .form-control-custom:focus {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--primary-gold);
        box-shadow: none;
    }
    .form-label-custom {
        color: var(--primary-gold);
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
    }
    .current-meal-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px;
        border: 3px solid rgba(197, 160, 89, 0.3);
        margin-bottom: 20px;
    }
    .btn-gold {
        background: var(--primary-gold);
        color: #000;
        border: none;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px 30px;
        transition: 0.3s;
        width: 100%;
        font-size: 1.1rem;
    }
    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(197, 160, 89, 0.4);
        color: #000;
    }
    .back-btn {
        color: var(--text-gray);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
        margin-bottom: 30px;
    }
    .back-btn:hover {
        color: var(--primary-gold);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('meals.index') }}" class="back-btn fs-5">
            <i class="fas fa-arrow-right"></i> العودة لقائمة الطعام
        </a>

        <div class="edit-meal-card shadow-lg">
            <h2 class="fw-bold text-white mb-5 text-center">✏️ تعديل بيانات الوجبة</h2>

            <form action="{{ route('meals.update', $meal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        <div>
                            <label class="form-label-custom">🍔 اسم الوجبة</label>
                            <input type="text" name="name" value="{{ old('name', $meal->name) }}"
                                   class="form-control form-control-custom" placeholder="مثلاً: وجبة مذاق القصر" required>
                        </div>

                        <div>
                            <label class="form-label-custom">📋 وصف الوجبة</label>
                            <textarea name="description" rows="3" class="form-control form-control-custom" 
                                      placeholder="وصف مكونات الوجبة..." required>{{ old('description', $meal->description) }}</textarea>
                        </div>

                        <div>
                            <label class="form-label-custom">💰 السعر (د.ع)</label>
                            <input type="number" name="price" value="{{ old('price', $meal->price) }}"
                                   class="form-control form-control-custom" placeholder="السعر بالدينار" required>
                        </div>
                    </div>

                    <div class="col-md-4 text-center">
                        <label class="form-label-custom">📷 الصورة الحالية</label>
                        <img src="{{ asset('storage/meals/'.$meal->image) }}" alt="صورة الوجبة" class="current-meal-img shadow-lg">
                        
                        <div class="mt-3">
                            <label class="form-label-custom">📁 تغيير الصورة</label>
                            <input type="file" name="image" class="form-control form-control-custom">
                            <p class="text-muted small">اتركها فارغة للاحتفاظ بالصورة القديمة</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i> حفظ التغييرات 
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
