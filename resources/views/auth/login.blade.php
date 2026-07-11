<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رعاية — تسجيل الدخول</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--teal-950:#0A2E2A;--teal-900:#0E3B36;--teal-800:#144C45;--brass:#C08A2E;--stone-50:#F7F5F0;--stone-200:#E2DDD1;--stone-500:#8A8375;--stone-900:#2A2822;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Tajawal',sans-serif;background:radial-gradient(circle at 30% 20%,var(--teal-800),var(--teal-950) 60%);min-height:100vh;display:flex;align-items:center;justify-content:center;color:var(--stone-900);}
        .login-card{background:#fff;width:380px;border-radius:16px;padding:38px 32px;box-shadow:0 20px 60px rgba(0,0,0,0.35);text-align:center;}
        .arch{width:70px;height:80px;margin:0 auto 18px;}
        .login-card h2{font-size:19px;font-weight:800;margin-bottom:4px;}
        .login-card p{font-size:12.5px;color:var(--stone-500);margin-bottom:24px;}
        .field{text-align:right;margin-bottom:14px;}
        .field label{display:block;font-size:12.5px;font-weight:700;color:#4E4B42;margin-bottom:6px;}
        .field input{width:100%;font-family:inherit;border:1px solid var(--stone-200);border-radius:8px;padding:10px 12px;font-size:13.5px;}
        .btn{display:flex;align-items:center;justify-content:center;width:100%;gap:6px;border:none;border-radius:8px;font-family:inherit;font-weight:700;font-size:13px;padding:11px 16px;cursor:pointer;background:var(--teal-900);color:#fff;margin-top:8px;}
        .btn:hover{background:var(--teal-800);}
        .errors{background:#F7ECE9;border-radius:8px;padding:10px;margin-bottom:14px;font-size:12.5px;color:#AE4A3A;}
    </style>
</head>
<body>
    <div class="login-card">
        <svg class="arch" viewBox="0 0 70 80" fill="none">
            <path d="M5 78 V38 A30 30 0 0 1 65 38 V78" stroke="#C08A2E" stroke-width="2.5"/>
            <path d="M14 78 V40 A21 21 0 0 1 56 40 V78" stroke="#0E3B36" stroke-width="2"/>
            <circle cx="35" cy="30" r="3" fill="#C08A2E"/>
        </svg>
        <h2>رعاية</h2>
        <p>نظام إدارة وتشغيل أعمال العناية بالمساجد</p>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">تسجيل الدخول</button>
        </form>
    </div>
</body>
</html>
