<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رعاية — {{ $pageTitle ?? 'لوحة المؤشرات' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root{--teal-950:#0A2E2A;--teal-900:#0E3B36;--teal-800:#144C45;--teal-700:#1B5F56;--brass:#C08A2E;--brass-light:#E4B65C;--stone-50:#F7F5F0;--stone-100:#EFECE4;--stone-200:#E2DDD1;--stone-500:#8A8375;--stone-700:#4E4B42;--stone-900:#2A2822;--success:#2F7D5D;--warning:#C9972B;--danger:#AE4A3A;--info:#3E6E8E;--radius:10px;--shadow:0 2px 10px rgba(20,30,28,0.06);}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Tajawal',sans-serif;background:var(--stone-50);color:var(--stone-900);display:flex;min-height:100vh;font-size:14.5px;}
        .mono{font-family:'JetBrains Mono',monospace;}
        .sidebar{width:250px;background:var(--teal-950);color:var(--stone-100);display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto;}
        .sidebar-header{display:flex;align-items:center;gap:12px;padding:22px 20px 18px;}
        .sidebar-header .brand-name{font-weight:800;font-size:18px;color:#fff;}
        .sidebar-header .brand-sub{font-size:11px;color:var(--brass-light);letter-spacing:0.5px;}
        .nav-group-label{font-size:11px;color:var(--stone-500);padding:16px 20px 6px;letter-spacing:0.5px;}
        .nav-item{display:flex;align-items:center;gap:12px;padding:10px 20px;cursor:pointer;color:#CBD5D2;font-weight:500;border-right:3px solid transparent;transition:.15s;text-decoration:none;}
        .nav-item:hover{background:rgba(255,255,255,0.04);color:#fff;}
        .nav-item.active{background:var(--teal-800);color:#fff;border-right-color:var(--brass);}
        .nav-item svg{width:18px;height:18px;opacity:0.9;flex-shrink:0;}
        .nav-badge{margin-right:auto;background:var(--brass);color:var(--teal-950);font-size:10.5px;font-weight:700;border-radius:20px;padding:1px 7px;}
        .main{flex:1;display:flex;flex-direction:column;min-width:0;}
        .topbar{background:#fff;border-bottom:1px solid var(--stone-200);padding:14px 28px;display:flex;align-items:center;gap:16px;position:sticky;top:0;z-index:5;}
        .topbar h1{font-size:19px;font-weight:800;}
        .topbar .breadcrumb{font-size:12.5px;color:var(--stone-500);margin-top:2px;}
        .search-box{margin-right:auto;display:flex;align-items:center;gap:8px;background:var(--stone-100);border-radius:8px;padding:8px 14px;width:280px;color:var(--stone-500);font-size:13px;}
        .user-chip{display:flex;align-items:center;gap:10px;}
        .avatar{width:36px;height:36px;border-radius:50%;background:var(--teal-800);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;}
        .user-chip .name{font-size:13px;font-weight:700;}
        .user-chip .role{font-size:11px;color:var(--stone-500);}
        .content{padding:26px 28px 60px;}
        .kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px;}
        .kpi-card{background:#fff;border-radius:var(--radius);padding:18px 20px;box-shadow:var(--shadow);border-top:3px solid var(--brass);}
        .kpi-card .label{font-size:12.5px;color:var(--stone-500);margin-bottom:8px;}
        .kpi-card .value{font-size:26px;font-weight:800;}
        .kpi-card .trend{font-size:11.5px;margin-top:6px;color:var(--success);}
        .kpi-card.warn{border-top-color:var(--warning);}
        .kpi-card.warn .value{color:var(--warning);}
        .kpi-card.danger{border-top-color:var(--danger);}
        .kpi-card.danger .value{color:var(--danger);}
        .panel{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:20px;}
        .panel-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--stone-100);}
        .panel-header h3{font-size:15px;font-weight:800;}
        .panel-body{padding:18px 20px;}
        .btn{display:inline-flex;align-items:center;gap:6px;border:none;border-radius:8px;font-family:inherit;font-weight:700;font-size:13px;padding:9px 16px;cursor:pointer;transition:.15s;}
        .btn-primary{background:var(--teal-900);color:#fff;}
        .btn-primary:hover{background:var(--teal-800);}
        .btn-brass{background:var(--brass);color:#fff;}
        .btn-ghost{background:var(--stone-100);color:var(--stone-700);}
        .btn-danger-ghost{background:#F7ECE9;color:var(--danger);}
        .btn-sm{padding:6px 12px;font-size:12px;}
        .toolbar{display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap;}
        .toolbar input,.toolbar select{font-family:inherit;border:1px solid var(--stone-200);border-radius:8px;padding:9px 12px;font-size:13px;background:#fff;color:var(--stone-900);}
        .toolbar input{min-width:220px;}
        table{width:100%;border-collapse:collapse;font-size:13px;}
        thead th{text-align:right;font-size:11.5px;color:var(--stone-500);font-weight:700;padding:10px 14px;border-bottom:2px solid var(--stone-100);white-space:nowrap;}
        tbody td{padding:12px 14px;border-bottom:1px solid var(--stone-100);vertical-align:middle;}
        tbody tr:hover{background:var(--stone-50);}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:700;}
        .badge-success{background:#E6F2ED;color:var(--success);}
        .badge-warning{background:#FBF0DE;color:var(--warning);}
        .badge-danger{background:#F7ECE9;color:var(--danger);}
        .badge-info{background:#E7EFF3;color:var(--info);}
        .badge-neutral{background:var(--stone-100);color:var(--stone-700);}
        .row-actions{display:flex;gap:6px;}
        .icon-btn{width:30px;height:30px;border-radius:7px;border:1px solid var(--stone-200);background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--stone-700);text-decoration:none;}
        .icon-btn:hover{background:var(--stone-100);}
        .icon-btn.danger:hover{background:#F7ECE9;color:var(--danger);border-color:#F0D8D2;}
        .icon-btn svg{width:15px;height:15px;}
        .pagination{display:flex;align-items:center;justify-content:space-between;margin-top:16px;font-size:12.5px;color:var(--stone-500);}
        .pagination .pages{display:flex;gap:4px;}
        .pagination .pages a,.pagination .pages span{display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;border:1px solid var(--stone-200);background:#fff;text-decoration:none;font-size:12px;color:var(--stone-700);}
        .pagination .pages a.active{background:var(--teal-900);color:#fff;border-color:var(--teal-900);}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .field label{display:block;font-size:12.5px;font-weight:700;color:var(--stone-700);margin-bottom:6px;}
        .field input,.field select,.field textarea{width:100%;font-family:inherit;border:1px solid var(--stone-200);border-radius:8px;padding:10px 12px;font-size:13.5px;}
        .field textarea{resize:vertical;min-height:80px;}
        .alert-success{background:#E6F2ED;color:var(--success);padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;font-weight:500;}
        .alert-error{background:#F7ECE9;color:var(--danger);padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;}
        .empty-state{text-align:center;padding:40px 20px;color:var(--stone-500);}
        .tabs{display:flex;gap:0;border-bottom:2px solid var(--stone-100);margin-bottom:18px;background:#fff;border-radius:var(--radius) var(--radius) 0 0;overflow-x:auto;}
        .tabs .tab{padding:12px 20px;font-size:13px;font-weight:700;color:var(--stone-500);border-bottom:2px solid transparent;margin-bottom:-2px;text-decoration:none;white-space:nowrap;transition:.15s;}
        .tabs .tab:hover{color:var(--stone-700);background:var(--stone-50);}
        .tabs .tab.active{color:var(--teal-900);border-bottom-color:var(--brass);}
        .detail-header{display:flex;align-items:center;gap:16px;background:#fff;border-radius:var(--radius);padding:20px;box-shadow:var(--shadow);margin-bottom:18px;}
        .detail-header .cover{width:64px;height:64px;border-radius:12px;background:linear-gradient(135deg,var(--teal-800),var(--teal-950));display:flex;align-items:center;justify-content:center;color:var(--brass-light);flex-shrink:0;}
        .detail-header .cover svg{width:30px;height:30px;}
        .detail-header .meta{display:flex;gap:22px;margin-top:6px;font-size:12.5px;color:var(--stone-500);flex-wrap:wrap;}
        .info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
        .info-item .k{font-size:11.5px;color:var(--stone-500);margin-bottom:4px;}
        .info-item .v{font-size:14px;font-weight:700;}
        .flow{display:flex;align-items:center;gap:6px;margin:6px 0 20px;flex-wrap:wrap;}
        .flow .step{padding:7px 14px;border-radius:20px;background:var(--stone-100);font-size:12px;font-weight:700;color:var(--stone-500);}
        .flow .step.done{background:#E6F2ED;color:var(--success);}
        .flow .step.current{background:var(--brass);color:#fff;}
        .flow .arrow{color:var(--stone-200);font-size:16px;}
        .hamburger{display:none;width:36px;height:36px;border:none;background:none;cursor:pointer;color:var(--stone-700);align-items:center;justify-content:center;}
        .hamburger svg{width:22px;height:22px;}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:50;}
        @media(max-width:768px){
            .sidebar{position:fixed;right:-260px;z-index:60;transition:right .25s ease;width:260px;}
            .sidebar.open{right:0;}
            .sidebar-overlay.open{display:block;}
            .hamburger{display:flex;}
            .topbar{padding:12px 16px;}
            .topbar h1{font-size:16px;}
            .content{padding:16px 14px 40px;}
            .kpi-grid{grid-template-columns:repeat(2,1fr);gap:10px;}
            .kpi-card{padding:14px;}
            .kpi-card .value{font-size:22px;}
            .form-grid{grid-template-columns:1fr;}
            .info-grid{grid-template-columns:1fr;}
            .search-box{display:none;}
            .toolbar{flex-direction:column;align-items:stretch;}
            .toolbar input,.toolbar select{min-width:auto;width:100%;}
            .toolbar form{flex-direction:column;}
            table{font-size:12px;}
            thead{display:none;}
            tbody tr{display:block;padding:12px 14px;border-bottom:1px solid var(--stone-100);margin-bottom:8px;background:#fff;border-radius:8px;box-shadow:var(--shadow);}
            tbody td{display:flex;justify-content:space-between;align-items:center;padding:6px 0;border:none;font-size:12.5px;}
            tbody td::before{content:attr(data-label);font-weight:700;color:var(--stone-500);font-size:11px;}
            .row-actions{justify-content:flex-end;}
            .detail-header{flex-direction:column;align-items:flex-start;}
            .detail-header .meta{gap:12px;}
            .panel-header{flex-direction:column;gap:10px;align-items:flex-start;}
            .pagination{flex-direction:column;gap:10px;align-items:center;}
            .btn{width:100%;justify-content:center;}
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="width:34px;height:34px;flex-shrink:0;">
                <svg viewBox="0 0 34 34" fill="none" width="34" height="34">
                    <path d="M3 30 V16 A14 14 0 0 1 31 16 V30" stroke="#C08A2E" stroke-width="2"/>
                    <circle cx="17" cy="13" r="2" fill="#E4B65C"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">رعاية</div>
                <div class="brand-sub">إدارة العناية بالمساجد</div>
            </div>
        </div>

        <div class="nav-group-label">عام</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg>
            لوحة المؤشرات
        </a>

        <div class="nav-group-label">التشغيل</div>
        @if(auth()->user()->hasPermission('mosques.view'))
        <a href="{{ route('mosques.index') }}" class="nav-item {{ request()->routeIs('mosques.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 21V10L12 4l8 6v11"/><path d="M9 21v-6h6v6"/></svg>
            إدارة المساجد
        </a>
        @endif
        @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 2.5 17a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
            البلاغات والصيانة
        </a>
        @endif
        @if(auth()->user()->hasPermission('visits.view'))
        <a href="{{ route('visits.index') }}" class="nav-item {{ request()->routeIs('visits.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-6.5 7-11.5A7 7 0 0 0 5 9.5C5 14.5 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg>
            الزيارات الميدانية
        </a>
        @endif
        @if(auth()->user()->hasPermission('projects.view'))
        <a href="{{ route('projects.index') }}" class="nav-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h18M3 12h18M3 17h10"/></svg>
            المشاريع والتكاليف
        </a>
        @endif
        @if(auth()->user()->hasPermission('files.view'))
        <a href="{{ route('files.index') }}" class="nav-item {{ request()->routeIs('files.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            الملفات والتقارير
        </a>
        @endif
        @if(auth()->user()->hasPermission('governance.view'))
        <a href="{{ route('governance.index') }}" class="nav-item {{ request()->routeIs('governance.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 8 4v6c0 5-3.4 8.4-8 10-4.6-1.6-8-5-8-10V6z"/></svg>
            الحوكمة والإفصاح
        </a>
        @endif

        <div class="nav-group-label">النظام</div>
        @if(auth()->user()->hasPermission('users.view'))
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            المستخدمون والصلاحيات
        </a>
        @endif
        @if(auth()->user()->hasPermission('audit.view'))
        <a href="{{ route('audit.index') }}" class="nav-item {{ request()->routeIs('audit.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
            سجل العمليات
        </a>
        @endif
        @if(auth()->user()->hasPermission('settings.view'))
        <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
            الإعدادات والتحديثات
        </a>
        @endif
    </aside>

    <div class="main">
        <div class="topbar">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="القائمة">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
            <div>
                <h1>@yield('page-title', 'لوحة المؤشرات')</h1>
                <div class="breadcrumb">@yield('breadcrumb', 'الرئيسية / لوحة المؤشرات')</div>
            </div>
            <div class="search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                بحث سريع في النظام...
            </div>
            <div class="user-chip">
                <div>
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ auth()->user()->role->name }}</div>
                </div>
                <div class="avatar">{{ mb_substr(auth()->user()->name, 0, 2) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-right:8px;">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm" title="تسجيل الخروج">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
    <script>
        function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sidebarOverlay').classList.toggle('open');}
        function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebarOverlay').classList.remove('open');}
    </script>
</body>
</html>
