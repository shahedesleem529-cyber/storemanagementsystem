<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'نظام إدارة المخزون')</title>
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    /* ===== ألوان البلدية ===== */
    :root {
        --primary-color: #1a5c3a;    /* أخضر غامق */
        --primary-light: #28a745;    /* أخضر فاتح */
        --gold-color: #d4af37;       /* ذهبي */
    }
    
    /* الأزرار الرئيسية */
    .btn-primary {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }
    .btn-primary:hover {
        background-color: #0f4028 !important;
        border-color: #0f4028 !important;
    }
    
    /* الأزرار الخضراء (Success) */
    .btn-success {
        background-color: var(--gold-color) !important;
        border-color: var(--gold-color) !important;
        color: #1a3a5c !important;
    }
    .btn-success:hover {
        background-color: #b8960c !important;
        border-color: #b8960c !important;
    }
    
    /* روابط التعديل */
    .btn-warning {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: #1a3a5c !important;
    }
    
    /* الأزرار في الصفحات الصغيرة */
    .btn-sm {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; padding: 20px; color: white; }
        .sidebar a { color: #ccc; text-decoration: none; display: block; padding: 10px; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; }
        .sidebar a i { margin-left: 10px; }
        .navbar-custom { background: white; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card-custom { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .brand { font-size: 22px; font-weight: bold; }
        .content { padding: 20px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <img src="{{ asset('images/logo.png') }}" 
     alt="شعار النظام" 
     style="width: 35px; height: 35px; border-radius: 50%; margin-left: 10px;">
                <h4 class="text-center mb-4"> نظام المخزون</h4>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                </a>
                <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> المواد
                </a>
                <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="fas fa-exchange-alt"></i> الحركات
                </a>
                <a href="{{ route('requests.index') }}" class="{{ request()->routeIs('requests.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i> الطلبات
                </a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <i class="fas fa-truck"></i> الموردين
                </a>
                <a href="{{ route('stores.index') }}" class="{{ request()->routeIs('stores.*') ? 'active' : '' }}">
                    <i class="fas fa-warehouse"></i> المخازن
                </a>
                @auth
                    @if(Auth::user()->Role == 'Manager')
                        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i> التقارير
                        </a>
                    @endif
                @endauth
                <hr>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <!-- Navbar -->
                <div class="navbar-custom d-flex justify-content-between align-items-center">
                    <span><strong>@yield('header', 'لوحة التحكم')</strong></span>
                   <span>
    <i class="fas fa-user me-2"></i>
    @auth 
        مرحباً، {{ Auth::user()->UserName }}
        <span class="badge bg-info ms-2">
            @if(Auth::user()->Role == 'Manager')
                مدير
            @elseif(Auth::user()->Role == 'Storekeeper')
                أمين مخزن
            @elseif(Auth::user()->Role == 'Department')
                قسم
            @else
                {{ Auth::user()->Role }}
            @endif
        </span>
    @else 
        زائر 
    @endauth
</span>
                </div>

                <!-- Content -->
                <div class="content">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @yield('content')
                </div>

                <!-- Footer -->
                <footer class="text-center text-muted py-3">
                    جميع الحقوق محفوظة &copy; {{ date('Y') }}
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>