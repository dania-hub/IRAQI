@extends('layouts.app')

@push('title')
    <title>القائمة الرئيسية | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    /* Hero header for the menu */
    .menu-header {
        background: linear-gradient(rgba(15, 18, 24, 0.7), rgba(15, 18, 24, 0.9)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 100px 0 60px;
        color: #fff;
        text-align: center;
        margin-bottom: 40px;
        border-bottom: 3px solid var(--primary-gold);
    }
    
    .menu-header h1 {
        font-weight: 800;
        font-size: 2.5rem;
        color: var(--primary-gold);
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    /* Elegant Search Bar */
    .search-wrapper {
        position: relative;
        max-width: 500px;
        margin: -30px auto 40px;
        z-index: 10;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 30px;
    }
    .search-wrapper input {
        width: 100%;
        padding: 15px 25px 15px 50px;
        border: 2px solid #e0e0e0;
        border-radius: 30px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        background: #fff;
    }
    .search-wrapper input:focus {
        outline: none;
        border-color: var(--primary-gold);
        box-shadow: 0 0 15px rgba(197, 160, 89, 0.3);
    }
    .search-wrapper i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary-gold);
        font-size: 1.2rem;
    }

    /* Elegant Meal Cards */
    .menu-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f0f0f0;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .menu-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-color: rgba(197, 160, 89, 0.3);
    }

    .menu-image-container {
        position: relative;
        overflow: hidden;
        padding-top: 75%; /* 4:3 Aspect Ratio */
    }

    .menu-image {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .menu-card:hover .menu-image {
        transform: scale(1.1);
    }
    
    .price-badge {
        position: absolute;
        top: 15px; left: 15px;
        background: var(--primary-gold);
        color: #fff;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 2;
    }

    .menu-card-body {
        padding: 25px 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .menu-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark-bg);
        margin-bottom: 10px;
    }

    .menu-desc {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    /* Message Toasts */
    #toastContainer {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 9999;
    }
</style>
@endpush

@section('content')
<div class="menu-header">
    <div class="container">
        <h1>اكتشف قائمة طعامنا</h1>
        <p class="lead opacity-75 mt-3">التي تم إعدادها بشغف وحرفية لإرضاء ذوقكم الرفيع</p>
    </div>
</div>

<div class="container pb-5">
    <div class="search-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" onkeyup="filterMeals()" placeholder="ابحث عن وجبتك المفضلة...">
    </div>

    <div class="row g-4" id="mealList">
        @forelse ($meals as $meal)
            <div class="col-lg-4 col-md-6 col-sm-12 meal-card">
                <div class="menu-card">
                    <div class="menu-image-container">
                        <span class="price-badge">{{ $meal->price }} د.ل</span>
                        <img src="{{ asset('storage/meals/'.$meal->image) }}" class="menu-image" alt="{{ $meal->name }}" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                    </div>
                    <div class="menu-card-body">
                        <h4 class="menu-title">{{ $meal->name }}</h4>
                        <p class="menu-desc">{{ Str::limit($meal->description, 80) }}</p>
                        <button type="button" class="btn btn-luxury w-100 btn-order" data-id="{{ $meal->id }}">
                            <i class="fas fa-cart-plus me-2"></i> أضف إلى السلة
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-utensils mb-3" style="font-size: 3rem; color: #ccc;"></i>
                <h3 class="text-muted">لا توجد وجبات متاحة حاليا</h3>
            </div>
        @endforelse
    </div>
</div>

<div id="toastContainer"></div>

@endsection

@push('scripts')
<script>
    function showMessage(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = "alert alert-" + (type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger') + " shadow-sm mb-2 rounded-3";
        toast.style.minWidth = '250px';
        toast.style.borderLeft = '4px solid ' + (type === 'success' ? '#28a745' : type === 'warning' ? '#ffc107' : '#dc3545');
        toast.innerHTML = '<div class="d-flex align-items-center">' +
            '<i class="fas ' + (type === 'success' ? 'fa-check-circle text-success' : 'fa-exclamation-circle text-danger') + ' me-2 fs-5"></i> ' +
            '<div>' + message + '</div></div>';
        
        document.getElementById('toastContainer').appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    }

    $(document).ready(function() {
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $(document).on('click', '.btn-order', function (e) {
            e.preventDefault();
            let button = $(this);
            let mealId = button.data('id');
            const originalHtml = button.html();
            
            const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};   
            if (!isAuthenticated) {
                showMessage('يجب تسجيل الدخول أولا لإضافة الوجبات للسلة', 'warning');                                                      
                setTimeout(() => window.location.href = '/login', 1500);   
                return;
            }

            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الإضافة...'); 

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ meal_id: mealId, quantity: 1 })
            })
            .then(res => res.json())
            .then(data => {
                if (data && data.success) {
                    showMessage(data.message || 'تم إضافة الوجبة للسلة بنجاح!', 'success');
                    if (data.cartCount) {
                        $('.cart-badge').text(data.cartCount).addClass('pulse-anim');
                        setTimeout(() => $('.cart-badge').removeClass('pulse-anim'), 500);
                    }
                } else {
                    showMessage(data.message || 'حدث خطأ في النظام', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showMessage('حدث خطأ في الاتصال بالخادم', 'error');
            })
            .finally(() => {
                button.prop('disabled', false).html(originalHtml);
            });
        });
    });
</script>
@endpush
