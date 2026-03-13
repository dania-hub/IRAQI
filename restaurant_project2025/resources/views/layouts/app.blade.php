<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('styles')
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
    
    :root {
        --primary-gold: #c5a059;
        --dark-bg: #0f1218;
        --light-bg: #fcfaf8;
        --text-dark: #2c2f33;
    }
    
    body {
        background-color: var(--light-bg);
        color: var(--text-dark);
        font-family: 'Tajawal', sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        -webkit-font-smoothing: antialiased;
    }
    
    ::selection {
        background: var(--primary-gold);
        color: #fff;
    }

    /* Elegant Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
        background: var(--primary-gold);
        border-radius: 4px;
    }

    main {
        flex: 1;
        padding-top: 80px; /* Space for fixed navbar */
    }

    /* Luxury Buttons */
    .btn-luxury {
        background: linear-gradient(45deg, #c5a059, #e2c78d);
        color: #fff;
        border: none;
        border-radius: 30px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(197, 160, 89, 0.3);
    }
    .btn-luxury:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(197, 160, 89, 0.4);
        color: #fff;
    }
    </style>
</head>
<body>
    @include('components.navbar')

    <main class="flex-fill">
        @yield('content')
    </main>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
    <script>
        function filterMeals() {
            const input = document.getElementById('searchInput')?.value.toLowerCase();
            if(!input) return;
            document.querySelectorAll('.meal-card').forEach(card => {
                const title = card.querySelector('.menu-title').textContent.toLowerCase();
                if(title.includes(input)){
                    card.classList.remove('d-none');
                } else {
                    card.classList.add('d-none');
                }
            });
        }
    </script>
</body>
</html>
