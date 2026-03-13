<style>
.custom-navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    padding: 1rem 5%;
    background: rgba(15, 18, 24, 0.95);
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    z-index: 1050;
    transition: all 0.3s ease;
}

.custom-navbar .logo {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
}

.custom-navbar .logo img {
    height: 45px;
    width: auto;
}

.custom-navbar .logo span {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary-gold);
    letter-spacing: 0.5px;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 2rem;
    margin: 0;
    padding: 0;
    align-items: center;
}

.nav-links li a {
    color: #e0e0e0;
    text-decoration: none;
    font-weight: 500;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    position: relative;
    padding: 0.5rem 0;
}

.nav-links li a:hover, .nav-links li a.active {
    color: var(--primary-gold);
}

.nav-links li a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: var(--primary-gold);
    transition: width 0.3s ease;
}

.nav-links li a:hover::after {
    width: 100%;
}

.menu-toggle {
    display: none;
    font-size: 1.8rem;
    color: var(--primary-gold);
    cursor: pointer;
}

.nav-btn {
    background: var(--primary-gold);
    color: #0f1218 !important;
    padding: 0.5rem 1.2rem !important;
    border-radius: 25px;
    font-weight: 700;
}
.nav-btn::after { display: none !important; }
.nav-btn:hover {
    background: #e2c78d;
    color: #0f1218 !important;
    transform: translateY(-2px);
}

.account-menu {
    position: relative;
}

.account-trigger {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(197, 160, 89, 0.25);
    color: #f3f3f3;
    border-radius: 999px;
    padding: 0.55rem 0.95rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
}

.account-trigger:hover {
    border-color: var(--primary-gold);
    color: var(--primary-gold);
    transform: translateY(-1px);
}

.account-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary-gold), #e2c78d);
    color: #0f1218;
    font-size: 0.95rem;
}

.account-name {
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.account-dropdown {
    position: absolute;
    top: calc(100% + 12px);
    left: 0;
    min-width: 220px;
    background: rgba(15, 18, 24, 0.98);
    border: 1px solid rgba(197, 160, 89, 0.18);
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.25);
    padding: 10px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    transition: all 0.25s ease;
    z-index: 1100;
}

.account-menu.open .account-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.account-dropdown a,
.account-dropdown button {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 0;
    background: transparent;
    color: #f1f1f1;
    text-decoration: none;
    padding: 12px 14px;
    border-radius: 12px;
    font-weight: 600;
    text-align: right;
    transition: all 0.2s ease;
}

.account-dropdown a:hover,
.account-dropdown button:hover {
    background: rgba(197, 160, 89, 0.12);
    color: var(--primary-gold);
}

.account-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.08);
    margin: 8px 0;
}

@media (max-width: 992px) {
    .menu-toggle { display: block; }
    .nav-links {
        position: absolute;
        top: 100%; left: 0; right: 0;
        flex-direction: column;
        background: rgba(15, 18, 24, 0.98);
        padding: 2rem;
        gap: 1.5rem;
        clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
        transition: clip-path 0.4s ease-in-out;
    }
    .nav-links.active {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
    }
    .nav-links li { width: 100%; text-align: center; }

    .account-menu {
        width: 100%;
    }

    .account-trigger {
        width: 100%;
        justify-content: center;
    }

    .account-dropdown {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        margin-top: 10px;
        min-width: 0;
        display: none;
    }

    .account-menu.open .account-dropdown {
        display: block;
    }
}
</style>

<nav class="custom-navbar">
    <a href="/" class="logo">
        <img src="{{ asset('images/22.svg') }}" alt="Logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3170/3170733.png'">
        <span>مذاق الرافدين</span>
    </a>
    
    <div class="menu-toggle" onclick="document.getElementById('navLinks').classList.toggle('active')">
        <i class="fas fa-bars"></i>
    </div>

    <ul class="nav-links" id="navLinks">
        <li><a href="/menu">الرئيسية</a></li>
        <li><a href="/reservation">احجز طاولة</a></li>
        <li><a href="/contact">تواصل معنا</a></li>
        <li>
            <a href="{{ route('cart.index') }}">
                <i class="fas fa-shopping-cart me-1"></i> سلة الطلبات
            </a>
        </li>
        @auth
            <li class="account-menu" id="accountMenu">
                <button type="button" class="account-trigger" onclick="toggleAccountMenu(event)">
                    <span class="account-avatar"><i class="fas fa-user"></i></span>
                    <span class="account-name">{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                </button>

                <div class="account-dropdown">
                    <a href="{{ route('profile.edit') }}">
                        <i class="fas fa-user"></i>
                        <span>الحساب الشخصي</span>
                    </a>
                    <a href="{{ route('settings.index') }}">
                        <i class="fas fa-cog"></i>
                        <span>الإعدادات</span>
                    </a>
                    <a href="{{ route('myorders.index') }}">
                        <i class="fas fa-box-open"></i>
                        <span>طلباتي</span>
                    </a>
                    <div class="account-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>تسجيل الخروج</span>
                        </button>
                    </form>
                </div>
            </li>
            @if(Auth::user()->role === 'admin')
                <li><a href="{{ route('admin.dashboard') }}" class="nav-btn"><i class="fas fa-crown me-1"></i> لوحة التحكم</a></li>
            @endif
        @else
            <li><a href="{{ route('login') }}" class="nav-btn"><i class="fas fa-user me-1"></i> تسجيل الدخول</a></li>
        @endauth
    </ul>
</nav>

<script>
function toggleAccountMenu(event) {
    event.stopPropagation();
    const menu = document.getElementById('accountMenu');
    if (menu) {
        menu.classList.toggle('open');
    }
}

document.addEventListener('click', function (event) {
    const menu = document.getElementById('accountMenu');
    if (menu && !menu.contains(event.target)) {
        menu.classList.remove('open');
    }
});
</script>
