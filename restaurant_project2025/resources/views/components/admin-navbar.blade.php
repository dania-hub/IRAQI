<style>
.admin-topbar{background:var(--dark-bg);color:#fff;padding:0.75rem 2rem;display:flex;align-items:center;justify-content:space-between;box-shadow:0 6px 20px rgba(0,0,0,0.35);}
.admin-topbar .brand{font-weight:800;color:var(--primary-gold);display:flex;align-items:center;gap:12px}
.admin-topbar .admin-links{display:flex;gap:14px;align-items:center}
.admin-topbar a{color:#fff;text-decoration:none;padding:8px 12px;border-radius:8px}
.admin-topbar a:hover{background:rgba(255,255,255,0.03);color:var(--primary-gold)}
</style>

<div class="admin-topbar">
    <div class="brand">
        <img src="{{ asset('images/22.svg') }}" alt="logo" style="height:34px;filter:drop-shadow(0 6px 18px rgba(197,160,89,0.18))">
        <span>مذاق الرافدين — إدارة</span>
    </div>

    <div class="admin-links">
        <a href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
        <a href="{{ route('admin.orders') }}">الطلبات</a>
        <a href="{{ route('admin.reservations') }}">الحجوزات</a>
        <a href="{{ route('admin.messages') }}">الرسائل</a>
        <a href="{{ route('meals.index') }}">الوجبات</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
            <button class="btn-luxury" type="submit">تسجيل خروج</button>
        </form>
    </div>
</div>
