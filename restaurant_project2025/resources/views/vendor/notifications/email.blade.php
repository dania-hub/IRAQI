@props(['level' => null])
@php
    $level = $level ?: 'primary';
    $bg = $level === 'error' ? '#ffdede' : 'linear-gradient(90deg,var(--primary-gold), #f7e1a6)';
@endphp
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ isset($actionText) ? $actionText : config('app.name') }}</title>
    <style>
        body{font-family: 'Tajawal', sans-serif; background:#0f1218; color:#fff; margin:0; padding:24px}
        .card{max-width:680px;margin:30px auto;background:rgba(15,18,24,0.86);border-radius:16px;padding:28px;border:1px solid rgba(197,160,89,0.12)}
        .brand{color:var(--primary-gold);font-weight:800;font-size:20px;margin-bottom:6px}
        .lead{color:rgba(255,255,255,0.9);line-height:1.8}
        .btn{display:inline-block;padding:12px 20px;border-radius:8px;color:#0f1218;text-decoration:none;font-weight:800;margin-top:18px}
        .muted{color:rgba(255,255,255,0.6);font-size:0.95rem;margin-top:18px}
        .small{font-size:0.9rem;color:rgba(255,255,255,0.68)}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">{{ config('app.name') }}</div>

        @if(! empty($greeting))
            <div class="lead">{{ $greeting }}</div>
        @endif

        @foreach($introLines as $line)
            <p class="lead">{{ $line }}</p>
        @endforeach

        @if(isset($actionText))
            <a href="{{ $actionUrl }}" class="btn" style="background: {{ $bg }}">{{ $actionText }}</a>
        @endif

        @foreach($outroLines as $line)
            <p class="muted">{{ $line }}</p>
        @endforeach

        <p class="small">إذا لم تطلب إعادة تعيين كلمة المرور، فتجاهل هذه الرسالة.</p>
    </div>
</body>
</html>
