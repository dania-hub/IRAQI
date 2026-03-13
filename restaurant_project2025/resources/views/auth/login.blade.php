<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول - مطعم مذاق الرافدين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        
        :root {
            --primary-gold: #c5a059;
            --dark-bg: #0f1218;
        }

        body {
            background: linear-gradient(rgba(15, 18, 24, 0.85), rgba(15, 18, 24, 0.95)), url('{{ asset("images/login_background.png") }}') center/cover no-repeat;
            min-height: 100vh;
            font-family: 'Tajawal', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            padding: 3rem 2.5rem;
            max-width: 420px;
            width: 100%;
            position: relative;
            border-top: 4px solid var(--primary-gold);
            backdrop-filter: blur(10px);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo img {
            width: 70px;
            margin-bottom: 1rem;
        }

        .login-logo h2 {
            font-weight: 800;
            color: var(--dark-bg);
            font-size: 1.8rem;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-control:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(197, 160, 89, 0.15);
            background: #fff;
        }

        .form-label {
            font-weight: 600;
            color: #4a4a4a;
            margin-bottom: 0.5rem;
        }

        .btn-luxury {
            background: linear-gradient(45deg, #c5a059, #e2c78d);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.3);
            width: 100%;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(197, 160, 89, 0.4);
            color: #fff;
        }

        .auth-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .auth-links a {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .auth-links a:hover {
            color: #a68444;
            text-decoration: underline;
        }

        .back-link {
            position: absolute;
            top: 20px;
            right: 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #fff;
        }
    </style>
</head>
<body>

    <a href="/" class="back-link"><i class="fas fa-arrow-right me-2"></i> العودة للمطعم</a>

    <div class="login-card">
        <div class="login-logo">
            <img src="{{ asset('images/22.svg') }}" alt="Logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3170/3170733.png'">
            <h2>تسجيل الدخول</h2>
            <p class="text-muted small mt-2">مرحبا بك مجددا في مطعم مذاق الرافدين</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 0.9rem;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-envelope text-muted me-1"></i> البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" placeholder="example@email.com" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-lock text-muted me-1"></i> كلمة المرور</label>
                <input type="password" name="password" class="form-control" placeholder="" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label text-muted" for="remember_me" style="font-size: 0.9rem">تذكرني</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.9rem; color: #6c757d; text-decoration: none;">نسيت كلمة المرور</a>
                @endif
            </div>

            <button type="submit" class="btn btn-luxury">
                <i class="fas fa-sign-in-alt me-2"></i> دخول
            </button>

            <div class="auth-links">
                <span class="text-muted">ليس لديك حساب</span>
                <a href="{{ route('register') }}" class="ms-1">إنشاء حساب جديد</a>
            </div>
        </form>
    </div>

</body>
</html>
