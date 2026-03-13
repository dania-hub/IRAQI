<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة إدارة مذاق الرافدين</title>
    
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        
        :root {
            --sidebar-width: 280px;
            --bg-dark: #0a0c10;
            --sidebar-bg: #11141d;
            --primary-gold: #c5a059;
            --text-gray: #94a3b8;
            --card-bg: #1a1f29;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg-dark);
            color: #ffffff;
            margin: 0;
            overflow-x: hidden;
            display: flex;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            right: 0;
            top: 0;
            border-left: 1px solid rgba(197, 160, 89, 0.15);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand h4 {
            color: var(--primary-gold);
            font-weight: 800;
            margin: 0;
            font-size: 1.4rem;
        }

        .nav-menu {
            padding: 30px 15px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: var(--text-gray);
            text-decoration: none !important;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.25s ease;
            font-weight: 500;
        }

        .nav-link-custom i {
            margin-left: 15px;
            color: var(--primary-gold);
            width: 24px;
            text-align: center;
            font-size: 1.2rem;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background: rgba(197, 160, 89, 0.12);
            color: var(--primary-gold);
            transform: translateX(-5px);
        }

        /* Main Content Styling */
        .admin-wrapper {
            margin-right: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            padding: 40px;
            background: radial-gradient(circle at top right, rgba(197, 160, 89, 0.05), transparent 40%);
        }

        .sidebar-footer {
            padding: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .btn-logout {
            width: 100%;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #fff;
        }

        @media (max-width: 991px) {
            .admin-sidebar { right: -280px; }
            .admin-wrapper { margin-right: 0; width: 100%; }
            .admin-sidebar.show { right: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4>مذاق الرافدين</h4>
            <div style="font-size: 0.75rem; color: #64748b; margin-top: 5px;">لوحة تحكم النظام</div>
        </div>
        
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> الرئيسية
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-link-custom {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <i class="fas fa-shopping-basket"></i> الطلبات
            </a>
            <a href="{{ route('admin.reservations') }}" class="nav-link-custom {{ request()->is('admin/reservations*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> الحجوزات
            </a>
            <a href="{{ route('meals.index') }}" class="nav-link-custom {{ request()->is('admin/meals*') ? 'active' : '' }}">
                <i class="fas fa-pizza-slice"></i> قائمة الطعام
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-link-custom {{ request()->is('admin/messages*') ? 'active' : '' }}">
                <i class="fas fa-envelope-open-text"></i> الرسائل الواردة
            </a>
            
            <div style="margin: 30px 20px 10px; font-size: 0.7rem; color: #475569; font-weight: 800; text-transform: uppercase;">المتجر</div>
            <a href="{{ url('/') }}" target="_blank" class="nav-link-custom">
                <i class="fas fa-globe"></i> زيارة الموقع
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-power-off"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-wrapper">
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>